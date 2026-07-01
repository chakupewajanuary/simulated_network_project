
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            margin: 0;
            padding: 0;
        }

        .container{
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
        }

        h1{
            text-align: center;
            color: white;
        }

        /* CARD */
        .card{
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }

        .balance-card{
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            color: #333;
        }

        /* FORM */
        form{
            margin-top: 20px;
        }

        label{
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input, select{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        input:focus, select:focus{
            border-color: #4facfe;
            outline: none;
        }

        /* BUTTON */
        button{
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #007bff;
        }

        /* ALERTS */
        .alert{
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
        }

        .success{
            background: #d4edda;
            color: #155724;
        }

        .error{
            background: #f8d7da;
            color: #721c24;
        }

        /* HIDDEN INPUT */
        .hidden{
            display: none;
        }

    </style>
</head>
<body>

<div class="container">

    <h1>Welcome Customer 👋</h1>
    <a href="{{ url('customer/transactions') }}">
        View My Transactions
    </a>

    <!-- BALANCE -->
    <div class="card balance-card">
        M-Pesa Balance: Tsh {{$customer->mpesa_balance }}
        <p>Phone Call AirTime: Minutes {{$customer->airtime_balance }}</p>
        <p>MB Bundle: {{$customer->data_mb }} MB</p>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM -->
    <div class="card">
        <h2>Perform Transaction</h2>

        <form action="/customer/dashboard_customer" method="POST">
            @csrf

            <!-- Hidden fields -->
            <!-- <input type="text" name="network_id" value="{{$customer->network_id}} readonly"> -->
            <input type="hidden" name="customer_id" value="{{$customer->id}}">
            <input type="hidden" name="customer_balance" value="{{$customer->mpesa_balance}}">

            <label>Agent Code</label>
            <input type="text" name="agent_code" placeholder="Enter agent code">
            @if(session('errorAgent'))
            <div class="alert error">
                {{ session('errorAgent') }}
            </div>
            @endif

            <!-- return network status -->
            @if(session('networkError'))
            <div class="alert error">
                {{session('networkError')}}
            </div>
            @endif

            <label>Service</label>
            <select name="transaction_type">
                <option value="">Select Service</option>
                <option value="withdrawal">Withdrawal</option>
                <!-- <option value="mb">MB Bundle</option> -->
                <!-- <option value="airtime">Airtime</option> -->
            </select>

            <label>Amount</label>
            <input type="number" name="transaction_amount" placeholder="Enter amount">

            <button type="submit">Submit Transaction</button>
        </form>
    </div>

</div>

</body>
</html>