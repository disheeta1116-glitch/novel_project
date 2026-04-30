<?php
include 'config.php';
session_start();

if(isset($_POST['login'])){
 $u = $_POST['username'];
 $p = $_POST['password'];

 $q = "SELECT * FROM users WHERE username='$u' AND password='$p'";
 $res = mysqli_query($conn,$q);
 if(mysqli_num_rows($res)>0){
  $_SESSION['user']=$u;
  header("Location: dashboard.php");
 } else {
  echo "Invalid Login";
 }
}
?>
<form method="POST">
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
