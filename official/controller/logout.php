<?php
include '../../config.php';
$admin=new Admin();
if(isset($_SESSION['o_id'])){
    session_destroy();
    unset($_SESSION['o_id']);
    $admin->redirect('../index');
}
?>