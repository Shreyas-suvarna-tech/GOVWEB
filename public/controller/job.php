<?php
include '../../config.php';
$admin=new Admin();
$pid = $_SESSION['p_id'];
if(isset($_POST['apply'])){
    $jid=$_POST['jid'];
    
    $stmt2 = $admin->ret("SELECT * FROM `public_applied_jobs` where `j_id`='$jid' and `p_id`='$pid'");
    $row2 = $stmt2->fetch(PDO::FETCH_ASSOC);
    $n=$stmt2->rowCount();
    if($n>0){
    echo "<script>alert('You have already applied for this job!');window.location='../view_jobs.php?j_id=$jid';</script>";
    } else {
    $stmt=$admin->cud("INSERT INTO `public_applied_jobs`(`paj_date`, `p_id`, `j_id`, `paj_status`) VALUES (Now(),'$pid','$jid','applied')","Saved");
    echo "<script>alert('Your request for the job has been sent successfully');window.location='../jobs.php';</script>";
    }
}
?>