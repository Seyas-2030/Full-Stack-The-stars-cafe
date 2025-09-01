<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_id = 13");
    $statement -> execute();
    $ice_coffee = $statement -> get_result();
?>