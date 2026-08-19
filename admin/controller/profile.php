<?php
include '../../config.php';
$admin=new Admin();
$aid=$_SESSION['a_id'];

if(isset($_POST['udp'])){
    $dp="upload/".basename($_FILES['dp']['name']);
    move_uploaded_file($_FILES['dp']['tmp_name'],$dp);
    $stmt=$admin->cud("UPDATE `admin` SET `a_dp`='$dp' WHERE `a_id`='$aid'","updated");
    echo "<script>alert('Profile updated successfully');window.location='../profile.php';</script>";
}
if(isset($_POST['up'])){
    $op=$_POST['op'];
    $np=$_POST['np'];
    $cp=$_POST['cp'];

    $st=$admin->ret("SELECT * FROM `admin` WHERE `a_password`='$op'");
    $r=$st->fetch(PDO::FETCH_ASSOC);
    $op2=$r['a_password'];

    if($op==$op2){
        if($np==$cp){
            if($np==$op2){
                echo "<script>alert('New password is same as old password!');window.location='../profile.php';</script>";
            } else{
                $stmt=$admin->cud("UPDATE `admin` SET `a_password`='$np' WHERE `a_id`='$aid'","updated");
                echo "<script>alert('Profile updated successfully');window.location='../profile.php';</script>";
            }

        }else{
            echo "<script>alert('Password is not matching!!!');window.location='../profile.php';</script>";
        }
    }
    else{
        echo "<script>alert('Old password is incorrect!!!');window.location='../profile.php';</script>";

    }
}