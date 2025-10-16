<?php
include("connect.php"); 
include '../connection.php';

session_start();

// Check if admin is logged in
if ($_SESSION['name'] == '') {
    header("location:signin.php");
}
$admin_name = $_SESSION['name'];
$admin_id = $_SESSION['Aid']; // Admin's ID


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $delivery_boy_id = $_POST['delivery_boy_id'];

    // Update order status and assign delivery boy
    $stmt = $conn->prepare("UPDATE orders SET status = 'assigned', delivery_boy_id = ? WHERE id = ?");
    $stmt->execute([$delivery_boy_id, $order_id]);

    header('Location: admin_view_orders.php');
}
?>
