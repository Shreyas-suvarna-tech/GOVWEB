<?php
include '../../config.php';
$admin=new Admin();
$oid=$_GET['o_id'];
$stmt=$admin->cud("DELETE FROM `official` WHERE `o_id`='$oid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../officials.php';</script>";
?>