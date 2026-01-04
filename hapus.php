<?php
include "koneksi.php";

$id_todo = $_GET['id_todo'];

// if(!isset ($_GET['id_todo']) || empty($_GET['id_todo'])){
//     header("location:index.php?hapus=gagal");
//     exit;
// }

$sql = "DELETE FROM todo WHERE id_todo = '$id_todo'";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?hapus=sukses");
    exit;
}else{
   header("location:index.php?hapus=gagal");
    exit; 
}
?>