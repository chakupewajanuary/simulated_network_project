<style>
    label{
        display: block;
    }
    .register-container {
        max-width: 800px;
        margin: 20px auto;
        padding: 40px;
        background: #f4f4f4;
        border-radius: 8px;
        margin-left: 50px;
        display: block;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
    }
</style>

<div class="register-container">
    
<h1>Hello, {{ $admin->admin_name }} welcome to Register User</h1>

{{-- SELECT USER TYPE (GET FORM) --}}
<form method="GET">
    <label>User Type</label>
    <select name="user_type" onchange="this.form.submit()">
        <option value="">Select Type</option>
        <option value="customer" {{ request('user_type') == 'customer' ? 'selected' : '' }}>Customer</option>
        <option value="agent" {{ request('user_type') == 'agent' ? 'selected' : '' }}>Agent</option>
    </select>
</form>

<br><hr><br>

{{-- MAIN REGISTER FORM --}}
@if(request('user_type'))
<form action="/users/register" method="POST">
    @csrf

    <input type="hidden" name="user_type" value="{{ request('user_type') }}">

    <label>Full Name</label>
    <input type="text" name="full_name" value="{{ old('full_name') }}">

    <label>ID Type</label>
    <select name="id_type">
        <option value="NIDA">NIDA</option>
        <option value="Passport">PASSPORT</option>
        <option value="DriversLicense">DRIVING LICENSE</option>
    </select>

    <label>ID Number</label>
    <input type="text" name="id_number" value="{{ old('id_number') }}">

    {{-- CUSTOMER FORM --}}
    @if(request('user_type') == 'customer')
    <div>
        <h3>Customer Details</h3>

        <label>Network</label>
        <select name="network_id">
            <option value="1">Vodacom</option>
            <option value="2">Airtel</option>
            <option value="3">Halotel</option>
            <option value="4">Yas</option>
        </select>

        <label>Account Phone</label>
        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}">
    </div>
    @endif

    {{-- AGENT FORM --}}
    @if(request('user_type') == 'agent')
    <div>
        <h3>Agent Details</h3>

        <label>Network</label>
        <select name="network_id">
            <option value="1">Vodacom</option>
            <option value="2">Airtel</option>
            <option value="3">Halotel</option>
            <option value="4">Yas</option>
        </select>

        <label>Account Phone</label>
        <input type="text" name="agent_phone" value="{{ old('agent_phone') }}">

        <label>Agent Code</label>
        <input type="text" name="agent_code" value="{{ old('agent_code') }}">

        <label>TIN</label>
        <input type="text" name="tin" value="{{ old('tin') }}">
    </div>
    @endif

    <button type="submit">Register User</button>
</form>
@endif

{{-- ERRORS --}}
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- SUCCESS --}}
@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

</div>


public function registerUserBySystemAdmin(Request $request)
{
    // VALIDATION
    $request->validate([
        'full_name' => 'required',
        'id_type' => 'required',
        'id_number' => 'required|unique:users',

        'user_type' => 'required',

        'network_id' => 'required_if:user_type,customer,agent',

        'customer_phone' => 'required_if:user_type,customer',
        'agent_phone' => 'required_if:user_type,agent',

        'agent_code' => 'required_if:user_type,agent',
        'tin' => 'required_if:user_type,agent',
    ]);

    // CREATE USER
    $user = User::create([
        'full_name' => $request->full_name,
        'id_type' => $request->id_type,
        'id_number' => $request->id_number,
        'created_by_admin_id' => Session::get('admin_id'),
    ]);

    // CUSTOMER
    if ($request->user_type === 'customer') {

        CustomerProfile::create([
            'user_id' => $user->id,
            'network_id' => $request->network_id,
            'account_phone_number' => $request->customer_phone,
            'mpesa_balance' => 0.00,
            'airtime_balance' => 0.00,
            'data_mb' => 0,
            'status' => 'Active',
            'password' => Hash::make("12344490")
        ]);

    }

    // AGENT
    elseif ($request->user_type === 'agent') {

        AgentProfile::create([
            'user_id' => $user->id,
            'network_id' => $request->network_id,
            'account_phone_number' => $request->agent_phone,
            'agent_code' => $request->agent_code,
            'tin' => $request->tin,
            'float_balance' => 0.00,
            'commission_balance' => 0.00,
            'password' => Hash::make("12344490")
        ]);

    }

    return back()->with('success', 'User registered successfully');
}