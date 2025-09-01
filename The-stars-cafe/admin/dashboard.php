<?php
    include('../server/connection.php');
    session_start();
    if (!isset($_SESSION['admin_logged_in'])) {
        header('location: login.php');
        exit();
    }
    $statement = $connect->prepare("SELECT * FROM users");
    $statement->execute();
    $result = $statement->get_result();
    $statement = $connect->prepare("SELECT * FROM orders");
    $statement->execute();
    $recent_orders = $statement->get_result();
    $statement = $connect->prepare("SELECT SUM(order_cost) AS total_sales FROM orders WHERE order_status = 'paid'");
    $statement->execute();
    $statement->bind_result($total_sales);
    $statement->fetch();
    $statement->close();
    $statement = $connect->prepare("SELECT COUNT(*) AS total_registrations FROM users");
    $statement->execute();
    $statement->bind_result($total_registrations);
    $statement->fetch();
    $statement->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <title>Dashboard admin</title>
    <style>
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <aside>
            <div class="toggle">
                <div class="logo">
                    <img src="images/SALAH.jpg">
                    <h2>SALAH<span class="danger">EDDIN</span></h2>
                </div>
                <div class="close" id="close-btn">
                    <span class="material-icons-sharp">
                        close
                    </span>
                </div>
            </div>
            <div class="sidebar">
                <a href="#users" class="active">
                    <span class="material-icons-sharp">
                        person_outline
                    </span>
                    <h3>Users</h3>
                </a>
                <a href="#analytics" class="active">
                    <span class="material-icons-sharp">
                        insights
                    </span>
                    <h3>Analytics</h3>
                </a>
                <a href="#orders" class="active">
                    <span class="material-icons-sharp">
                        inventory
                    </span>
                    <h3>Sale List</h3>
                </a>
                <a href="logout.php">
                    <span class="material-icons-sharp">
                    logout
                    </span>
                    <h3>Logout</h3>
                </a>
            </div>
        </aside>
        <main>
            <h1>Analytics</h1>
            <div class="analyse" id="analytics">
                <div class="sales">
                    <div class="status">
                        <div class="info">
                            <h3>Total Sales</h3>
                            <h1>JOD<?php echo number_format($total_sales, 2); ?></h1>
                        </div>
                    </div>
                </div>
                <div class="visits">
                    <div class="status">
                        <div class="info">
                            <h3>Site Visit</h3>
                            <h1><?php echo number_format($total_registrations); ?></h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="user-list" id="users">
                <div class="user">
                    <h2 style="color: green;">Users</h2>
                </div>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="user">
                    <h2><?php echo $row['user_name']; ?></h2>
                    <p><?php echo $row['user_email'] ?></p>
                    <p><?php echo $row['user_password']?></p>
                </div>
                <?php } ?>
            </div>
            <div class="recent-orders" id="orders">
                <h2 style="color: green;">Sale List</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Date</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_orders->fetch_assoc()) { ?>
                            <tr>
                                <td>
                                    <span><?php echo $row['order_id']; ?></span>
                                </td>
                                <td>
                                    <span><?php echo $row['order_date']; ?></span>
                                </td>
                                <td>
                                    <span><?php echo $row['order_cost']; ?></span>
                                </td>
                                <td>
                                    <span><?php echo $row['order_status']; ?></span>
                                </td>
                                <td>
                                    <a href="edit.php?order_id=<?php echo $row['order_id']; ?>" class="btn btn-edit">
                                        <span class="material-icons-sharp">edit</span>
                                    </a>
                                </td>
                                <td>
                                    <a href="delete.php?order_id=<?php echo $row['order_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this order?');">
                                        <span class="material-icons-sharp">delete</span>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
        <div class="right-section">
            <div class="nav">
                <button id="menu-btn">
                    <span class="material-icons-sharp">
                        menu
                    </span>
                </button>
                <div class="dark-mode">
                    <span class="material-icons-sharp active">
                        light_mode
                    </span>
                    <span class="material-icons-sharp">
                        dark_mode
                    </span>
                </div>
                <div class="profile">
                    <div class="info">
                        <p>Hey, <b>SALAH</b></p>
                        <small class="text-muted">Admin</small>
                    </div>
                    <div class="profile-photo">
                        <img src="images/SALAH.jpg">
                    </div>
                </div>
            </div>
            <div class="user-profile">
                <div class="logo">
                    <a href="profile.php">
                    <img src="images/SALAH.jpg" alt="SALAH">
                    </a>
                    <h2>SALAH</h2>
                    <p>The stars cafe</p>
                </div>
            </div>
            <div class="reminders">
                <div class="notification add-reminder">
                    <div>
                        <span class="material-icons-sharp">
                            add
                        </span>
                        <a href="add_product.php">
                            Add product
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="index.js"></script>
</body>
</html>