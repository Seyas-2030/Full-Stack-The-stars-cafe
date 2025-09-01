<?php
    include('../server/connection.php');
    if (isset($_GET['order_id'])) {
        $order_id = $_GET['order_id'];
        $statement = $connect -> prepare("SELECT * FROM orders WHERE order_id = ?");
        $statement -> bind_param("i", $order_id);
        $statement -> execute();
        $result = $statement -> get_result();
        if ($result -> num_rows > 0) {
            $order = $result -> fetch_assoc();
        }
        else {
            echo "Order not found.";
            exit();
        }
        $statement -> close();
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $order_date = $_POST['order_date'];
        $order_cost = $_POST['order_cost'];
        $order_status = $_POST['order_status'];
        $statement = $connect -> prepare("UPDATE orders SET order_date = ?, order_cost = ?, order_status = ? WHERE order_id = ?");
        $statement -> bind_param("sdsi", $order_date, $order_cost, $order_status, $order_id);
        if ($statement -> execute()) {
            echo "Order updated successfully.";
            header("Location: dashboard.php");
            exit();
        }
        else {
            echo "Error updating order.";
        }
        $statement->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <style>
        body {
            background-color: #474747;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            color: #fff;
        }
        .container {
            max-width: 350px;
            margin: 8rem auto;
            padding: 50px;
            background:linear-gradient(90deg, gray, lightblue);
            box-shadow: 0 5px 10px black;
            border-radius: 5%;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 1rem;
            font-weight: 500;
            color: #fff;
        }
        .form-group input, .form-group select {
            width: 95%;
            padding: 15px;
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
            padding: 12px;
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

        .btn-secondary {
            width: 100%;
            padding: 15px;
            margin: 15px auto;
            background-color: crimson;
            color: #fff;
            border-radius: 5px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }
        .btn-secondary:hover {
            background-color: red;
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
        <h1>Edit Order #<?php echo $order['order_id']; ?></h1>
        <form action="edit.php?order_id=<?php echo $order['order_id']; ?>" method="post">
            <div class="form-group">
                <label for="order_date">Order Date:</label>
                <input type="date" id="order_date" name="order_date" value="<?php echo $order['order_date']; ?>" required>
            </div>
            <div class="form-group">
                <label for="order_cost">Order Cost (JOD):</label>
                <input type="number" step="0.01" id="order_cost" name="order_cost" value="<?php echo $order['order_cost']; ?>" required>
            </div>
            <div class="form-group">
                <label for="order_status">Order Status:</label>
                <select id="order_status" name="order_status" required>
                    <option value="paid" <?php if ($order['order_status'] == 'paid') echo 'selected'; ?>>Paid</option>
                    <option value="pending" <?php if ($order['order_status'] == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="shipped" <?php if ($order['order_status'] == 'shipped') echo 'selected'; ?>>Shipped</option>
                    <option value="delivered" <?php if ($order['order_status'] == 'delivered') echo 'selected'; ?>>Delivered</option>
                    <option value="canceled" <?php if ($order['order_status'] == 'canceled') echo 'selected'; ?>>Canceled</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Order</button>
            </div>
            <br>
            <div class="form-group">
                <a href="dashboard.php" class="btn btn-secondary">Back to dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>