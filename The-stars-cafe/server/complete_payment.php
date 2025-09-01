<?php
    session_start();
    include('connection.php');
    if (isset($_GET['transaction_id']) && isset($_GET['order_id'])) {
        $order_id = $_GET['order_id'];
        $order_status = "paid";
        $transaction_id = $_GET['transaction_id'];
        $user_id = $_SESSION['user_id'];
        $payment_date = date('Y-m-d H:i:s');
        $statement = $connect -> prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
        $statement -> bind_param('si', $order_status, $order_id);
        $statement -> execute();
        $statement1 = $connect -> prepare("INSERT INTO payments (order_id, user_id, transaction_id, payment_date) VALUES (?,?,?,?);");
        $statement1 -> bind_param('iiss', $order_id, $user_id, $transaction_id, $payment_date);
        $statement1 -> execute();
        header("location: ../account.php?payment_message=paid successfully, thanks for your shopping with us");
    }
    else {
        header("location: index.php");
        exit;
    }
?>