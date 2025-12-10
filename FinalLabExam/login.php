<?php 
include "dbconnect.php"; 
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $u = $_POST['username'];
  $p = $_POST['password'];


  $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");

  if (mysqli_num_rows($res) > 0) {
    $_SESSION['username'] = $u;
    header("Location: chat.php");
    exit();
  } else {
    echo "<script>alert('Invalid login!');</script>";

  }

}

?>

<!DOCTYPE html>

<html>

<head>

  <title>Login</title>

  <link rel="stylesheet" href="style.css">

</head>

<body>



<div class="container">

  <h2>User Login</h2>



  <form method="POST">

    <input type="text" name="username" placeholder="Enter Username" required>

    <input type="text" name="password" placeholder="Enter Password" required>

    <button type="submit">Login</button>

  </form>



  <a href="index.html" class="btn">Back</a>

</div>



</body>

</html>

