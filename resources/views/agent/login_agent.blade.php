<!-- <style>
    form{
        width: 500px;
        height: 400px;
        border: 2px solid black;
        font-size: 20px;
        margin-left: 30%;
        background-color: gray;
        color: white;
        border-radius: 50px;
        

        input{
            width: 90%;
            height: 30px;
            margin-bottom: 20px;
        }
        button{
            margin-left: 30%;
            width: 90px;
            height: 30px;
            background-color: gray;
            color: white;
        }
    }
</style> -->


<!-- <div>
    
    <form action="/agent/login_agent" method="POST">
        @csrf
        <h1>Agent Login via bellow form</h1>
        <label for="">Agent Username(Code)</label>
        <input type="text" name="agent_code">
        <label for="">Password</label>
        <input type="password" name="password">
        <button type="submit">Agent SignIn</button>
    </form>
   
</div> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Login</title>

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

        <h1>Agent Login</h1>

        @if(session('errorMessage'))
            <div class="error">
                {{ session('errorMessage') }}
            </div>
        @endif

        <form action="/agent/login_agent" method="POST">
            @csrf

            <label>Agent Username(Agent Code)</label>
            <input type="text" name="agent_code" placeholder="Enter agent code">

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password">

            <button type="submit">Sign In</button>
            <li><a href="{{url('')}}">Home</a></li>
        </form>

    </div>

</body>
</html>