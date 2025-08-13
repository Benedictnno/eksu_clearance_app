<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Admin Login</title>
    <!-- Fixed: removed leading slash so CSS loads correctly -->
    <link rel='stylesheet' href='../assets/style.css'>
</head>
<body>
    <nav class='nav'>
        <strong> <a href="index.html">EKSU Clearance</a></strong><span class='spacer'></span>
        <!-- Fixed: relative links -->
        <a href='../login.php'>Student</a>
        <a href='../officer/login.php'>Officer</a>
    </nav>

    <div class='container'>
        <div class='card' style='max-width:520px;margin:auto'>
            <h2>Admin Login</h2>
            <!-- Fixed: relative form action -->
            <form method='post' action='process_login.php' class='grid'>
                <label>
                    Email
                    <input class='input' type='email' name='email' required>
                </label>
                <label>
                    Password
                    <input class='input' type='password' name='password' required>
                </label>
                <div>
                    <button class='btn primary'>Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
