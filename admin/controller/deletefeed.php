<?php
include '../../config.php';
$admin=new Admin();
$fid=$_GET['f_id'];
$stmt=$admin->cud("DELETE FROM `feedback` WHERE `f_id`='$fid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../feedback.php';</script>";
?>