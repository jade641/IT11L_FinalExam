<?php
session_start();
include "dbconnect.php";
 
$user = $_SESSION['username'];
$msg  = $_POST['msg'];
 
mysqli_query($conn, "INSERT INTO messages (username, message) VALUES ('$user', '$msg')");
header("Location: chat.php");
?>