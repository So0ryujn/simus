<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT todo.*, category.category 
        FROM todo JOIN category ON todo.id_category = category.id_category";
$query = mysqli_query($koneksi, $sql);

$sql_c = "SELECT * FROM category";
$query_c = mysqli_query($koneksi, $sql_c);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah.css">
    <title>Tambah</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Home</title>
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
        <div class="form-container">
            <div>
                <h2 class="form-title">Tambah List</h2>
            </div>
            
            <form action="proses_tambah.php" method="post">
                <input type="hidden" name="id_todo">
                
                <div class="title-category">
                    <input type="text" name="title" placeholder="Title"><br><br>

                    <select name="id_category">
                        <option value="">--Select Category--</option>
                        
                        <?php while($todo = mysqli_fetch_assoc($query_c)){?>
                            <option value="<?= $todo['id_category']; ?>"><?= $todo['category']; ?></option>
                        <?php } ?>
                    </select><br><br>
                </div>
                    <textarea name="description" id="" cols="30" rows="10" placeholder="Decription"></textarea><br><br>
                <div>
                    <button class="btn-cancel"><a href="index.php">X</a></button>
                    <button type="submit" class="btn-tambah">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>