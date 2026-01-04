<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

$id_todo = $_GET['id_todo'];

$sql = "SELECT todo.*, category.category FROM todo JOIN category ON todo.id_category = category.id_category WHERE id_todo = '$id_todo'";
$query = mysqli_query($koneksi, $sql);

$sql_k = "SELECT * FROM category";
$query_k = mysqli_query($koneksi, $sql_k);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="edit.css">
    <title>Edit</title>
</head>
<body>
    <header class="nav">
        <h2 class="logo">TodoList</h2>
        <div class="profile-login-btn">
            <ul class="btn-log-prof">
                <li><a href="profile.php"><b>Profil</b></a></li>
                <li><a href="logout.php"><b>Logout</b></a></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <div class="form-tambah">
            <form action="proses_edit.php" method="post">
                <?php while($todo = mysqli_fetch_assoc($query)) { ?>
                    <input type="hidden" name="id_todo" value="<?= $todo['id_todo']?>"><br>

                    <label for="">Title: </label><br>
                    <input type="text" name="title" value="<?= $todo['title']?>" required><br>

                    <label for="">Description: </label><br>
                    <textarea name="description" id="" cols="30" rows="10" required><?= $todo['description']?></textarea><br>

                    <label for="">status</label><br>
                    <select name="status">
                        <option value="pending" <?= $todo['status'] == 'pending' ? 'selected' : ''?>>Pending</option>
                        <option value="done" <?= $todo['status'] == 'done' ? 'selected' : ''?>>Done</option>
                    </select><br>
                <?php } ?>

                    <label for="">Category: </label><br>
                    <select name="id_category" id="">
                        <?php while($k = mysqli_fetch_assoc($query_k)){?>
                            <option value="<?= $k['id_category']?>" <?= (isset($_GET['id_category']) && $_GET['id_category'] == $k['id_category'] ? 'selected' : '' )?>>
                            <?= $k['category'] ?></option>
                        <?php } ?>
                    </select><br>


                    <button><a href="index.php">X</a></button>
                    <button type="submit">Edit</button>
            </form>
        </div>
    </div>
</body>
</html>