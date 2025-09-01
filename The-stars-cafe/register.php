<?php
session_start();
include('server/connection.php');
if (isset($_SESSION['logged_in'])) {
  header('location: account.php');
  exit;
}
if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];
  if ($password != $confirmPassword) {
    header('location: register.php?error=password not match');
  } else if (strlen($password) < 6) {
    header('location: register.php?error=password must be at least 6 characters');
  } else {
    $statement1 = $connect->prepare("SELECT count(*) FROM users where user_email = ?");
    $statement1->bind_param('s', $email);
    $statement1->execute();
    $statement1->bind_result($num_rows);
    $statement1->store_result();
    $statement1->fetch();
    if ($num_rows != 0) {
      header('location: register.php?error=the user with this email already exists');
    } else {
      $statement = $connect->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
      $statement->bind_param('sss', $name, $email, md5($password));
      if ($statement->execute()) {
        $user_id = $statement->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['logged_in'] = true;
        header('location: account.php?register_success=You registered successfully');
      } else {
        header('location: register.php?error=Could not create an account at the moment');
      }
    }
  }
}
?>
<?php include('layouts/header.php'); ?>
<section class="my-5 py-5">
  <br>
  <div class="container text-center mt-3 pt-5">
    <div class="login-light"></div>
    <div class="login-box">
      <form id="register-form" class="mx-auto" method="post" action="register.php">
        <input type="checkbox" class="input-check" id="input-check">
        <label for="input-check" class="toggle">
          <span class="text off">off</span>
          <span class="text on">on</span>
        </label>
        <div class="light"></div>
        <p style="color: red;"><?php if (isset($_GET['error'])) {
                                  echo $_GET['error'];
                                } ?></p>
        <h2>Register</h2>
        <div class="input-box">
          <span class="icon">
            <ion-icon name="name"></ion-icon>
          </span>
          <input id="register-name" type="text" name="name" required>
          <label>Name</label>
          <div class="input-line"></div>
        </div>
        <div class="input-box">
          <span class="icon">
            <ion-icon name="mail"></ion-icon>
          </span>
          <input id="register-email" type="text" name="email" required>
          <label>Email</label>
          <div class="input-line"></div>
        </div>
        <div class="input-box">
          <span class="icon">
            <ion-icon name="lock-closed"></ion-icon>
          </span>
          <input id="register-password" type="password" name="password" required>
          <label>Password</label>
          <div class="input-line"></div>
        </div>
        <div class="input-box">
          <span class="icon">
            <ion-icon name="lock-closed"></ion-icon>
          </span>
          <input id="register-confirm-password" type="password" name="confirmPassword" required>
          <label>Confirm password</label>
          <div class="input-line"></div>
        </div>
        <button type="submit" class="login-btn" id="register-btn" name="register">Register</button>
        <div class="register-link">
          <p>Do you have an account? <a id="login-url" href="login.php">Login</a></p>
        </div>
      </form>
    </div>
  </div>
</section>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<?php include('layouts/footer.php'); ?>