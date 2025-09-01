<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_category = 'hot drinks' LIMIT 4");
    $statement -> execute();
    $hots_products = $statement -> get_result();
?>