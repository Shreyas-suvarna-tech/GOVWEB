<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['signup'])){
$name=$_POST['name'];
$email=$_POST['email'];
$adhaar=$_POST['adhaarno'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];
$password=$_POST['password1'];
$dp="upload/".basename($_FILES['dp']['name']);
move_uploaded_file($_FILES['dp']['tmp_name'],$dp);
$status="registered";

$stmt=$admin->cud("INSERT INTO `public`(`p_name`, `p_phone`, `p_email`, `p_pswd`, `p_adhaarno`, `p_dp`, `p_address`, `p_city`, `p_state`, `p_pincode`, `p_createddate`, `p_status`)
 VALUES ('$name','$phone','$email','$password','$adhaar','$dp','$address','$city','$state','$pincode',Now(),'$status')","Saved");
 echo "<script>alert('registeration successfull');window.location='../index.php';</script>";
}
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $stmt=$admin->ret("SELECT * from `public` where `p_email`='$email' and `p_pswd`='$password'");
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    $num=$stmt->rowCount();
    if($num>0){
        $pid=$row['p_id'];
        $_SESSION['p_id']=$pid;
        echo "<script>alert('Login successfull');window.location='../homepage.php';</script>";
    }
    else{
        echo "<script>alert('Login Unsuccessfull');window.location='../index.php';</script>";

    }
}


?>