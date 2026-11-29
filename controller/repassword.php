<?php
include('../config.php');
$admin=new Admin();

$semail=$_SESSION['supemail'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

if($password==$cpassword)
{
	$password=md5($password);
	  $sql=$admin->cud("UPDATE `farmer` SET `fpassword`='$password' where `femail`='$semail'","saved");
	  echo "<script>alert('password is sucessfully changed');
    window.location='../login.php';
 </script>"; 

}else{

	echo "<script>alert('password didn't match');
    window.location='../createpassword.php';
 </script>"; 



}

?>