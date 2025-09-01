<?php
  session_start();
  include('../server/connection.php');
  if (isset($_SESSION['admin_logged_in'])) {
    header('location: dashboard.php');
    exit();
  }
  if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $statement = $connect -> prepare("SELECT admin_id, admin_name, admin_email, admin_password FROM admins where admin_email = ? AND admin_password = ? LIMIT 1");
    $statement -> bind_param('ss', $email, $password);
    if ($statement -> execute()) {
      $statement -> bind_result($admin_id, $admin_name, $admin_email, $admin_password);
      $statement -> store_result();
      if ($statement -> num_rows() == 1) {
        $statement -> fetch();
        $_SESSION['admin_id'] = $admin_id;
        $_SESSION['admin_name'] = $admin_name;
        $_SESSION['admin_email'] = $admin_email;
        $_SESSION['admin_logged_in'] = true;
        header('location: dashboard.php?login_success=logged in successfully');
      }
      else {
        header('location: login.php?error=could not verify your account');
      }
    }
    else {
      header('location: login.php?error=something went wrong');
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Login admin</title>
</head>
<body>
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <div class="login-light"></div>
        <div class="login-box">
            <form id="login-form" class="mx-auto" action="login.php" method="post">
                <input type="checkbox" class="input-check" id="input-check">
                <label for="input-check" class="toggle">
                    <span class="text off">off</span>
                    <span class="text on">on</span>
                </label>
                <div class="light"></div>
                <p style="color: red;" class="text_center"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>
                <h2>LOG IN</h2>
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="mail"></ion-icon>
                    </span>
                    <input id="login-email" type="text" name="email" required>
                    <label>Email</label>
                    <div class="input-line"></div>
                </div>
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="lock-closed"></ion-icon>
                    </span>
                    <input id="login-password" type="password" name="password" required>
                    <label>Password</label>
                    <div class="input-line"></div>
                </div>
                <button type="submit" class="login-btn" name="login_btn">LOGIN</button>
            </form>
        </div>
    </div>
  </section>
  <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</body>
</html>