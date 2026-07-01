<?php

namespace App\Http\Controllers;
use App\Models\CustomerProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class CustomerProfileController extends Controller
{
    //
    public function showCustomerSignIn(){
        return view('customer.customer_login');
    }

    public function customerSignIn(Request $request){
        $request->validate([
            'customer_phone'=>'required',
            'password'=>'required'
        ]);

        $customer = CustomerProfile::where('account_phone_number', $request->customer_phone)->first();
        if ($customer && Hash::check($request->password,$customer->password)) {
            # code...
            session::put('customer_id',$customer->id);
            return redirect('customer/customer_dashboard');
        }else{
            return back()->with('errorMessage','Invalid Cridentials SignIn');

        }

    }

    public function showCustomerDashboard(){
     

        if (!Session::has('customer_id')) {
            return redirect('customer/customer_login');
        }

        $customer = CustomerProfile::find(Session::get('customer_id'));

        return view('customer.customer_dashboard', compact('customer'));
    }
}
