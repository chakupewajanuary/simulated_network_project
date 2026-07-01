<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container{
            background: #fff;
            padding: 35px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2{
            margin-bottom: 20px;
            color: #333;
        }

        input{
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus{
            border-color: #4facfe;
            outline: none;
        }

        button{
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #3a8dde;
        }

        .error{
            background: #ffe0e0;
            color: #b30000;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .icon{
            font-size: 35px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="icon">👨‍💼</div>

        <h2>Admin Login</h2>

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/admin/login">
            @csrf

            <input type="text" name="employee_id" placeholder="Enter Employee ID">

            <input type="password" name="password" placeholder="Enter Password">

            <button type="submit">Login</button>
        </form>

    </div>

</body>
</html>