<?php
$res=mysqli_query($conn,"SELECT * FROM feedback");
while($row=mysqli_fetch_assoc($res)){
 echo $row['name']." - ".$row['fav_book']."<br>";
}
?>