<?php
session_start();
include "koneksi.php";

$id_todo = $_POST['id_todo'];
$title = $_POST['title'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$status = $_POST['status'];
$id_user = '1';

// $sql = "UPDATE todo SET title = '$title', description = '$description, id_category = '$id_category', status = '$status', updated_at = NOW() WHERE id_todo = '$id_todo' AND id_user = '$id_user'";

$sql = "UPDATE todo SET title = '$title', description = '$description', updated_at = NOW(),  status = '$status', id_category = '$id_category' WHERE todo.id_todo = '$id_todo'";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?edit=sukses");
    exit;
}else{
   header("location:index.php?edit=gagal");
    exit; 
}


?>