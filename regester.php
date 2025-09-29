<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - School Portal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Student Registration</h2>
    <form action="save_register.php" method="POST">
      <label>First Name</label>
      <input type="text" name="firstname" required>
      <label>Second Name</label>
      <input type="text" name="secondname" required>
      <label>KCPE Year</label>
      <input type="number" name="kcpeyear" required>
      <label>Admission Number</label>
      <input type="text" name="admno" required>
      <label>Gender</label>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>
      <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="index.html">Login here</a></p>
  </div>
</body>
</html>
