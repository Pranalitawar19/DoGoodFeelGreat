<?php
include("login.php"); 

// === Location-based fields (added) ===
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
if (empty($location) && isset($_POST['city'])) { $location = trim($_POST['city']); }
if (empty($location) && isset($_POST['address'])) { $location = trim($_POST['address']); }

if ($_SESSION['name'] == '') {
    header("location: signin.php");
    exit();
}

$emailid = $_SESSION['email'];

// Database connection
$connection = mysqli_connect("localhost:3306", "root", "", "demo");
if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    // Sanitize inputs
    $clothsfor = mysqli_real_escape_string($connection, $_POST['clothsfor'] ?? '');
    $cloth_type = mysqli_real_escape_string($connection, $_POST['cloth_type'] ?? '');
    $category = mysqli_real_escape_string($connection, $_POST['image-choice'] ?? '');
    $quantity = mysqli_real_escape_string($connection, $_POST['quantity'] ?? '');
    $phoneno = mysqli_real_escape_string($connection, $_POST['phoneno'] ?? '');
    $location = mysqli_real_escape_string($connection, $_POST['district'] ?? '');
    $address = mysqli_real_escape_string($connection, $_POST['address'] ?? '');
    $name = mysqli_real_escape_string($connection, $_POST['name'] ?? '');

    // Insert query
    $query = "INSERT INTO clothes_donations(name,email, clothsfor, cloth_type, category,quantity ,address, location, phoneno ) 
              VALUES ('$name','$emailid', '$clothsfor', '$cloth_type', '$category','$quantity', '$address','$location' ,  '$phoneno')";

    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        echo '<script>alert("Data Saved Successfully");</script>';
        header("Location: delivery.html");
        exit();
    } else {
        echo '<script>alert("Data Not Saved: ' . mysqli_error($connection) . '");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloths Donate</title>
    <link rel="stylesheet" href="loginstyle.css">
</head>
<body style="background-color: #f2d79b"">
<div class="container">
    <div class="regformf" style="background-color: #f2e2bf">
        <form action="" method="post">
            <p class="logo">Cloths <b style="color: #FDBE33;">Donate</b></p>
            
            <div class="input">
                <label for="clothsfor">Cloths For :</label>
                <input type="text" id="clothsfor" name="clothsfor" required/>
            </div>
            
            <div class="radio">
                <label for="cloth_type">Clothstype :</label><br><br>
                <input type="radio" name="cloth_type" id="New" value="New" required>
                <label for="New" style="padding-right: 40px;">New</label>
                <input type="radio" name="cloth_type" id="Old" value="Old">
                <label for="Old">Old</label>
            </div>
            <br>
            
            <div class="input">
                <label for="cloths">Select the Category:</label>
                <br><br>
                <div class="image-radio-group">
                    <input type="radio" id="male" name="image-choice" value="male">
                    <label for="male">
                        <img src="img/male.png" alt="male">
                    </label>
                    <input type="radio" id="female" name="image-choice" value="female" checked>
                    <label for="female">
                        <img src="img/female.png" alt="female">
                    </label>
                </div>
                <br>
            </div>
            
            <div class="input">
                <label for="quantity">Quantity:</label>
                <input type="text" id="quantity" name="quantity" required/>
            </div>
            
            <b><p style="text-align: center;">Contact Details</p></b>
            
            <div class="input">
                <div>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required/>
                </div>
                <div>
                    <label for="phoneno">Phone No:</label>
                    <input type="text" id="phoneno" name="phoneno" maxlength="10" pattern="[0-9]{10}" required/>
                </div>
            </div>
            
            <div class="input">
                <label for="district">District:</label>
                <select id="district" name="district" style="padding:10px;">
                    <option value="Ahmednagar">Ahmednagar</option>
                    <option value="Akola">Akola</option>
                    <option value="Amravati">Amravati</option>
                    <option value="Aurangabad">Aurangabad</option>
                    <option value="Beed">Beed</option>
                    <option value="Bhandara">Bhandara</option>
                    <option value="Buldhana">Buldhana</option>
                    <option value="Chandrapur">Chandrapur</option>
                    <option value="Dhule">Dhule</option>
                    <option value="Gadchiroli">Gadchiroli</option>
                    <option value="Gondia">Gondia</option>
                    <option value="Hingoli">Hingoli</option>
                    <option value="Jalgaon">Jalgaon</option>
                    <option value="Jalna">Jalna</option>
                    <option value="Kolhapur">Kolhapur</option>
                    <option value="Latur">Latur</option>
                    <option value="Mumbai City">Mumbai City</option>
                    <option value="Mumbai Suburban" selected>Mumbai Suburban</option>
                    <option value="Nagpur">Nagpur</option>
                    <option value="Nanded">Nanded</option>
                    <option value="Nandurbar">Nandurbar</option>
                    <option value="Nashik">Nashik</option>
                    <option value="Osmanabad">Osmanabad</option>
                    <option value="Palghar">Palghar</option>
                    <option value="Parbhani">Parbhani</option>
                    <option value="Pune">Pune</option>
                    <option value="Raigad">Raigad</option>
                    <option value="Ratnagiri">Ratnagiri</option>
                    <option value="Sangli">Sangli</option>
                    <option value="Satara">Satara</option>
                    <option value="Sindhudurg">Sindhudurg</option>
                    <option value="Solapur">Solapur</option>
                    <option value="Thane">Thane</option>
                    <option value="Wardha">Wardha</option>
                    <option value="Washim">Washim</option>
                    <option value="Yavatmal">Yavatmal</option>
                </select>
                
                <label for="address" style="padding-left: 10px;">Address:</label>
                <input type="text" id="address" name="address" required/>
            </div>
            
            <div class="btn">
                <button type="submit" name="submit">Submit</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
<?php

// === Auto-assign delivery by location (added) ===
if (isset($mysqli)) {
    // Find least-loaded delivery boy in same location
    $stmtAssign = $mysqli->prepare("SELECT id FROM delivery_boys WHERE location = ? ORDER BY (SELECT COUNT(*) FROM clothes_donations WHERE assigned_delivery_id = delivery_boys.id AND status IN ('assigned','picked')) ASC, id ASC LIMIT 1");
    if ($stmtAssign) {
        $stmtAssign->bind_param("s", $location);
        if ($stmtAssign->execute()) {
            $resA = $stmtAssign->get_result();
            if ($rowA = $resA->fetch_assoc()) {
                $del_id = intval($rowA['id']);
                // Update the latest inserted record for this request if we have the inserted id
                if (isset($insert_id) && $insert_id) {
                    $upd = $mysqli->prepare("UPDATE clothes_donations SET assigned_delivery_id = ?, status = 'assigned' WHERE id = ?");
                    if ($upd) { $upd->bind_param("ii", $del_id, $insert_id); $upd->execute(); $upd->close(); }
                }
            }
        }
        $stmtAssign->close();
    }
}

?>

