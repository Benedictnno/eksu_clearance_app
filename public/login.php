<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>EKSU Clearance - Login</title>
    <!-- Use relative path for CSS -->
    <link rel='stylesheet' href='assets/style.css'>
</head>
<body>
    <nav class='nav'>
        <strong> <a href="index.html">EKSU Clearance</a></strong><span class='spacer'></span>
        <!-- Relative links so they work inside public/ -->
        <a href='officer/login.php'>Officer</a>
        <a href='admin/login.php'>Admin</a>
    </nav>

    <div class='container'>
        <div class='card' style='max-width:600px;margin:auto'>
            <h2>Student Login</h2>
            <p class='small'>
                Enter your matric number and last name. First login will create your profile.
            </p>
            <!-- Relative form action so it stays in project -->
            <form method='post' action='student/auth.php' class='grid'>
                <label>
                    Matric Number
                    <input class='input' name='matric_no' required placeholder='CSC/19/1234'>
                </label>
                <label>
                    Last Name
                    <input class='input' name='last_name' required placeholder='Surname'>
                </label>
                <label>
                    First Name (first login)
                    <input class='input' name='first_name' placeholder='First name'>
                </label>
                <label>
                    Email
                    <input class='input' name='email' type='email' placeholder='you@example.com'>
                </label>
                <label>
                    Department
                    <input class='input' name='department' placeholder='Computer Science'>
                </label>
                <div>
                    <button class='btn primary'>Login</button>
                </div>
            </form>
        </div>
    </div>

    <footer>© EKSU Clearance System</footer>
</body>
</html>
