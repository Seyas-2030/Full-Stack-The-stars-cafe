<?php
    include('../server/connection.php');
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $product_name = mysqli_real_escape_string($connect, $_POST["product_name"]);
        $product_category = mysqli_real_escape_string($connect, $_POST['product_category']);
        $product_description = mysqli_real_escape_string($connect, $_POST["product_description"]);
        $product_image = mysqli_real_escape_string($connect, $_POST["product_image"]);
        $product_image2 = mysqli_real_escape_string($connect, $_POST["product_image2"]);
        $product_image3 = mysqli_real_escape_string($connect, $_POST["product_image3"]);
        $product_image4 = mysqli_real_escape_string($connect, $_POST["product_image4"]);
        $product_price = mysqli_real_escape_string($connect, $_POST["product_price"]);
        $product_special_offer = mysqli_real_escape_string($connect, $_POST['product_special_offer']);
        $product_color = mysqli_real_escape_string($connect, $_POST['product_color']);
        $sql = "INSERT INTO `products`(`product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`, `product_color`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $statement = $connect -> prepare($sql);
        $statement -> bind_param("ssssssssss", $product_name, $product_category, $product_description, $product_image, $product_image2, $product_image3, $product_image4, $product_price, $product_special_offer, $product_color);
        if ($statement -> execute()) {
            echo "New product added successfully!";
            header('location: dashboard.php');
            exit();
        }
        else {
            echo "Error: " . $statement -> error;
        }
        $statement -> close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add new product</title>
    <style>
        body {
            background-color: #474747;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            color: #fff;
        }
        .container {
            max-width: 450px;
            margin: 5rem auto;
            padding: 20px;
            background:linear-gradient(90deg, gray, lightblue);
            box-shadow: 0 5px 10px black;
            border-radius: 5%;
        }
        h2 {
            text-align: center;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group ::placeholder {
            display: block;
            margin-bottom: 1rem;
            font-weight: 500;
            color: #fff;
        }
        .form-group input, .form-group select {
            width: 95%;
            padding: 5px;
            color: white;
            border-radius: 10px;
            border: 5px solid blueviolet;
            background-color:blueviolet;
            font-size: 1rem;
            transition: border-color 0.3s ease, transform 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: var(--color-primary);
            outline: none;
            transform: scale(1.05);
        }
        .btn {
            width: 100%;
            padding: 5px;
            margin-top: 10px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color:blue;
            color: #fff;
        }
        @media screen and (max-width: 600px) {
            .container {
                width: 90%;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="POST">
            <h2>Add new product</h2>
            <div class="form-group">
                <input type="text" placeholder="Enter product name" name="product_name" maxlength="100" required>
            </div>
            <div class="form-group">
                <select name="product_category" required>
                    <option value="" disabled selected>select category</option>
                    <option value="cacks">Cack</option>
                    <option value="hot drinks">Hot drinks</option>
                    <option value="ice drinks">Ice drinks</option>
                    <option value="teas">Teas</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" placeholder="Enter product description" name="product_description" maxlength="100" required>
            </div>
            <div class="form-group">
                <input type="file" name="product_image" accept="image/jpg" required>
            </div>
            <div class="form-group">
                <input type="file" name="product_image2" accept="image/jpg" required>
            </div>
            <div class="form-group">
                <input type="file" name="product_image3" accept="image/jpg" required>
            </div>
            <div class="form-group">
                <input type="file" name="product_image4" accept="image/jpg" required>
            </div>
            <div class="form-group">
                <input type="number" min="0" max="9999999999" placeholder="Enter product price" name="product_price" required>
            </div>
            <div class="form-group">
                <input type="number" min="0" max="9999999999" placeholder="Enter product special offer" name="product_special_offer" required>
            </div>
            <div class="form-group">
                <input type="text" placeholder="Enter product color" name="product_color" maxlength="100" required>
            </div>
            <input type="submit" value="Add product" name="add_product" class="btn">
        </form>
    </div>
</body>
</html>