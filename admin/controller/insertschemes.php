<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
$title=$_POST['title'];
$expdate=$_POST['expdate'];
$desc=$_POST['desc'];
$img="upload/".basename($_FILES['img']['name']);
move_uploaded_file($_FILES['img']['tmp_name'],$img);
$status="posted";
 


$stmt=$admin->cud("INSERT INTO `scheme`(`sm_date`, `sm_title`, `sm_desc`, `sm_img`, `sm_expdate`, `sm_status`) VALUES (NOW(),'$title','$desc','$img','$expdate','$status')","Inserted");
echo "<script>alert('Insertion successfull');window.location='../schemes.php';</script>";
}