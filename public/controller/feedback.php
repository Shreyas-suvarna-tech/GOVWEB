<?php
include '../../config.php';
$admin=new Admin();
$pid = $_SESSION['p_id'];
if(isset($_POST['send'])){
    $feedback=$_POST['feedback'];
    
    $stmt=$admin->cud("INSERT INTO `feedback`(`f_date`, `p_id`, `f_feed`) VALUES (Now(),'$pid','$feedback')","Saved");
    echo "<script>alert('Feedback submitted successfully');window.location='../contact.php';</script>";
    }
?>
