<?php
include "koneksi.php";

if(isset($_GET['status'])){
    $id = $_GET['status'];
    mysqli_query(
        $koneksi,
        "UPDATE todo SET status = IF(status = 'done','pending','done') WHERE id_todo = '$id'"
    );

    header("location:index.php");
    exit;
}

$sql_cat = "SELECT * FROM category";
$query_cat = mysqli_query($koneksi, $sql_cat);


// filtering kategori
$where = "";

if(!empty($_GET['id_category'])){
    $id = $_GET['id_category'];
    $where = "WHERE todo.id_category='$id'";
}

$sql = "SELECT todo.*, category.category FROM todo JOIN category ON todo.id_category = category.id_category $where";
$query = mysqli_query($koneksi, $sql);


// filtering status
$where_s = "";

if(!empty($_GET['id_todo'])){
    $id = $_GET['id_todo'];
    $where_s = "WHERE todo.id_todo='$id'";
}

$sql_s = "SELECT todo.*, category.category FROM todo JOIN category ON todo.id_category = category.id_category $where_s";
$query_s = mysqli_query($koneksi, $sql_s);


if (!empty($_GET['category'])) {
    $sql .= " AND t.id_category = '".$_GET['category']."'";
}

if (!empty($_GET['status'])) {
    $sql .= " AND t.status = '".$_GET['status']."'";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="index.css"> -->
     <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: #f5f5f5;
    }

    /* ===== Header ===== */
    .header {
        text-align: center;
        margin-top: 30px;
    }

    .header h2 {
        font-size: 26px;
        margin-bottom: 15px;
    }

    /* ===== Filter ===== */
    .filter-form {
        display: flex;
        justify-content: center;
        gap: 15px;
        align-items: center;
    }

    select {
        padding: 8px 12px;
    }

    /* ===== Button ===== */
    .btn {
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-print { background: #6c757d; color: white; }
    .btn-add { background: #198754; color: white; }
    .btn-edit { background: #0d6efd; color: white; }
    .btn-delete { background: #dc3545; color: white; }

    .action-btns {
        margin-top: 15px;
    }

    /* ===== Todo Grid ===== */
    .container {
        width: 90%;
        margin: 40px auto;
    }

    .todo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    /* ===== Card ===== */
    .todo-card {
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    .todo-card.light {
        background: #fff;
    }

    .todo-card.dark {
        background: #000;
        color: #868686;
    }

    .todo-card h5 {
        margin-bottom: 10px;
    }

    .line-through {
        text-decoration: line-through;
    }

    .todo-card p {
        margin-top: 10px;
    }

    .todo-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }

    .love {
        font-size: 22px;
        text-decoration: none;
    }

    .love.active {
        color: red;
    }


</style>
    <title>Document</title>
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
            <form method="get">
                <label for="">Filter Kategori: </label>
                <select name="id_category" onchange="this.form.submit()">
                    <option value="">--select category--</option>
                    <option value="">Semua</option>
                    <?php while($k = mysqli_fetch_assoc($query_cat)){ ?>
                        <option value="<?= $k['id_category']?>" 
                        <?= (isset($_GET['id_category']) && $_GET['id_category'] == $k['id_category'] ? 'selected' : '' )?>>
                         <?= $k['category'] ?></option>
                    <?php } ?>
                </select>
            </form><br>

             <form method="get">
                <label>Filter Status:</label>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="Pending" <?= ($_GET['status'] ?? '') == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Done" <?= ($_GET['status'] ?? '') == 'Done' ? 'selected' : '' ?>>Done</option>
                </select>
            </form><br>

            <div class="tambah">
                <button class="btn btn-print" onclick="window.print()">🖨️ Print</button>
                <button class="btn-tambah"><a href="tambah.php">[+] Tambah</a></button>
            </div>
        </div>

        <div class="todo-grid">
            <?php while ($todo = mysqli_fetch_assoc($query)) { ?>
            <div class="todo-card <?= $todo['status'] == 'Done' ? 'dark' : 'light' ?>">
                <h5 class="<?= $todo['status'] == 'Done' ? 'line-through' : '' ?>">
                    <?= $todo['title']; ?>
                </h5>

                <small class="<?= $todo['status'] == 'Done' ? 'line-through' : '' ?>">
                    <?= $todo['description']; ?>
                </small>

                <p class="<?= $todo['status'] == 'Done' ? 'line-through' : '' ?>">
                    <strong>Kategori :</strong> <?= $todo['category']; ?>
                </p>

                <p class="<?= $todo['status'] == 'Done' ? 'line-through' : '' ?>">
                    <strong>Status :</strong> <?= $todo['status']; ?>
                </p>
                <br>

                <div class="todo-actions">
                    <div class="action-right">
                        <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>" class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                    </div>
                </div>

            </div>
            <?php } ?>
        </div>
    </div>
    </div>
    </div>
</body>
</html>