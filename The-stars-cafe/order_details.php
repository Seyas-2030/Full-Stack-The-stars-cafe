<?php
session_start();
include("server/connection.php");
if (isset($_POST['order_details_btn']) && isset($_POST['order_id'])) {
  $order_id = $_POST['order_id'];
  $order_status = $_POST['order_status'];
  $statement = $connect->prepare("SELECT * FROM order_items WHERE order_id = ?");
  $statement->bind_param('i', $order_id);
  $statement->execute();
  $order_details = $statement->get_result();
  $order_total_price = calculateTotalOrderPrice($order_details);
} else {
  header('location: account.php');
  exit;
}
if (isset($_GET['logout'])) {
  if (isset($_SESSION['logged_in'])) {
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    header('location: login.php');
    exit;
  }
}
if (isset($_POST['change_password'])) {
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];
  $user_email = $_SESSION['user_email'];
  if ($password != $confirmPassword) {
    header('location: account.php?error=password not match');
  } else if (strlen($password) < 6) {
    header('location: account.php?error=password must be at least 6 characters');
  } else {
    $statement = $connect->prepare("UPDATE users SET user_password = ? WHERE user_email = ?");
    $statement->bind_param('ss', md5($password), $user_email);
    if ($statement->execute()) {
      header('location: account.php?message=password has been updated successfully');
    } else {
      header('location: account.php?error=could not update password');
    }
  }
}
if (isset($_SESSION['logged_in'])) {
  $user_id = $_SESSION['user_id'];
  $statement = $connect->prepare("SELECT * FROM orders WHERE user_id = ?");
  $statement->bind_param('i', $user_id);
  $statement->execute();
  $orders = $statement->get_result();
}
function calculateTotalOrderPrice($order_details)
{
  $total = 0;
  foreach ($order_details as $row) {
    $product_price = $row['product_price'];
    $product_quantity = $row['product_quantity'];
    $total = $total + ($product_price * $product_quantity);
  }
  return $total;
}
?>
<?php include('layouts/header.php'); ?>
<section id="orders" class="orders container my-5 py-3">
  <div class="container mt-5">
    <h2 class="font-weight-bolds text-center">Your details</h2>
    <hr class="mx-auto">
  </div>
  <table class="mt-5 pt-5 mx-auto">
    <tr>
      <th>Product</th>
      <th>Price</th>
      <th>Quantity</th>
    </tr>
    <?php foreach ($order_details as $row) { ?>
      <tr>
        <td>
          <div>
            <img src="assets/imgs/<?php echo $row['product_image']; ?>">
            <div>
              <p class="mt-3"><?php echo $row['product_name']; ?></p>
            </div>
          </div>

        </td>
        <td>
          <span>JOD<?php echo $row['product_price']; ?></span>
        </td>
        <td>
          <span><?php echo $row['product_quantity']; ?></span>
        </td>
      </tr>
    <?php } ?>
  </table>
  <?php if ($order_status == "not paid") { ?>
    <form style="float: right;" method="post" action="payment.php">
      <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
      <input type="hidden" name="order_total_price" value="<?php echo $order_total_price; ?>">
      <input type="hidden" name="order_status" value="<?php echo $order_status; ?>">
      <input type="submit" name="order_pay_btn" class="btn btn-primary" value="Pay now">
    </form>
  <?php } ?>
</section>
<?php include('layouts/footer.php'); ?>