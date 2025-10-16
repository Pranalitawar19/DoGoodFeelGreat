<?php
// Include connection to database
include("connect.php"); 
if($_SESSION['name']==''){
    header("location:signin.php");
}

// Check if the form to assign a delivery boy has been submitted
if (isset($_POST['assign_delivery'])) {
    $order_id = $_POST['order_id'];
    $delivery_boy_id = $_POST['delivery_boy_id'];

    // Check if the delivery boy ID is valid
    if ($delivery_boy_id) {
        // Update the order to assign it to the selected delivery boy
        $sql = "UPDATE food_donations SET assigned_to = '$delivery_boy_id' WHERE Fid = '$order_id'";

        if (mysqli_query($connection, $sql)) {
            echo "Order assigned successfully!";
        } else {
            echo "Error: " . mysqli_error($connection);
        }
    } else {
        echo "Please select a delivery boy.";
    }
}
?>



?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="admin.css">
     
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <title>Admin Dashboard Panel</title> 
    
<?php
 $connection=mysqli_connect("localhost:3306","root","");
 $db=mysqli_select_db($connection,'demo');

?>
</head>
<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image">
                <!--<img src="images/logo.png" alt="">-->
            </div>

            <span class="logo_name">ADMIN</span>
        </div>

        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="admin.php">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dahsboard</span>
                </a></li>
                <!-- <li><a href="#">
                    <i class="uil uil-files-landscapes"></i>
                    <span class="link-name">Content</span>
                </a></li> -->
                <li><a href="analytics.php">
                    <i class="uil uil-chart"></i>
                    <span class="link-name">Analytics</span>
                </a></li>
                <li><a href="donate.php">
                    <i class="uil uil-heart"></i>
                    <span class="link-name">Donates</span>
                </a></li>
                <li><a href="#">
                    <i class="uil uil-comments"></i>
                    <span class="link-name">Feedbacks</span>
                </a></li>
                <li><a href="adminprofile.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>
                <!-- <li><a href="#">
                    <i class="uil uil-share"></i>
                    <span class="link-name">Share</span>
                </a></li> -->
            </ul>
            
            <ul class="logout-mode">
                <li><a href="../logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>

                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                    <span class="link-name">Dark Mode</span>
                </a>

                <div class="mode-toggle">
                  <span class="switch"></span>
                </div>
            </li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <!-- <p>Food Donate</p> -->
            <p  class ="logo" >Food Donation<b style="color: #FDBE33; ">&nbsp;History</b></p>
             <p class="user"></p>
            <!-- <div class="search-box">
                <i class="uil uil-search"></i>
                <input type="text" placeholder="Search here...">
            </div> -->
            
            <!--<img src="images/profile.jpg" alt="">-->
        </div>
       <br>
       <br>
        <div class="activity">
            <div class="table-container">
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Food</th>
                                <th>Category</th>
                                <th>Phone No</th>
                                <th>Date/Time</th>
                                <th>Address</th>
                                <th>Quantity</th>
                                <th>Assign Delivery</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                // Get all unassigned donations
                                $sql = "SELECT * FROM food_donations WHERE assigned_to IS NULL";
                                $result = mysqli_query($connection, $sql);

                                if (!$result) {
                                    die("Error executing query: " . mysqli_error($connection));
                                }

                                // Fetch the data as an associative array
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                            <td>{$row['name']}</td>
                                            <td>{$row['food']}</td>
                                            <td>{$row['category']}</td>
                                            <td>{$row['phoneno']}</td>
                                            <td>{$row['date']}</td>
                                            <td>{$row['address']}</td>
                                            <td>{$row['quantity']}</td>
                                            <td>
                                                <form method='POST'>
                                                    <select name='delivery_boy_id'>
                                                        <option value=''>Select Delivery Boy</option>";
                                                    
                                                        // Fetch available delivery boys
                                                        $delivery_boys = mysqli_query($connection, "SELECT * FROM admin WHERE role='delivery_boy'");
                                                        while ($boy = mysqli_fetch_assoc($delivery_boys)) {
                                                            echo "<option value='{$boy['Aid']}'>{$boy['name']}</option>";
                                                        }

                                                    echo "</select>
                                                    <input type='hidden' name='order_id' value='{$row['Fid']}'>
                                                    <button type='submit' name='assign_delivery' >Assign</button>
                                                </form>
                                            </td>
                                        </tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <script src="admin.js"></script>
</body>
</html>
