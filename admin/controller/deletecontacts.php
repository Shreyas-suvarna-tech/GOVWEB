<?php
include '../../config.php';
$admin=new Admin();
$cnid=$_GET['cn_id'];
$stmt=$admin->cud("DELETE FROM `contact` WHERE `cn_id`='$cnid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../contacts.php';</script>";
?>