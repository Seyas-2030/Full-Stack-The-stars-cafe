<?php
    include('../server/connection.php');
    if(isset($_GET['order_id'])){
        $order_id = $_GET['order_id'];
        $statement = $connect->prepare("DELETE FROM orders WHERE order_id = ?");
        $statement->bind_param("i", $order_id);
        if($statement->execute()) {
            echo "Order deleted successfully.";
        } else {
            echo "Error deleting order.";
        }
        $statement->close();
        header("Location: dashboard.php");
        exit();
    }
?>