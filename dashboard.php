<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
<a href="students.php">Manage Students</a> | 
<a href="export_json.php">Export JSON</a> | 
<a href="logout.php">Logout</a>
