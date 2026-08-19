<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $stmt=$admin->ret("SELECT * from `official` where `o_email`='$email' and `o_pswd`='$password'");
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    $num=$stmt->rowCount();
    if($num>0){
        $oid=$row['o_id'];
        $_SESSION['o_id']=$oid;
        echo "<script>alert('Login successfull');window.location='../homepage.php';</script>";
    }
    else{
        echo "<script>alert('Login Unsuccessfull');window.location='../index.php';</script>";

    }
}

?>