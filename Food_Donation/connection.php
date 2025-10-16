

<?php
//change mysqli_connect(host_name,username, password); 
//$connection = mysqli_connect("localhost", "root", "");
//$db = mysqli_select_db($connection, 'demo');

$connection = mysqli_connect("localhost:3306", "root", "");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
$db = mysqli_select_db($connection, 'demo');
if (!$db) {
    die("Database selection failed: " . mysqli_error($connection));
}

?>
