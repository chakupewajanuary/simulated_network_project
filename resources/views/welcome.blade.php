<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Money System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(to right, #4facfe, #00f2fe);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 16px;
            max-width: 800px;
            margin: 10px auto;
            line-height: 1.6;
        }

        /* NAV SECTION */
        .container {
            width: 90%;
            margin: -40px auto 40px auto;
        }

        .nav-boxes {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 250px;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .card a {
            display: inline-block;
            padding: 10px 15px;
            background: #4facfe;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .card a:hover {
            background: #2196f3;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 14px;
        }

    </style>
</head>

<body>

    <!-- HERO -->
    <div class="hero">
        <h1>Welcome to Digital Money Network System</h1>
        <p>
            A secure and innovative platform connecting agents, customers, and administrators 
            to enable seamless digital financial transactions that simulate real money in a 
            fully electronic environment.
        </p>
        <p>
            No need to visit physical banks — manage, transfer, and receive money anytime, anywhere.
        </p>
    </div>

    <!-- NAV CARDS -->
    <div class="container">

        <div class="nav-boxes">

            <div class="card">
                <h3>System Admin</h3>
                <p>Manage system operations, users, and overall platform control.</p>
                <a href="/admin/login">Login</a>
            </div>

            <div class="card">
                <h3>Customer</h3>
                <p>Send, receive, and manage your digital money easily and securely.</p>
                <a href="customer/customer_login">Login</a>
            </div>

            <div class="card">
                <h3>Agent</h3>
                <p>Perform transactions, assist customers, and earn commissions.</p>
                <a href="agent/login_agent">Login</a>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 Digital Money System | All Rights Reserved
        <p style="margin-top: 10px;">Designed by Chakupewa January</p>
    </div>

</body>
</html>