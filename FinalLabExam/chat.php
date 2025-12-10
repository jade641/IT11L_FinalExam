<?php 
session_start(); 
if (!isset($_SESSION['username'])) { header("Location: login.php"); }
include "dbconnect.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat Room</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
 
    <h3>Messages</h3>
 
    <div class="chat-box">
        <?php
        $r = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($r)) {
            echo "<p class='message'><b>".$row['username']."</b>: ".$row['message']."<br><small>".$row['timestamp']."</small></p>";
        }
        ?>
    </div>
 
    <form action="send_message.php" method="POST">
        <textarea name="msg" placeholder="Type your message here..."></textarea>
        <button type="submit">Send Message</button>
    </form>
 
    <a href="logout.php" class="btn">Logout</a> 
</div>
 
</body>
</html>