<?php
include '../../config.php';
$admin=new Admin();
$smid=$_GET['sm_id'];
$stmt=$admin->cud("DELETE FROM `scheme` WHERE `sm_id`='$smid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../schemes.php';</script>";
?>