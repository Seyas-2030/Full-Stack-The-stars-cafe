<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_category = 'ice drinks' LIMIT 4");
    $statement -> execute();
    $ices_products = $statement -> get_result();
?>