 <?php session_start(); if (!isset($_SESSION['student'])) {     header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">   <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $_SESSION['student']; ?> 🎉</h2>
    <p>You are now logged into the School Portal.</p>
    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
