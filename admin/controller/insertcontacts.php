<?php
include '../../config.php';
$admin=new Admin();

if(isset($_POST['set'])){
    $title=$_POST['title'];
    $contact=$_POST['contact'];
    $desc=$_POST['desc'];
    $loc=$_POST['loc'];
    $img="upload/".basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'],$img);
    $status="posted";
 

    $stmt=$admin->cud("INSERT INTO `contact`( `cn_title`, `cn_contact`, `cn_loc`, `cn_image`, `cn_desc`, `cn_status`,`cn_posteddate`) VALUES ('$title','$contact','$loc','$img','$desc','$status',NOW())","Inserted");
    echo "<script>alert('Insertion successfull');window.location='../contacts.php';</script>";
    }
