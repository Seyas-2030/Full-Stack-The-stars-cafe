<?php
    session_start();
    include('../server/connection.php');
    if (isset($_SESSION['admin_id'])) {
        $admin_id = $_SESSION['admin_id'];
        $statement = $connect -> prepare("SELECT admin_name, admin_email, admin_password FROM admins WHERE admin_id = ? LIMIT 1");
        $statement -> bind_param("i", $admin_id);
        $statement -> execute();
        $result = $statement -> get_result();
        if ($result -> num_rows > 0) {
            $row = $result -> fetch_assoc();
            $admin_name = $row['admin_name'];
            $admin_email = $row['admin_email'];
            $admin_password = $row['admin_password'];
        }
        else {
            echo "Admin not found.";
            exit;
        }
    }
    else {
        echo "You are not logged in.";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #474747;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 600px;
            text-align: center;
        }
        .name, .email, .password {
            margin-bottom: 30px;
        }
        h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }
        p {
            font-size: 18px;
            color: #666;
            margin: 0;
        }
        .password p {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="name">
            <h1>Name: <?php echo htmlspecialchars($admin_name); ?></h1>
        </div>
        <div class="email">
            <h1>Email: <?php echo htmlspecialchars($admin_email); ?></h1>
        </div>
        <div class="password">
            <h1>Password: (Stored securely)</h1>
        </div>
    </div>
</body>
</html>