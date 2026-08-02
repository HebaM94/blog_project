<?php
session_start();

$email = $_POST['email'] ?? '';     // IF NOT EMAIL TEHN ASSIGN EMPTY STRING TO $EMAIL
$pass = $_POST['password'] ?? '';  // IF NOT PASSWORD TEHN ASSIGN EMPTY STRING TO $PASSWORD

$error= '';

require '../config.php';  // INCLUDE THE CONFIG FILE TO CONNECT TO THE DATABASE

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // CHECK IF THE REQUEST METHOD IS POST
     if (empty($email) || empty($pass)) {  // CHECK IF THE EMAIL OR PASSWORD IS EMPTY
        $error = "Email and password are required.";

       // only run database code if connection actually worked ($conn is an instance of PDO)
    } else if ($conn instanceof PDO && emailExists($conn, $email)) {  // CHECK IF THE EMAIL ALREADY EXISTS IN THE DATABASE
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");  // PREPARE THE SQL STATEMENT
        $stmt->execute([$email]); // EXECUTE THE STATEMENT
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($pass, $user['password'])) {  // VERIFY THE PASSWORD
          $_SESSION['user_id'] = $user['id'];
          $_SESSION['user_email'] = $user['email'];  // STORE THE USER ID IN THE SESSION
          header("Location: dashboard.php");  // REDIRECT TO DASHBOARD PAGE
          $stmt = null;
          $conn = null;
        } else {
            $error = "Invalid password.";
        }
    } else {
      $error = "Email does not exist.";
    }   
}

function emailExists(?PDO $pdo, string $email): bool {
    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE email=?");
    $stmt->execute([$email]); 
    return $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-card">
    <div class="tabs">
      <button class="tab-btn" onclick="showTab('register.php')">Register</button>
      <button class="tab-btn active">Login</button>
    </div>
    <div class="tab-panels">
      <div class="tab-panel" id="login-panel">
        <p class="panel-title">Welcome</p> 
        <p class="panel-sub">Login to your account</p>

       <?php if ($error != '') { ?>
            <p class="msg error"><?php echo $error; ?></p>
        <?php } ?>
        <form method="post">
          <div class="field">
            <label>Email</label>
            <input type="text" name="email" placeholder="you@example.com">
          </div>
          <div class="field">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••">
          </div>
          <button class="btn-submit">Login</button>
        </form>
      </div>
    </div>
  </div>
<script src="script.js"></script>

</body>
</html>