<?php
session_start();
include('server/connection.php');
if (isset($_SESSION['logged_in'])) {
  header('location: account.php');
  exit;
}
if (isset($_POST['login_btn'])) {
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $statement = $connect->prepare("SELECT user_id, user_name, user_email, user_password FROM users where user_email = ? AND user_password = ? LIMIT 1");
  $statement->bind_param('ss', $email, $password);
  if ($statement->execute()) {
    $statement->bind_result($user_id, $user_name, $user_email, $user_password);
    $statement->store_result();
    if ($statement->num_rows() == 1) {
      $statement->fetch();
      $_SESSION['user_id'] = $user_id;
      $_SESSION['user_name'] = $user_name;
      $_SESSION['user_email'] = $user_email;
      $_SESSION['logged_in'] = true;
      header('location: account.php?login_success=logged in successfully');
    } else {
      header('location: login.php?error=could not verify your account');
    }
  } else {
    header('location: login.php?error=something went wrong');
  }
}
?>
<?php include('layouts/header.php'); ?>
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
        <p style="color: red;" class="text_center"><?php if (isset($_GET['error'])) {
                                                      echo $_GET['error'];
                                                    } ?></p>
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
        <div class="register-link">
          <p>Don't have an account? <a id="register-url" href="register.php">Register</a></p>
        </div>
      </form>
    </div>
  </div>
</section>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<?php include('layouts/footer.php'); ?>