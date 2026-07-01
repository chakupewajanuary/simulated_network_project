<?php

namespace App\Http\Controllers;
use App\Models\CustomerProfile;
use App\Models\AgentProfile;
use App\Models\Transaction;
use App\Models\Network;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    

    public function transactionAgentPerformed(Request $request)

    {
        //  Validation
        $request->validate([
            'agent_id' => 'required',
            'customer_phone' => 'required',
            'transaction_type' => 'required',
            'transaction_amount' => 'required|numeric|min:1'
        ]);

        //  Get Agent
        $agent = AgentProfile::find($request->agent_id);

        if (!$agent) {
            return back()->with('error', 'Agent not found');
        }

        // Get Customer (BADILISHA hapa - no loop)
        $customer = CustomerProfile::where('account_phone_number', $request->customer_phone)->first();

        if (!$customer) {
            return back()->with('error', 'Customer not found');
        }

        $network=Network::find($agent->network_id);

        // check network status
        if ($agent->network_id != $customer->network_id) {
            # code...
            return back()->with('networkError',
                    'Customer belongs to different network. Agent: '
                    .$agent->network_id.' Customer: '.$customer->network_id
                );        
        }

        //  Check agent balance (usitumie request balance)
        if ($agent->float_balance < $request->transaction_amount) {
            return back()->with('error', 'Agent has insufficient balance');
        }

        // Prepare commission variable
        $commission = 0;
        $txtype = '';

        //  Transaction logic (APPROACH YAKO - SWITCH)
        switch ($request->transaction_type) {

            case 'deposit':
                $txtype = 'Deposit';

                // update customer balance
                $customer->mpesa_balance += $request->transaction_amount;
                $customer->save();

                // update agent
                $agent->float_balance -= $request->transaction_amount;

                $commission = $request->transaction_amount * 0.01; // 1%

                $agent->commission_balance += $commission;
                $agent->save();

                break;


            case 'mb':
                $txtype = 'MB_Bundle';

                $mbget = $request->transaction_amount / 2.04;

                $customer->data_mb += $mbget;
                $customer->save();

                $agent->float_balance -= $request->transaction_amount;

                $commission = $request->transaction_amount * 0.06;

                $agent->commission_balance += $commission;
                $agent->save();

                break;


            case 'airtime':
                $txtype = 'Airtime';

                $airtimeget = $request->transaction_amount / 5;

                $customer->airtime_balance += $airtimeget;
                $customer->save();

                $agent->float_balance -= $request->transaction_amount;

                $commission = $request->transaction_amount * 0.05;

                $agent->commission_balance += $commission;
                $agent->save();

                break;


            default:
                return back()->with('error', 'Invalid transaction type');
        }

        // Save transaction
        Transaction::create([
            //  'receipt_no' => 'TXN' . time() . rand(1000, 9999)
            'receipt_no' => 'TXN-' . Str::uuid(),
            'network_id' => $customer->network_id,
            'customer_profile_id' => $customer->id,
            'agent_id' => $agent->id,
            'tx_type' => $txtype,
            'amount' => $request->transaction_amount,
            'agent_commission' => $commission,
            'charges' => 0.00,
            'status' => 'completed'
        ]);

        // Return success
        return back()->with('success', 'Transaction successful');
    }

    public function getAgentTransactions(Request $request){
        if(!session::has('agent_id')){
            return redirect('agent/login_agent');
        }
        $agentId=session::get('agent_id');

        $query=Transaction::where('agent_id',$agentId)->with('customer');

        // Filter by DATE
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter by MONTH
        if ($request->month) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by CUSTOMER PHONE
        if ($request->customer_phone) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('account_phone_number', $request->customer_phone);
            });
        }

        // Get results
        $transactionsAgent = $query->latest()->get();

        return view('agent.transactions_agent',compact('transactionsAgent'));

    }

    // cancel transaction performed by agent (change status to cancelled and reverse balances)
    public function cancelTransaction(Request $request)
    {
        $transaction = Transaction::find($request->transaction_id);

        if (!$transaction) {
            return back()->with('error', 'Transaction not found');
        }

        // prevent double cancel
        if ($transaction->status === 'cancelled') {
            return back()->with('error', 'Transaction already cancelled');
        }
            //  24 HOURS RULE CHECK
        $createdTime = \Carbon\Carbon::parse($transaction->created_at);
        $now = \Carbon\Carbon::now();

        if ($transaction->created_at->addHours(4)->isPast()){
            return back()->with('error', 'Transaction cannot be cancelled after 4 hours');
        }


        $agent = AgentProfile::find($transaction->agent_id);
        $customer = CustomerProfile::find($transaction->customer_profile_id);

        if (!$agent || !$customer) {
            return back()->with('error', 'Agent or Customer not found');
        }

        $amount = $transaction->amount;
        $commission = $transaction->agent_commission;

        //  REVERSE LOGIC
        switch ($transaction->tx_type) {

            case 'Deposit':
                // rudisha float kwa agent
                $agent->float_balance += $amount;

                // toa pesa kwa customer
                $customer->mpesa_balance -= $amount;

                break;

            case 'MB_Bundle':
                $mbget = $amount / 2.04;

                $agent->float_balance += $amount;
                $customer->data_mb -= $mbget;

                break;

            case 'Airtime':
                $airtimeget = $amount / 5;

                $agent->float_balance += $amount;
                $customer->airtime_balance -= $airtimeget;

                break;
        }

        // toa commission kwa agent
        $agent->commission_balance -= $commission;

        // save updates
        $agent->save();
        $customer->save();

        // mark transaction cancelled
        $transaction->status = 'cancelled';
        $transaction->save();

        return back()->with('success', 'Transaction cancelled successfully');
    }

    public function showCancelForm($id)
    {
        $transaction = Transaction::with('customer')->find($id);

        if (!$transaction) {
            return back()->with('error', 'Transaction not found');
        }

        return view('agent.cancel_confirm', compact('transaction'));
    }




    // customer withdraw charge
    private function getWithdrawalCharge($amount){
        if ($amount <= 999) return 185;
        if ($amount <= 1999) return 360;
        if ($amount <= 2999) return 410;
        if ($amount <= 3999) return 614;
        if ($amount <= 4999) return 677;
        if ($amount <= 6999) return 1004;
        if ($amount <= 9999) return 1056;
        if ($amount <= 14999) return 1552;
        if ($amount <= 19999) return 1645;
        if ($amount <= 29999) return 2156;
        if ($amount <= 39999) return 2201;
        if ($amount <= 49999) return 2769;
        if ($amount <= 99999) return 3273;
        if ($amount <= 199999) return 4357;
        if ($amount <= 299999) return 6121;
        if ($amount <= 399999) return 7338;
        if ($amount <= 499999) return 7932;
        if ($amount <= 599999) return 8745;
        if ($amount <= 699999) return 9532;
        if ($amount <= 799999) return 9700;
        if ($amount <= 899999) return 9750;
        if ($amount <= 1000000) return 9776;

        return 12000; 
    }

   public function transactionPerformedByCustomer(Request $request)
    {
        //  Validation
        $request->validate([
            'customer_id' => 'required',
            // 'agent_code' => 'required',
            'transaction_type' => 'required',
            'transaction_amount' => 'required|numeric|min:1'
        ]);
        if (empty($request->agent_code)) {
            # code...
            return back()->with('errorAgent','Agent code is required for withdrawal');
        }

        // Get Customer
        $customer = CustomerProfile::find($request->customer_id);

        if (!$customer) {
            return back()->with('error', 'Customer not found');
        }

        //  Get Agent by agent_code
        $agent = AgentProfile::where('agent_code', $request->agent_code)->first();

        if (!$agent) {
            return back()->with('error', 'Agent not found');
        }

        if ($customer->network_id != $agent->network_id) {
            # code...
            return back()->with('networkError','Please that agent not registered on that network');
        }

        // Only withdrawal allowed
        if ($request->transaction_type !== 'withdrawal') {
            return back()->with('error', 'Invalid transaction type');
        }

        $amount = $request->transaction_amount;

        //  Commission (5%)
        $commission = $amount * 0.05;
        $withdrawalCharge = $this->getWithdrawalCharge($amount);

        $totalDeduction = $amount + $withdrawalCharge;

        //  Check customer balance
        if ($customer->mpesa_balance < $totalDeduction) {
            return back()->with('error', 'Insufficient balance (including withdrawal ' . $amount . ' and charges of ' . $withdrawalCharge . ')');
        }

        //  Update customer balance
        $customer->mpesa_balance -= $totalDeduction;
        $customer->save();

        //  Update agent
        $agent->float_balance += $amount;
        $agent->commission_balance += $commission;
        $agent->save();

        //  Save transaction
        Transaction::create([
            'receipt_no' => 'TXN-' .Str::uuid(),
            'network_id' => $customer->network_id,
            'customer_profile_id' => $customer->id,
            'agent_id' => $agent->id,
            'tx_type' => 'Withdrawal',
            'amount' => $amount,
            'agent_commission' => $commission,
            'charges' => $withdrawalCharge,
            'status' => 'completed'
        ]);

        //  Success message
        return back()->with('success', 'Withdrawal successful');
    }
    
    public function getCustomerTransactions(Request $request)
{
    if (!Session::has('customer_id')) {
        return redirect('customer/customer_login');
    }

    $customerId = Session::get('customer_id');

    $query = Transaction::where('customer_profile_id', $customerId)->with('agent');

    // FILTER BY DATE
    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }

    // FILTER BY MONTH
    if ($request->month) {
        $query->whereMonth('created_at', $request->month);
    }

    // FILTER BY TYPE
    if ($request->type) {
        $query->where('tx_type', $request->type);
    }

    $transactions = $query->latest()->get();

    return view('customer.transactions_customer', compact('transactions'));
}



}
