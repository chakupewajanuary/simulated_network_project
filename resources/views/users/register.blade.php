<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register User</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #1e3c72, #2a5298);
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 700px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    h1 {
        text-align: center;
        color: #333;
    }

    h3 {
        margin-top: 20px;
        color: #2a5298;
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    input:focus, select:focus {
        border-color: #2a5298;
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        border: none;
        border-radius: 8px;
        background: #2a5298;
        color: white;
        font-size: 18px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #1e3c72;
    }

    .section {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
    }

    .error-box {
        background: #ffe6e6;
        color: red;
        padding: 10px;
        border-radius: 6px;
        margin-top: 10px;
    }
</style>
</head>

<body>

<div class="container">

<h1>Welcome, {{ $admin->admin_name }}</h1>
<p style="text-align:center;">Register Customer or Agent</p>
@if(session('success'))
    <div class="error-box" style="background: #d4edda; color: #155724;">
        {{ session('success') }}
    </div>
@endif


<form action="/users/register" method="POST">
    @csrf

    <label>Full Name</label>
    <input type="text" name="full_name" value="{{ old('full_name') }}">
    @if(session('errorFullname'))
        <div class="error-box">
            {{ session('errorFullname') }}
        </div>
    @endif

    <label>ID Type</label>
    <select name="id_type">
        <option value="NIDA">NIDA</option>
        <option value="Passport">Passport</option>
        <option value="DriversLicense">Driving License</option>
    </select>

    <label>ID Number</label>
    <input type="text" name="id_number">
    @if(session('errorNida'))
        <div class="error-box">
            {{ session('errorNida') }}
        </div>
    @endif

    <label>User Type</label>
    <!-- <select name="user_type" id="user_type" onchange="toggleForm()">
        <option value="">Select Type</option>
        <option value="customer">Customer</option>
        <option value="agent">Agent</option>
    </select> -->
    <select name="user_type" id="user_type" onchange="toggleForm()">
    <option value="">Select Type</option>
    <option value="customer" {{ old('user_type') == 'customer' ? 'selected' : '' }}>Customer</option>
    <option value="agent" {{ old('user_type') == 'agent' ? 'selected' : '' }}>Agent</option>
</select>

    <!-- Customer -->
    <div id="customerForm" class="section" style="display:none;">
        <h3>Customer Details</h3>

        <label>Network</label>
        <select name="customer_network_id">
            <option value="1">Vodacom</option>
            <option value="2">Airtel</option>
            <option value="3">Halotel</option>
            <option value="4">Yas</option>
        </select>

        <label>Phone Number</label>
        <input type="text" name="customer_phone">
        @if(session('errorPhonenumber'))
            <div class="error-box">
                {{ session('errorPhonenumber') }}
            </div>
        @endif
    </div>

    <!-- Agent -->
    <div id="agentForm" class="section" style="display:none;">
        <h3>Agent Details</h3>

        <label>Network</label>
        <select name="agent_network_id">
            <option value="1">Vodacom</option>
            <option value="2">Airtel</option>
            <option value="3">Halotel</option>
            <option value="4">Yas</option>
        </select>

        <label>Phone Number</label>
        <input type="text" name="agent_phone">
        @if(session('errorPhonenumber'))
            <div class="error-box">
                {{ session('errorPhonenumber') }}
            </div>
        @endif

        <label>Agent Code</label>
        <input type="text" name="agent_code">
        @if(session('errorAgentCode'))
            <div class="error-box">
                {{ session('errorAgentCode') }}
            </div>
        @endif

        <label>TIN</label>
        <input type="text" name="tin">
        @if(session('errorTIN'))
            <div class="error-box">
                {{ session('errorTIN') }}
            </div>
        @endif

        <label>Business License</label>
        <input type="text" name="business_license">
        @if(session('errorBusinessLicense'))
            <div class="error-box">
                {{ session('errorBusinessLicense') }}
            </div>
        @endif
    </div>

    <button type="submit">Register User</button>
</form>

<!-- Errors -->
@if ($errors->any())
    <div class="error-box">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</div>

<script>
   

    function toggleForm() {
        let type = document.getElementById('user_type').value;

        document.getElementById('customerForm').style.display = 'none';
        document.getElementById('agentForm').style.display = 'none';

        if (type === 'customer') {
            document.getElementById('customerForm').style.display = 'block';
        } else if (type === 'agent') {
            document.getElementById('agentForm').style.display = 'block';
        }
    }
    window.onload = function() {
        toggleForm();
    }
</script>

</body>
</html>