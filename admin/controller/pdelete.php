<?php
include '../../config.php';
$admin=new Admin();
$pid=$_GET['p_id'];
$stmt=$admin->cud("DELETE FROM `public` WHERE `p_id`='$pid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../users.php';</script>";
?>