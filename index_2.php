<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// 1. Logic: Toggle Status (Done/Pending)
if (isset($_GET['toggle'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['toggle']);
    mysqli_query($koneksi, "UPDATE todo SET status = IF(status='done','pending','done') WHERE id_todo='$id' AND id_user='$id_user'");
    header("Location: index_2.php");
    exit;
}

// 2. Query untuk Dropdown Kategori
$query_cat = mysqli_query($koneksi, "SELECT * FROM category");

// 3. Logic: Filter
$filter = ["todo.id_user='$id_user'"];
if (!empty($_GET['id_category'])) {
    $id_cat = mysqli_real_escape_string($koneksi, $_GET['id_category']);
    $filter[] = "todo.id_category='$id_cat'";
}
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $filter[] = "todo.status='$status'";
}
$where = "WHERE " . implode(" AND ", $filter);

// 4. Query Utama: Todo List + Favorite Status
$sql = "SELECT todo.*, category.category, IF(favorite.id_favorite IS NULL, 0, 1) AS is_favorite 
        FROM todo 
        JOIN category ON todo.id_category = category.id_category 
        LEFT JOIN favorite ON todo.id_todo = favorite.id_todo AND favorite.id_user = '$id_user'
        $where 
        ORDER BY todo.id_todo DESC";
$query = mysqli_query($koneksi, $sql);

// 5. Query Khusus: Untuk Dropdown Favorit di Navbar
$sql_nav_fav = "SELECT todo.id_todo, todo.title FROM favorite 
                JOIN todo ON favorite.id_todo = todo.id_todo 
                WHERE favorite.id_user = '$id_user'
                ORDER BY favorite.id_favorite DESC";
$query_nav_fav = mysqli_query($koneksi, $sql_nav_fav);
$total_fav = mysqli_num_rows($query_nav_fav);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index_2.css"> 
    <title>Home - TodoList</title>
</head>
<body>
    <header class="nav">
        <h2 class="logo">TodoList</h2>
        <div class="profile-login-btn">
            <ul class="btn-log-prof">
                <li class="dropdown">
                    <a href="favorite.php" class="dropbtn">
                        ❤ Favorit <span class="badge"> <?= $total_fav ?></span>
                    </a>
                </li>
                
                <li><a href="profile.php">Profil</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <div class="tambah-filter">
            <form method="get" id="filterForm">
                <label>Kategori: </label>
                <select name="id_category" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <?php 
                    mysqli_data_seek($query_cat, 0); 
                    while($k = mysqli_fetch_assoc($query_cat)): ?>
                        <option value="<?= $k['id_category'] ?>" <?= ($_GET['id_category'] ?? '') == $k['id_category'] ? 'selected' : '' ?>>
                            <?= $k['category'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Status: </label>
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
                <?php while ($todo = mysqli_fetch_assoc($query)): ?>
                    <div id="todo-<?= $todo['id_todo'] ?>" class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                        <div class="todo-header">
                            <h5 class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                                <?= htmlspecialchars($todo['title']); ?>
                            </h5>
                            
                            <a href="favorite_toggle.php?id_todo=<?= $todo['id_todo']; ?>" 
                               class="fav-icon <?= $todo['is_favorite'] ? 'active' : '' ?>">
                                ❤
                            </a>
                        </div>

                        <small class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                            <?= htmlspecialchars($todo['description']); ?>
                        </small>

                        <p><strong>Kategori:</strong> <?= $todo['category']; ?></p>
                        <p><strong>Status:</strong> <?= ucfirst($todo['status']); ?></p>

                        <div class="action-right">
                            <button style="background-color: red;"><a href="hapus.php?id_todo=<?=$todo['id_todo']?>">Delete</a></button>
                            <button style="background-color: blue;"><a href="edit.php?id_todo=<?=$todo['id_todo']?>">Edit</a></button>
                            <button style="background-color: grey;">
                                <a href="index_2.php?toggle=<?= $todo['id_todo'] ?>">
                                    <?= ($todo['status'] == 'done') ? 'pending' : 'done' ?>
                                </a>
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>