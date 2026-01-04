<?php
session_start();
include "koneksi.php";

// 1. Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

// 2. Pastikan id_todo ada di URL
if (isset($_GET['id_todo'])) {
    $id_user = $_SESSION['id_user'];
    // Gunakan intval untuk memastikan id adalah angka (mencegah SQL Injection)
    $id_todo = intval($_GET['id_todo']); 

    // 3. Cek apakah sudah ada di database favorite
    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM favorite 
         WHERE id_user='$id_user' 
         AND id_todo='$id_todo'"
    );

    if (mysqli_num_rows($cek) > 0) {
        // Jika sudah ada -> Hapus (Unfavorite)
        mysqli_query(
            $koneksi,
            "DELETE FROM favorite 
             WHERE id_user='$id_user' 
             AND id_todo='$id_todo'"
        );
    } else {
        // Jika belum ada -> Tambah (Favorite)
        mysqli_query(
            $koneksi,
            "INSERT INTO favorite (id_user, id_todo) 
             VALUES ('$id_user', '$id_todo')"
        );
    }
}

// 4. Balik lagi ke halaman utama
header("Location: index_2.php");
exit();