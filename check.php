<?php
include('connectdb.php');
$id=mysqli_real_escape_string($conn,$_GET['id']);
mysqli_query($conn,"update user set verification_status='1' where verification_id='$id'");
echo "Your account verified";
?>
<a href="login.php"> Click here for Login<a/>