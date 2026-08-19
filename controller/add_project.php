<?php
include '../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
$title=$_POST['title'];
$cntrct=$_POST['cntrct'];
$ecdate=$_POST['ecdate'];
$amount=$_POST['amount'];
$unit=$_POST['unit'];
$state=$_POST['state'];
$desc=$_POST['desc'];
$img="upload/".basename($_FILES['img']['name']);
move_uploaded_file($_FILES['img']['tmp_name'],$img);
$status="posted";
 


$stmt=$admin->cud("INSERT INTO `project`(`pr_date`, `pr_title`, `pr_desc`, `pr_state`, `pr_cntrct`, `pr_ecdate`, `pr_amount`, `pr_unit`, `pr_image`, `pr_status`) VALUES ( NOW(),'$title','$desc','$state','$cntrct','$ecdate','$amount','$unit','$img','$status')","Inserted");
echo "<script>alert('Insertion successfull');window.location='../admin/posts.php';</script>";
}

if(isset($_POST['update'])){
$prid=$_POST['pr_id'];
$title=$_POST['title'];
$cntrct=$_POST['cntrct'];
$ecdate=$_POST['ecdate'];
$amount=$_POST['amount'];
$unit=$_POST['unit'];
$state=$_POST['state'];
$desc=$_POST['desc'];
$img="upload/".basename($_FILES['img']['name']);
move_uploaded_file($_FILES['img']['tmp_name'],$img);
 


$stmt=$admin->cud("UPDATE `project` SET `pr_title`='$title',`pr_desc`='$desc',`pr_state`='$state',`pr_cntrct`='$cntrct',`pr_ecdate`='$ecdate',`pr_amount`='$amount',`pr_unit`='$unit',`pr_updateddate`=NOW(),`pr_image`='$img', WHERE `pr_id`='$prid')","Updated");
echo "<script>alert('Updation successfull');window.location='../admin/posts.php';</script>";
}