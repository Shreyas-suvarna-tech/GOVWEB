<?php
include '../../config.php';
$admin=new Admin();
$jid=$_GET['j_id'];
$stmt=$admin->cud("DELETE FROM `job` WHERE `j_id`='$jid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../jobs.php';</script>";
?>