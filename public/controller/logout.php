<?php
include '../../config.php';
$admin=new Admin();
if(isset($_SESSION['p_id'])){
    session_destroy();
    unset($_SESSION['p_id']);
    $admin->redirect('../index');
}
?>