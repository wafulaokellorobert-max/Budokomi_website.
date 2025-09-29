 <?php session_start(); include 'db.php';
$firstname = $_POST['firstname'];
$secondname = $_POST['secondname'];
$kcpeyear = $_POST['kcpeyear'];
$admno = $_POST['password']; // user enters admission number as password
$gender = $_POST['gender'];
$sql = "SELECT * FROM students WHERE firstname=? AND secondname=? AND kcpeyear=? AND admno=? AND gender=?"; $stmt = $conn->prepare($sql);
$stmt->bind_param("ssiss", $firstname, $secondname, $kcpeyear, $admno, $gender); $stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
    if (password_verify($admno, $student['password'])) {
        $_SESSION['student'] = $firstname;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "❌ Wrong password. <a href='index.html'>Try again</a>";
    }
} else {
    echo "❌ No account found. <a href='register.php'>Register here</a>"; }
?>
