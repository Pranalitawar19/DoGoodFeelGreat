<?php
ob_start(); 

// $connection = mysqli_connect("localhost:3307", "root", "");
// $db = mysqli_select_db($connection, 'demo');
include '../connection.php';

// Include connection to database
include("connect.php"); 

if($_SESSION['name']==''){
    header("location:signin.php");
}

// Get the logged-in delivery boy's ID
$delivery_boy_id = $_SESSION['Did'];

$sql = "SELECT fd.Fid, fd.name, fd.phoneno, fd.date, fd.address AS From_address, 
            ad.name AS delivery_person_name, ad.address AS To_address
        FROM food_donations fd
        LEFT JOIN admin ad ON fd.assigned_to = ad.Aid 
        WHERE fd.delivery_by = '$delivery_boy_id'";

$result = mysqli_query($connection, $sql);

if (!$result) {
    die("Error executing query: " . mysqli_error($connection));
}

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
?>

<!-- Display the orders -->
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone No</th>
            <th>Date/Time</th>
            <th>Pickup Address</th>
            <th>Delivery Address</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $row) { ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['phoneno'] ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['From_address'] ?></td>
                <td><?= $row['To_address'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
