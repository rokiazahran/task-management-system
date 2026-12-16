
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f9fc;
            color: #29243d;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #6c4ab6;
        }

        .nav-links a {
            text-decoration: none;
            margin-left: 20px;
            color: #29243d;
            font-weight: bold;
        }

        .login {
            border: 1px solid #6c4ab6;
            padding: 10px 20px;
            border-radius: 6px;
        }

        .register {
            background: #6c4ab6;
            color: white !important;
            padding: 11px 20px;
            border-radius: 6px;
        }

        .hero {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
        }

        .hero h1 {
            font-size: 48px;
            max-width: 700px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #6c4ab6;
        }

        .hero p {
            font-size: 18px;
            color: #777;
            max-width: 550px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .get-started {
            display: inline-block;
            background: #6c4ab6;
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 7px;
            font-weight: bold;
        }

        .get-started:hover,
        .register:hover {
            background: #573895;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #888;
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 34px;
            }

            nav {
                padding: 20px 5%;
            }

            .logo {
                font-size: 20px;
            }

            .nav-links a {
                margin-left: 8px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">Task Manager</div>

        <div class="nav-links">
            <a href="{{ route('login') }}" class="login">Login</a>
            <a href="{{ route('register') }}" class="register">Register</a>
        </div>
    </nav>

    <section class="hero">
        <h1>
            Organize Your Work,
            <span>Achieve More.</span>
        </h1>

        <p>
            Manage your daily tasks, track your progress,
            and stay organized with a simple and effective
            task management system.
        </p>

        <a href="{{ route('register') }}" class="get-started">
            Get Started
        </a>
    </section>

    <footer>
        © {{ date('Y') }} Task Manager. All rights reserved.
    </footer>

</body>
</html>
