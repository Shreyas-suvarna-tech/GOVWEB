<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$design=$_POST['design'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pin'];
$depart=$_POST['depart'];
$status="registered";
$pswd=$_POST['pswd'];  
$stmt=$admin->cud("INSERT INTO `official`(`o_name`, `o_phone`, `o_email`,`o_pswd`, `o_depart`, `o_design`, `o_address`, `o_city`, `o_state`, `o_pincode`, `o_createddate`,`o_status`) VALUES ('$name','$phone','$email','$pswd','$depart','$design','$address','$city','$state','$pincode',NOW(),'$status')","registered");
 echo "<script>alert('registeration successful');window.location='../officials.php';</script>";
}
if(isset($_POST['update'])){
    $oid=$_POST['oid'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $design=$_POST['design'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $pincode=$_POST['pin'];
    $depart=$_POST['depart'];
    $status=$_POST['status'];
    $pswd=$_POST['pswd'];  
    $stmt2=$admin->cud("UPDATE `official` SET `o_name`='$name',`o_phone`='$phone',`o_email`='$email',`o_pswd`='$pswd',`o_depart`='$depart',`o_design`='$design',`o_address`='$address',`o_city`='$city',`o_state`='$state',`o_pincode`='$pincode',`o_updateddate`=NOW(),`o_status`='$status' WHERE `o_id`='$oid'","updated");
     echo "<script>alert('updation successfull');window.location='../officials.php';</script>";
    }
?>