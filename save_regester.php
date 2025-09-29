 <?php include 'db.php';
$firstname = $_POST['firstname'];
$secondname = $_POST['secondname'];
$kcpeyear = $_POST['kcpeyear'];
$admno = $_POST['admno']; $gender = $_POST['gender'];
// Admission number will also act as password
$password = password_hash($admno, PASSWORD_DEFAULT);
$sql = "INSERT INTO students (firstname, secondname, kcpeyear, admno, gender, password)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisss", $firstname, $secondname, $kcpeyear, $admno, $gender, $password);
if ($stmt->execute()) {
    echo "✅ Registration successful! <a href='index.html'>Login here</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>
