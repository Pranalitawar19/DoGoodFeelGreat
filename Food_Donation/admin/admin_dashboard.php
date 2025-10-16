<?php
session_start();
include("connect.php"); 
// Check if admin is logged in
if ($_SESSION['name'] == '') {
    header("location:signin.php");
}
$admin_name = $_SESSION['name']; // Admin's name from the session
?>

include('config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Welcome, Admin</h2>
    <a href="admin_view_orders.php">View Orders</a><br>
    <a href="admin_assign_orders.php">Assign Orders</a><br>
</body>
</html>



