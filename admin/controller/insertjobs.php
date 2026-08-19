<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
$title=$_POST['title'];
$expdate=$_POST['expdate'];
$desc=$_POST['desc'];
$loc=$_POST['state'];
$salary=$_POST['salary'];
$unit=$_POST['unit'];
$img="upload/".basename($_FILES['img']['name']);
move_uploaded_file($_FILES['img']['tmp_name'],$img);
$status="posted";
 


$stmt=$admin->cud("INSERT INTO `job`(`j_date`, `j_title`, `j_desc`, `j_image`, `j_loc`, `j_salary`, `j_unit`, `j_expdate`,`j_status`) VALUES (NOW(),'$title','$desc','$img','$loc','$salary','$unit','$expdate','$status')","Inserted");
echo "<script>alert('Insertion successfull');window.location='../jobs.php';</script>";
}