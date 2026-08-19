<?php
include '../../config.php';
$admin=new Admin();
$pajid=$_GET['paj_id'];
$stmt=$admin->cud("UPDATE `public_applied_jobs` set `paj_status`='rejected' WHERE `paj_id`='$pajid'","rejected");
 echo "<script>alert('Application rejected successfully');window.location='../applications.php';</script>";
?>