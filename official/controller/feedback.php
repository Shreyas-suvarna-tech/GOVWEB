<?php
include '../../config.php';
$admin=new Admin();
$oid = $_SESSION['o_id'];
if(isset($_POST['send'])){
    $feedback=$_POST['feedback'];
    
    $stmt=$admin->cud("INSERT INTO `feedback`(`f_date`, `o_id`, `f_feed`) VALUES (Now(),'$oid','$feedback')","Saved");
    echo "<script>alert('Feedback submitted successfully');window.location='../contact.php';</script>";
    }
?>