<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("../connection.php"); // adjust path if needed

if (!isset($_SESSION['Did'])) {
    die("Delivery boy not logged in.");
}

$Did = intval($_SESSION['Did']);
$city = isset($_SESSION['city']) ? trim($_SESSION['city']) : '';

// === Fetch Assigned Food Donations ===
$foodAssigned = mysqli_query(
    $connection,
    "SELECT * FROM food_donations WHERE assigned_delivery_id = $Did"
) or die("Error executing food query: " . mysqli_error($connection));

// === Fetch Assigned Clothes Donations ===
$clothesAssigned = mysqli_query(
    $connection,
    "SELECT * FROM clothes_donations WHERE assigned_delivery_id = $Did"
) or die("Error executing clothes query: " . mysqli_error($connection));

// === Fetch Pending Donations in Delivery Boy's City ===
$pendingFood = mysqli_query(
    $connection,
    "SELECT * FROM food_donations WHERE location = '$city' AND status = 'pending'"
) or die("Error executing pending food query: " . mysqli_error($connection));

$pendingClothes = mysqli_query(
    $connection,
    "SELECT * FROM clothes_donations WHERE location = '$city' AND status = 'pending'"
) or die("Error executing pending clothes query: " . mysqli_error($connection));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script language="JavaScript" src="http://www.geoplugin.net/javascript.gp" type="text/javascript"></script>
    <link rel="stylesheet" href="../home.css">

    <link rel="stylesheet" href="delivery.css">
</head>
<body>
    <header>
        <div class="logo">Donation</div>
        <div class="hamburger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
        <nav class="nav-bar">
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="openmap.php" >map</a></li>
                 <li><a href="deliverymyord.php" >myorders</a></li>
                 <li><a href="../logout.php" >logout</a></li>
            </ul>
        </nav>
    </header>
    <br>
   
    <script>
        hamburger=document.querySelector(".hamburger");
        hamburger.onclick =function(){
            navBar=document.querySelector(".nav-bar");
            navBar.classList.toggle("active");
        }
    </script>

    <style>
        .itm{
            background-color: white;
            display: grid;
        }
        .itm img{
            width: 400px;
            height: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        p{
            text-align: center; font-size: 30PX;color: black; margin-top: 50px;
        }
        a{
            /* text-decoration: underline; */
        }
        @media (max-width: 767px) {
            .itm{
                /* float: left; */
                
            }
            .itm img{
                width: 350px;
                height: 350px;
            }
        }
    </style>
          <h2><center>Welcome <?php echo htmlspecialchars($_SESSION['name']); ?> </center></h2>

        <div class="itm" >

            <img src="../img/delivery.gif" alt="" width="400" height="400"> 
          
        </div>
    

    <h3>My Assigned Donations</h3>

    <h4>Food</h4>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Donor</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Address</th>
            <th>Status</th>
            <th>Created</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($foodAssigned)) { ?>
        <tr>
            <td><?php echo $row['Fid']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['food']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h4>Clothes</h4>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Donor</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Address</th>
            <th>Status</th>
            <th>Created</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($clothesAssigned)) { ?>
        <tr>
            <td><?php echo $row['Cid']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['clothes']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Pending Donations in My Location (<?php echo htmlspecialchars($city); ?>)</h3>

    <h4>Food</h4>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Donor</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($pendingFood)) { ?>
        <tr>
            <td><?php echo $row['Fid']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['food']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td>
                <form method="post" action="take_order.php">
                    <input type="hidden" name="donation_id" value="<?php echo $row['Fid']; ?>">
                    <input type="hidden" name="type" value="food">
                    <button type="submit">Take Order</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h4>Clothes</h4>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Donor</th>
            <th>ClothsFor</th>
            <th>Qty</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($pendingClothes)) { ?>
        <tr>
            <td><?php echo $row['Cid']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['clothsfor'];?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td>
                <form method="post" action="take_order.php">
                    <input type="hidden" name="donation_id" value="<?php echo $row['Cid']; ?>">
                    <input type="hidden" name="type" value="cloths_for">
                    <button type="submit">Take Order</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
