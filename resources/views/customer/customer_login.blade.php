<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card{
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1{
            margin-bottom: 20px;
            color: #333;
        }

        label{
            display: block;
            text-align: left;
            margin-top: 15px;
            font-weight: bold;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        input:focus{
            border-color: #667eea;
            outline: none;
        }

        button{
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #5a67d8;
        }

        .error{
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

    </style>
</head>
<body>

    <div class="login-card">

        <h1>Customer Login</h1>

        @if(session('errorMessage'))
            <div class="error">
                {{ session('errorMessage') }}
            </div>
        @endif

        <form action="/customer/customer_login" method="POST">
            @csrf

            <label>Phone Number</label>
            <input type="text" name="customer_phone" placeholder="Enter phone number">

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password">

            <button type="submit">Sign In</button>
        </form>

    </div>

</body>
</html>