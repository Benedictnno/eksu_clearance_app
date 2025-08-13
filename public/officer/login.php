<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Officer Login</title>
    <!-- Fixed: removed leading slash so CSS loads from public/assets -->
    <link rel='stylesheet' href='../assets/style.css'>
</head>
<body>
    <nav class='nav'>
        <strong> <a href="index.html">EKSU Clearance</a></strong><span class='spacer'></span>
        <!-- Fixed: relative paths to other logins -->
        <a href='../login.php'>Student</a>
        <a href='../admin/login.php'>Admin</a>
    </nav>

    <div class='container'>
        <div class='card' style='max-width:520px;margin:auto'>
            <h2>Officer Login</h2>
            <!-- Fixed: relative form action to process_login.php in officer folder -->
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
