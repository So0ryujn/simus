<?php
session_start();
include "koneksi.php";

$title = $_POST['title'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$id_user = $_SESSION['id_user'];

$sql = "INSERT INTO todo (title, description, created_at, updated_at, status, id_category, id_user)
        VALUES('$title', '$description', NOW(), NOW(), 'pending', '$id_category', '$id_user')";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?tambah=sukses");
    exit;
}else{
   header("location:index.php?tambah=gagal");
    exit; 
}


?>