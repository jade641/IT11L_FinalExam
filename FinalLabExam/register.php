<?php 

include "dbconnect.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $u = $_POST['username'];

  $p = $_POST['password'];

  mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$u', '$p')");

  echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";

}

?>

<!DOCTYPE html>

<html>

<head>

  <title>Register</title>

  <link rel="stylesheet" href="style.css">

</head>

<body>



<div class="container">

  <h2>User Registration</h2>



  <form method="POST">

    <input type="text" name="username" placeholder="Enter Username" required>

    <input type="text" name="password" placeholder="Enter Password (Plain Text)" required>

    <button type="submit">Register</button>

  </form>



  <a href="index.html" class="btn">Back</a>

</div>



</body>

</html>