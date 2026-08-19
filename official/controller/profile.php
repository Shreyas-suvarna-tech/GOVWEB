<?php
include '../../config.php';
$admin=new Admin();
$oid=$_SESSION['o_id'];

if(isset($_POST['udp'])){
    $dp="upload/".basename($_FILES['dp']['name']);
    move_uploaded_file($_FILES['dp']['tmp_name'],$dp);

    $stmt=$admin->cud("UPDATE `official` SET `o_dp`='$dp' WHERE `o_id`='$oid'","updated");
    echo "<script>alert('Profile updated successfully');window.location='../profile.php';</script>";
}
if(isset($_POST['up'])){
    $op=$_POST['op'];
    $np=$_POST['np'];
    $cp=$_POST['cp'];

    $st=$admin->ret("SELECT * FROM `official` WHERE `o_id`='$oid'");
    $r=$st->fetch(PDO::FETCH_ASSOC);
    $op2=$r['o_pswd'];

    if($op==$op2){
        if($np==$cp){
            if($np==$op2){
                echo "<script>alert('New password is same as old password!');window.location='../profile.php';</script>";
            } else{
                $stmt=$admin->cud("UPDATE `official` SET `o_pswd`='$np' WHERE `o_id`='$oid'","updated");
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
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $pincode=$_POST['pincode'];
    
    $stmt=$admin->cud("UPDATE `official` SET `o_name`='$name',`o_phone`='$phone',`o_email`='$email',`o_address`='$address',`o_city`='$city',`o_state`='$state',`o_pincode`='$pincode' WHERE `o_id`='$oid'","Updated");
    echo "<script>alert('Changes updated successfully');window.location='../profile.php';</script>";
    
}