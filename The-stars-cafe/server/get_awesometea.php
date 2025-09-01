<?php
    include('connection.php');
    $statement = $connect -> prepare("SELECT * FROM products WHERE product_id = 23");
    $statement -> execute();
    $awesome_tea = $statement -> get_result();
?>