<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['update'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pin'];
$status="updated";
$pswd=$_POST['pswd'];  
$pid=$_POST['pid'];
$stmt=$admin->cud("UPDATE `public` SET `p_name`='$name',`p_phone`='$phone',`p_email`='$email',`p_pswd`='$pswd',`p_address`='$address',`p_city`='$city',`p_state`='$state',`p_pincode`='$pincode',`p_updateddate`=NOW(),`p_status`='$status' WHERE `p_id`='$pid'","updated");
echo "<script>alert('updation successfull');window.location='../users.php';</script>";
}
?>