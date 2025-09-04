<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Officer Login</title>
    <!-- Fixed: removed leading slash so CSS loads from public/assets -->
    <link rel='stylesheet' href='../assets/style2.css'>

    <style>
        body{
            background-color: #F5F5F5;
            color: black;
        }
        .nav{
            background-color: #981B1B;
        }
        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 10px;
            background: #F99610;
            color: #cfd3ee;
            cursor: pointer;
            color: white;
        }
        .hero {
            text-align: center;
            padding: 50px 20px;
        }
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .hero p {
            color: var(--muted);
            max-width: 700px;
            margin: auto;
            font-size: 1.1rem;
        }
        .section {
            margin: 50px 0;
        }
        .section h2 {
            margin-bottom: 16px;
            text-align: center;
        }
        .benefits, .guidelines {
            display: grid;
            gap: 20px;
        }
        .benefit-card, .guide-card {
            background-color: #981B1B;
            color: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #202544;
        }
    </style>
</head>
<body>
      <nav class="nav">
        <a href="index.html">

            <image src="../assets/eksulogo.png" alt="logo"/>
        </a>
      
        <span class="spacer"></span>
        <a href="../login.php" class="btn primary">Student Login</a>
        <a href="../admin/login.php" class="btn">Admin Login</a>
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
