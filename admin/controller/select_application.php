<?php
include '../../config.php';
$admin=new Admin();
$pajid=$_GET['paj_id'];
$stmt=$admin->cud("UPDATE `public_applied_jobs` set `paj_status`='selected' WHERE `paj_id`='$pajid'","selected");
 echo "<script>alert('Application selected successfully');window.location='../applications.php';</script>";
?>