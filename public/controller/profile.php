<?php
include '../../config.php';
$admin=new Admin();
$pid=$_SESSION['p_id'];

if(isset($_POST['udp'])){
    $dp="upload/".basename($_FILES['dp']['name']);
    move_uploaded_file($_FILES['dp']['tmp_name'],$dp);

    $stmt=$admin->cud("UPDATE `public` SET `p_dp`='$dp' WHERE `p_id`='$pid'","updated");
    echo "<script>alert('Profile updated successfully');window.location='../profile.php';</script>";
}
if(isset($_POST['up'])){
    $op=$_POST['op'];
    $np=$_POST['np'];
    $cp=$_POST['cp'];

    $st=$admin->ret("SELECT * FROM `public` WHERE `p_id`='$pid'");
    $r=$st->fetch(PDO::FETCH_ASSOC);
    $op2=$r['p_pswd'];

    if($op==$op2){
        if($np==$cp){
            if($np==$op2){
                echo "<script>alert('New password is same as old password!');window.location='../profile.php';</script>";
            } else{
                $stmt=$admin->cud("UPDATE `public` SET `p_pswd`='$np' WHERE `p_id`='$pid'","updated");
                echo "<script>alert('Password updated successfully');window.location='../profile.php';</script>";
            }

        }else{
            echo "<script>alert('Password is not matching!!!');window.location='../profile.php';</script>";
        }
    }
    else{
        echo "<script>alert('Old password is invalid!!!');window.location='../profile.php';</script>";

    }
}

if(isset($_POST['sub'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $adhaar=$_POST['adhaarno'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $pincode=$_POST['pincode'];
    
    $stmt=$admin->cud("UPDATE `public` SET `p_name`='$name',`p_phone`='$phone',`p_email`='$email',`p_adhaarno`='$adhaar',`p_address`='$address',`p_city`='$city',`p_state`='$state',`p_pincode`='$pincode' WHERE `p_id`='$pid'","Updated");
    echo "<script>alert('Changes updated successfully');window.location='../profile.php';</script>";
    
}