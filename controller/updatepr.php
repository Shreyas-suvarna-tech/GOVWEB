<?php
include '../config.php';
$admin=new Admin();
$oid=$_SESSION['o_id'];

if(isset($_POST['update'])){
    $prid=$_POST['prid'];
    $status=$_POST['status'];
    $dp="upload/".basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'],$dp);

    $stmt=$admin->cud("UPDATE `project` SET `pr_image`='$dp',`pr_updateddate`=Now(),`pr_status`='$status' WHERE `pr_id`='$prid'","updated");
    echo "<script>alert('Project status updated successfully');window.location='../official/view_project.php?pr_id=$prid';</script>";
}
?>