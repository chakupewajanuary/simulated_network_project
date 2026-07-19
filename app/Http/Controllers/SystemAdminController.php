<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemAdmin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\AgentProfile;

class SystemAdminController extends Controller
{
    // SHOW REGISTER FORM
    public function showRegister()
    {
        return view('admin.register');
    }

    // REGISTER ADMIN
    public function register(Request $request)
    {
        $request->validate([
            'admin_name' => 'required',
            'employee_id' => 'required|unique:system_admins',
            'role' => 'required',
            'password' => 'required|min:4'
        ]);

        SystemAdmin::create([
            'admin_name' => $request->admin_name,
            'employee_id' => $request->employee_id,
            'role' => $request->role,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/admin/login')->with('success', 'Admin Registered');
    }

    // SHOW LOGIN FORM
    public function showLogin()
    {
        return view('admin.login');
    }

    // LOGIN
    public function login(Request $request)
    {
        $admin = SystemAdmin::where('employee_id', $request->employee_id)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            Session::put('admin_id', $admin->id);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // DASHBOARD
    public function dashboard()
    {
        if (!Session::has('admin_id')) {
            return redirect('/admin/login');
        }

        $admin = SystemAdmin::find(Session::get('admin_id'));

        return view('admin.dashboard', compact('admin'));
    }
    public function logout()
    {
        Session::forget('admin_id');
        return redirect('/admin/login');
    }


    public function showUserRegister()
    {
        if (!Session::has('admin_id')) {
            return redirect('/admin/login');
        }

        $admin = SystemAdmin::find(Session::get('admin_id'));

        // return view('admin.dashboard', compact('admin'));
        return view('users/register', compact('admin'));
        // return view('admin.dashboard', compact('admin'));
    }
    public function registerUserBySystemAdmin(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'id_type' => 'required',
            'id_number' => 'required|string',



            'user_type' => 'required',

            // 'network_id' => 'required_if:user_type,customer,agent',
            'customer_phone' => 'required_if:user_type,customer',
            'agent_phone' => 'required_if:user_type,agent',
            // 'agent_code' => 'required_if:user_type,agent',
            // 'tin' => 'required_if:user_type,agent',
            // 'business_license'=>'required_if:user_type,agent'



        ]);

        // FULL NAME
        if (!preg_match('/^[A-Za-z]+(\s[A-Za-z]+)+$/', $request->full_name)) {
            return back()->with('errorFullname', 'Invalid full name. Example: John Chakupewa');
        }



        // NIDA NUMBER
        if (!preg_match('/^[0-9]{8}-[0-9]{5}-[0-9]{5}-[0-9]{2}$/', $request->id_number)) {
            return back()->with('errorNida', 'Invalid NIDA format. Example: 19981234-12345-12345-12');
        }


        $user = User::create([
            'full_name' => $request->full_name,
            'id_type' => $request->id_type,
            'id_number' => $request->id_number,
            'created_by_admin_id' => Session::get('admin_id'),
        ]);
        // 2. Check type
        if ($request->user_type === 'customer') {

            $createpass = 123456;
            // PHONE (Tanzania format)
            if (!preg_match('/^(0(6|7)[0-9]{8}|\+255(6|7)[0-9]{8})$/', $request->customer_phone)) {
                return back()->with('errorPhonenumber', 'Invalid phone number. Example: 0712345678 or +255712345678');
            }

            CustomerProfile::create([
                'user_id' => $user->id,
                'network_id' => $request->customer_network_id,
                'account_phone_number' => $request->customer_phone,
                'mpesa_balance' => 0.00,
                'airtime_balance' => 0.00,
                'data_mb' => 0,
                'status' => 'Active',
                'password' => Hash::make($createpass)
            ]);


        } elseif ($request->user_type === 'agent') {
            $createpass = 123456;
            // PHONE (Tanzania format)
            if (!preg_match('/^(0(6|7)[0-9]{8}|\+255(6|7)[0-9]{8})$/', $request->agent_phone)) {
                return back()->with('errorPhonenumber', 'Invalid phone number. Example: 0712345678 or +255712345678');
            }
            // AGENT CODE (digits only)
            if (!preg_match('/^[0-9]{4,10}$/', $request->agent_code)) {
                return back()->with('errorAgentCode', 'Invalid Agent Code. Use 4–10 digits only. Example: 1234 or 567890');
            }
            // TIN NUMBER
            if (!preg_match('/^[0-9]{3}-[0-9]{3}-[0-9]{3}$/', $request->tin)) {
                return back()->with('errorTIN', 'Invalid TIN. Example: 123-456-789');
            }
            // BUSINESS LICENSE
            if (!preg_match('/^BLA-[A-Z]{3}-[0-9]{4}-[0-9]{6}$/', $request->business_license)) {
                return back()->with(
                    'errorBusinessLicense',
                    'Invalid Business License. Example: BLA-MOR-2026-000123'
                );
            }

            // Business License


            AgentProfile::create([
                'user_id' => $user->id,
                'network_id' => $request->agent_network_id,
                'account_phone_number' => $request->agent_phone,
                'agent_code' => $request->agent_code,
                'tin' => $request->tin,
                'business_license' => $request->business_license,
                'float_balance' => 100000.00,
                'commission_balance' => 0.00,
                'password' => Hash::make($createpass)
            ]);

        }

        return back()->with('success', 'User registered successfully');
    }
}