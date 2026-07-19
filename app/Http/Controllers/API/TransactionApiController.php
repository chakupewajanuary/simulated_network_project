<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerProfile;
use App\Models\AgentProfile;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionApiController extends Controller
{
    public function submitTransaction(Request $request)
    {
        $request->validate([
            'agent_code' => 'required',
            // 'network_id' => 'required',
            'customer_phone' => 'required',
            'transaction_type' => 'required',
            'transaction_amount' => 'required|numeric|min:1'
        ]);

        DB::beginTransaction();

        try {

            // $agent = AgentProfile::find($request->agent_id);
            $agent = AgentProfile::where('agent_code', $request->agent_code)->first();

            if (!$agent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Agent not found'
                ], 404);
            }

            $customer = CustomerProfile::where('account_phone_number', $request->customer_phone)->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            if ($agent->network_id != $customer->network_id) {

                return response()->json([
                    'success' => false,
                    'message' => 'Customer belongs to different network'
                ], 422);
            }

            if ($agent->float_balance < $request->transaction_amount) {

                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient agent float'
                ], 422);
            }

            $commission = 0;
            $txType = '';

            switch ($request->transaction_type) {

                case 'deposit':

                    $txType = 'Deposit';

                    $customer->mpesa_balance += $request->transaction_amount;
                    $customer->save();

                    $agent->float_balance -= $request->transaction_amount;

                    $commission = $request->transaction_amount * 0.01;

                    $agent->commission_balance += $commission;
                    $agent->save();

                    break;

                case 'bundle':

                    $txType = 'MB_Bundle';

                    $mb = $request->transaction_amount / 2.04;

                    $customer->data_mb += $mb;
                    $customer->save();

                    $agent->float_balance -= $request->transaction_amount;

                    $commission = $request->transaction_amount * 0.06;

                    $agent->commission_balance += $commission;
                    $agent->save();

                    break;

                case 'minutes':

                    $txType = 'Airtime';

                    $airtime = $request->transaction_amount / 5;

                    $customer->airtime_balance += $airtime;
                    $customer->save();

                    $agent->float_balance -= $request->transaction_amount;

                    $commission = $request->transaction_amount * 0.05;

                    $agent->commission_balance += $commission;
                    $agent->save();

                    break;

                default:

                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid transaction type'
                    ], 422);
            }

            $transaction = Transaction::create([
                'receipt_no' => 'TXN-' . Str::uuid(),
                'network_id' => $customer->network_id,
                'customer_profile_id' => $customer->id,
                'agent_id' => $agent->id,
                'tx_type' => $txType,
                'amount' => $request->transaction_amount,
                'agent_commission' => $commission,
                'charges' => 0,
                'status' => 'completed'
            ]);

            // get customer name from user table
            // $customer_name= $customer->user->full_name;
            $customer_name = User::where('id', $customer->user_id)->first();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction successful',
                'data' => [
                    'transaction_id' => $transaction->id,
                    'receipt_no' => $transaction->receipt_no,
                    'commission' => $commission,
                    'amount' => $transaction->amount,
                    'customer_phone' => $customer->account_phone_number,
                    'customer_name' => $customer->user->full_name,
                    'agent_code' => $agent->agent_code
                ]
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // get customer profile for response 
    public function verifyCustomer(Request $request)
    {
        $customer = CustomerProfile::with('user')
            ->where(
                'account_phone_number',
                $request->customer_phone
            )
            ->first();

        if (!$customer) {

            return response()->json([
                'success' => false,
                'message' => 'Customer not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [

                'customer_name' => $customer->user->full_name,

                'customer_phone' => $customer->account_phone_number,

                'network_id' => $customer->network_id,

                'customer_id' => $customer->id,
            ]
        ]);
    }


    // reverse completed transaction
    public function reverseTransaction(Request $request)
    {
        $request->validate([
            'receipt_no' => 'required'
        ]);

        DB::beginTransaction();

        try {

            // get transaction by receipt number
            $transaction = Transaction::where(
                'receipt_no',
                $request->receipt_no
            )->first();

            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            // prevent reversing twice
            if ($transaction->status == 'cancelled') {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction already reversed'
                ], 422);
            }

            // allow reverse within four hours only
            if ($transaction->created_at->addHours(4)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction can only be reversed within 4 hours, Please contact Customer Care(100) for assistance'
                ], 422);
            }

            // get agent
            $agent = AgentProfile::find($transaction->agent_id);

            // get customer
            $customer = CustomerProfile::find($transaction->customer_profile_id);

            if (!$agent || !$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Agent or customer not found'
                ], 404);
            }

            $amount = $transaction->amount;

            if ($amount > $customer->mpesa_balance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient customer balance, you cannot reverse this transaction'
                ], 422);
            }

            $commission = $transaction->agent_commission;

            // reverse based on transaction type
            switch ($transaction->tx_type) {

                case 'Deposit':

                    $agent->float_balance += $amount;

                    $customer->mpesa_balance -= $amount;

                    break;

                case 'MB_Bundle':

                    $agent->float_balance += $amount;

                    $customer->data_mb -= ($amount / 2.04);

                    break;

                case 'Airtime':

                    $agent->float_balance += $amount;

                    $customer->airtime_balance -= ($amount / 5);

                    break;

                default:

                    return response()->json([
                        'success' => false,
                        'message' => 'Unsupported transaction type'
                    ], 422);
            }

            // deduct agent commission
            $agent->commission_balance -= $commission;

            $agent->save();

            $customer->save();

            // mark transaction as cancelled
            $transaction->status = 'reversed';

            $transaction->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction reversed successfully',
                'data' => [
                    'receipt_no' => $transaction->receipt_no,
                    'amount' => $amount,
                    'commission' => $commission,
                    'status' => $transaction->status
                ]
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}