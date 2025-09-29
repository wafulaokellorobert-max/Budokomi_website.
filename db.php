 <?php
$host = "localhost"; 
$user = "root"; // change if using hosting
$pass = ""; // password (empty if XAMPP)
$db = "school_db"; // your database name $conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
