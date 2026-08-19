<?php
include '../../config.php';
$admin=new Admin();
$prid=$_GET['pr_id'];
$stmt=$admin->cud("DELETE FROM `project` WHERE `pr_id`='$prid'","deleted");
 echo "<script>alert('Deletion successfull');window.location='../posts.php';</script>";
?>