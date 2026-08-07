<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerProfile;
use App\Models\AgentProfile;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Network;
// use App\Models\Transaction;
// use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class CustomerApiController extends Controller
{


    // Customer Login
    public function login(Request $request)
    {

        $request->validate([

            'phone' => 'required',

            'password' => 'required'

        ]);



        $customer = CustomerProfile::with('user')
            ->where(
                'account_phone_number',
                $request->phone
            )
            ->first();



        if (!$customer) {


            return response()->json([

                'success' => false,

                'message' => 'Customer not found'

            ], 404);


        }




        if (
            !Hash::check(
                $request->password,
                $customer->password
            )
        ) {


            return response()->json([

                'success' => false,

                'message' => 'Invalid password'

            ], 401);


        }

        // network name
        // $networkName = Network::find('netword_id',$customer->network_id)->name;




        return response()->json([


            'success' => true,


            'message' => 'Login successful',



            'customer' => [


                'id' => $customer->id,


                'name' => $customer->user->full_name,


                'phone' => $customer->account_phone_number,


                'network_id' => $customer->network_id,

                'network_name' => $customer->network->network_name,


                'mpesa_balance' => $customer->mpesa_balance,


                'airtime_balance' => $customer->airtime_balance,


                'data_mb' => $customer->data_mb


            ]



        ]);

    }






    // Customer Dashboard Data
    public function dashboard(Request $request)
    {


        $request->validate([

            'customer_id' => 'required'

        ]);



        $customer = CustomerProfile::with('user')

            ->find($request->customer_id);



        if (!$customer) {


            return response()->json([

                'success' => false,

                'message' => 'Customer not found'

            ], 404);


        }




        return response()->json([


            'success' => true,


            'customer' => [


                'id' => $customer->id,


                'name' => $customer->user->full_name,


                'phone' => $customer->account_phone_number,


                'mpesa_balance' => $customer->mpesa_balance,


                'airtime_balance' => $customer->airtime_balance,


                'data_mb' => $customer->data_mb


            ]


        ]);

    }







    // Customer Transaction History
    public function transactions(Request $request)
    {


        $request->validate([

            'customer_id' => 'required'

        ]);



        $transactions = Transaction::with('agent')

            ->where(

                'customer_profile_id',

                $request->customer_id

            )

            ->latest()

            ->get();




        return response()->json([


            'success' => true,


            'transactions' => $transactions


        ]);


    }






    // Refresh Customer Balance
    public function balance(Request $request)
    {


        $request->validate([

            'customer_id' => 'required'

        ]);



        $customer = CustomerProfile::find(

            $request->customer_id

        );



        if (!$customer) {


            return response()->json([

                'success' => false,

                'message' => 'Customer not found'


            ], 404);


        }




        return response()->json([


            'success' => true,


            'balance' => [


                'mpesa_balance' =>
                    $customer->mpesa_balance,


                'airtime_balance' =>
                    $customer->airtime_balance,


                'data_mb' =>
                    $customer->data_mb


            ]



        ]);


    }
    // customer withdrawal transaction
    public function customerWithdrawal(Request $request)
    {

        $request->validate([

            'customer_phone' => 'required',

            'agent_code' => 'required',

            'transaction_type' => 'required',

            'transaction_amount' => 'required|numeric|min:1'

        ]);



        DB::beginTransaction();


        try {


            // FIND CUSTOMER BY PHONE

            $customer = CustomerProfile::where(
                'account_phone_number',
                $request->customer_phone
            )->first();



            if (!$customer) {

                return response()->json([

                    'success' => false,

                    'message' => 'Customer not found'

                ], 404);

            }





            // FIND AGENT

            $agent = AgentProfile::where(

                'agent_code',

                $request->agent_code

            )->first();




            if (!$agent) {

                return response()->json([

                    'success' => false,

                    'message' => 'Agent not found'

                ], 404);

            }




            // CHECK NETWORK


            if ($customer->network_id != $agent->network_id) {


                return response()->json([

                    'success' => false,

                    'message' => 'Agent belongs to different network'

                ], 422);


            }





            // ONLY WITHDRAWAL


            if ($request->transaction_type != 'withdrawal') {


                return response()->json([

                    'success' => false,

                    'message' => 'Invalid transaction type'

                ], 422);


            }




            $amount =
                $request->transaction_amount;




            // CHARGE

            $charge =
                $this->getWithdrawalCharge($amount);



            $total =
                $amount + $charge;




            // CUSTOMER BALANCE


            if ($customer->mpesa_balance < $total) {


                return response()->json([

                    'success' => false,

                    'message' => 'Insufficient customer balance'

                ], 422);


            }





            // COMMISSION

            $commission =
                $amount * 0.05;






            // CUSTOMER REDUCE BALANCE

            $customer->mpesa_balance -= $total;

            $customer->save();





            // AGENT RECEIVE FLOAT

            $agent->float_balance += $amount;


            $agent->commission_balance += $commission;


            $agent->save();







            // SAVE TRANSACTION


            $transaction = Transaction::create([


                'receipt_no' => 'TXN-' . Str::uuid(),


                'network_id' => $customer->network_id,


                'customer_profile_id' => $customer->id,


                'agent_id' => $agent->id,


                'tx_type' => 'Withdrawal',


                'amount' => $amount,


                'agent_commission' => $commission,


                'charges' => $charge,


                'status' => 'completed'


            ]);





            DB::commit();





            return response()->json([


                'success' => true,


                'message' => 'Transaction successful',


                'data' => [


                    'transaction_id' => $transaction->id,


                    'receipt_no' => $transaction->receipt_no,


                    'commission' => $commission,


                    'amount' => $transaction->amount,


                    'charges' => $charge,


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




    private function getWithdrawalCharge($amount)
    {


        if ($amount <= 999)
            return 185;
        if ($amount <= 1999)
            return 360;
        if ($amount <= 2999)
            return 410;
        if ($amount <= 3999)
            return 614;
        if ($amount <= 4999)
            return 677;
        if ($amount <= 9999)
            return 1056;
        if ($amount <= 19999)
            return 1645;
        if ($amount <= 49999)
            return 2769;
        if ($amount <= 99999)
            return 3273;
        if ($amount <= 199999)
            return 4357;

        return 12000;


    }

    public function customerTransactions($id)
    {
        $transactions = Transaction::where(
            'customer_profile_id',
            $id
        )
            ->with('agent')
            ->latest()
            ->get();


        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function profile($id)
    {
        $customer = CustomerProfile::find($id);

        if (!$customer) {
            return response()->json([
                'message' => 'Customer not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $customer
        ]);
    }



}