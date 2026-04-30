<?php
include 'config.php';

if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$genre=$_POST['genre'];
$fav=$_POST['fav'];
$msg=$_POST['msg'];
mysqli_query($conn,"INSERT INTO feedback(name,email,phone,genre,fav_book,message)
VALUES('$name','$email','$phone','$genre','$fav','$msg')");

// COOKIE
setcookie("username",$name,time()+3600);
}
?>
<form method="POST">
<input type="text" name="name" placeholder="Name">
<input type="email" name="email" placeholder="Email">
<input type="text" name="phone" placeholder="Phone">
<input type="text" name="genre" placeholder="Favorite Genre">
<input type="text" name="fav" placeholder="Favorite Book">
<textarea name="msg" placeholder="Message"></textarea>
<button name="submit">Submit</button>
</form>