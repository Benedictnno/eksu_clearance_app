<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Student Login</title>
  <link rel="stylesheet" href="assets/style2.css">

  <style>
        body{
            background-color: #F5F5F5;
            /* color: black; */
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
  
    <nav class="nav" style='margin-bottom:2rem'>
          <a href="index.html">
              <image src="assets/eksulogo.png" alt="logo"/>
          </a>
        
          <span class="spacer"></span>
          <a href="./signup.php" class="btn primary">Student Sign Up</a>
          <a href="./Officer/login.php" class="btn">Officer Login</a>
          <a href="./admin/login.php" class="btn">Admin Login</a>
      </nav>
  <div class="container card"  style='max-width:520px;margin:auto'>

    <h2>Student Login</h2>

    <?php if ($message): ?>
      <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" action="student/signin.php"  class='grid'  >
      <label>Matric No:</label>
      <input class='input' type="text" name="matric_no" required>

      <label>Password:</label>
      <input class='input' type="password" name="password" required>

      <button type="submit" class="btn">Login</button>
    </form>

    <p class='create'>Don’t have an account? <a href="signup.php" class='create'>Create One</a></p>
  </div>
</body>
</html>
