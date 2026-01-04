<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $id_user = $_SESSION['id_user'];

    mysqli_query(
        $koneksi,
        "UPDATE todo 
         SET status = IF(status='done','pending','done') 
         WHERE id_todo='$id' AND id_user='$id_user'"
    );

    header("Location: index.php");
    exit;
}


$sql_cat = "SELECT * FROM category";
$query_cat = mysqli_query($koneksi, $sql_cat);

$filter = [];
$id_user = $_SESSION['id_user'];

// WAJIB: filter user
$filter[] = "todo.id_user='$id_user'";

if (!empty($_GET['id_category'])) {
    $id_cat = $_GET['id_category'];
    $filter[] = "todo.id_category='$id_cat'";
}

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $filter[] = "todo.status='$status'";
}

$where = "WHERE " . implode(" AND ", $filter);

if ($filter) {
    $where = "WHERE " . implode(" AND ", $filter);
}

$sql = "SELECT todo.*, category.category FROM todo 
        JOIN category ON todo.id_category = category.id_category $where";

$query = mysqli_query($koneksi, $sql);
?>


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

   
        <div class="tambah-filter">
            <form method="get" id="filterForm">
                <label>Filter Kategori: </label>
                <select name="id_category" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <?php while($k = mysqli_fetch_assoc($query_cat)){ ?>
                        <option value="<?= $k['id_category'] ?>"
                            <?= ($_GET['id_category'] ?? '') == $k['id_category'] ? 'selected' : '' ?>>
                            <?= $k['category'] ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Filter Status: </label>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="done" <?= ($_GET['status'] ?? '') == 'done' ? 'selected' : '' ?>>Done</option>
                </select>
            </form>

            
            <div class="tambah">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print</button>
                <button class="btn btn-tambah"><a href="tambah.php">[+] Tambah</a></button>
            </div>
        </div>

        <div class="card-container">
            <div class="todo-grid">
                <?php while ($todo = mysqli_fetch_assoc($query)) { ?>
                <div class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                    <h5 class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                        <?= $todo['title']; ?>
                    </h5>

                    <small class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                        <?= $todo['description']; ?>
                    </small>

                    <p class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                        <strong>Kategori :</strong> <?= $todo['category']; ?>
                    </p>

                    <p class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                        <strong>Status :</strong> <?= $todo['status']; ?>
                    </p>
                    <br>

                    <div class="todo-actions">
                        <div class="action-right">
                            <button style="background-color: red;"><a href="hapus.php?id_todo=<?=$todo['id_todo']?>">Delete</a></button>
                            <button style="background-color: blue;"><a href="edit.php?id_todo=<?=$todo['id_todo']?>">Edit</a></button>
                            <button style="background-color: grey;">
                                <a href="index.php?toggle=<?= $todo['id_todo'] ?>">
                                    <?= ($todo['status'] == 'done') ? 'pending' : 'done' ?>
                                </a>
                            </button>
                        </div>
                    </div>

                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>