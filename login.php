<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass' LIMIT 1";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "Invalid Login!";
    }
}
?>
<form method="POST">
  <h2>Login</h2>
  <input type="text" name="username" placeholder="Username"><br>
  <input type="password" name="password" placeholder="Password"><br>
  <button type="submit" name="login">Login</button>
</form>
