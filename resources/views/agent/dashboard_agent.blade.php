<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard</title>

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

    <h1>Welcome Agent 👋</h1>
   <a href="/agent/transactions">View My Transactions</a>

    <!-- BALANCE -->
    <div class="card balance-card">
        Float Balance: Tsh {{$agent->float_balance}}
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

        <form action="/agent/dashboard_agent" method="POST">
            @csrf

            <!-- Hidden fields -->
            <input type="hidden" name="agent_id" value="{{$agent->id}}">
            <input type="hidden" name="agent_balance" value="{{$agent->float_balance}}">

            @if(session('networkError'))
            <div class="alert error">
                {{session('networkError')}}
            </div>
            @endif

            <label>Customer Phone</label>
            <input type="text" name="customer_phone" placeholder="Enter phone number">

            <label>Service</label>
            <select name="transaction_type">
                <option value="">Select Service</option>
                <option value="deposit">Deposit</option>
                <option value="mb">MB Bundle</option>
                <option value="airtime">Airtime</option>
            </select>

            <label>Amount</label>
            <input type="number" name="transaction_amount" placeholder="Enter amount">

            <button type="submit">Submit Transaction</button>
        </form>
    </div>

</div>

</body>
</html>