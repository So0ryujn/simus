<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

/**
 * LOGIC: Hapus dari favorit langsung dari halaman ini
 * Jika bintang diklik lagi di halaman favorit, maka dia akan terhapus.
 */
if (isset($_GET['remove_fav'])) {
    $id_todo = mysqli_real_escape_string($koneksi, $_GET['remove_fav']);
    mysqli_query($koneksi, "DELETE FROM favorite WHERE id_todo='$id_todo' AND id_user='$id_user'");
    header("Location: favorite.php");
    exit;
}

/**
 * QUERY UTAMA: Hanya mengambil Todo yang sudah ditandai favorit
 * Kita menggunakan JOIN ke tabel favorite untuk memfilter data.
 */
$sql = "SELECT todo.*, category.category 
        FROM favorite 
        JOIN todo ON favorite.id_todo = todo.id_todo 
        JOIN category ON todo.id_category = category.id_category 
        WHERE favorite.id_user = '$id_user'
        ORDER BY favorite.id_favorite DESC";

$query = mysqli_query($koneksi, $sql);
$total_fav = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index_2.css"> <title>Favorit Saya - TodoList</title>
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
            <button><a href="index_2.php" style="background-color:red; color:white;">X</a></button>
            <h3>Daftar Favorit Anda (<?= $total_fav ?>)</h3>
            <div class="tambah">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print Favorit</button>
            </div>
        </div>

        <div class="card-container">
            <?php if ($total_fav > 0): ?>
                <div class="todo-grid">
                    <?php while ($todo = mysqli_fetch_assoc($query)): ?>
                        <div class="todo-card <?= $todo['status'] == 'done' ? 'dark' : 'light' ?>">
                            <div class="todo-header">
                                <h5 class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                                    <?= htmlspecialchars($todo['title']); ?>
                                </h5>
                                
                                <a href="favorite.php?remove_fav=<?= $todo['id_todo']; ?>" class="fav-icon active">
                                    ❤
                                </a>
                            </div>

                            <small class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                                <?= htmlspecialchars($todo['description']); ?>
                            </small>

                            <p><strong>Kategori:</strong> <?= $todo['category']; ?></p>
                            <p><strong>Status:</strong> <?= ucfirst($todo['status']); ?></p>

                            
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-top: 50px;">
                    <p>Belum ada todo yang kamu jadikan favorit. <br> <a href="index.php">Cari di Beranda</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>