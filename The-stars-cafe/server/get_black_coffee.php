<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_id = 4");
    $statement -> execute();
    $black_coffee = $statement -> get_result();
?>