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


$stmt = $conn->query("SELECT * FROM orders WHERE status = 'unassigned'");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
</head>
<body>
    <h2>Unassigned Orders</h2>
    <table border="1">
        <tr>
            <th>Food Name</th>
            <th>Quantity</th>
            <th>Donor Name</th>
            <th>Donor Contact</th>
            <th>Assign Delivery Boy</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['food_name']) ?></td>
                <td><?= htmlspecialchars($order['quantity']) ?></td>
                <td><?= htmlspecialchars($order['donor_name']) ?></td>
                <td><?= htmlspecialchars($order['donor_contact']) ?></td>
                <td>
                    <form action="admin_assign_orders.php" method="POST">
                        <select name="delivery_boy_id">
                            <?php
                            $stmt2 = $conn->query("SELECT * FROM delivery_persons WHERE status = 'active'");
                            $delivery_persons = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($delivery_persons as $delivery_persons):
                            ?>
                                <option value="<?= $delivery_persons['id'] ?>"><?= htmlspecialchars($delivery_persons['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <input type="submit" value="Assign">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
