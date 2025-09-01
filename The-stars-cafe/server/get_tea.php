<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_category = 'teas' LIMIT 4");
    $statement -> execute();
    $teas_products = $statement -> get_result();
?>