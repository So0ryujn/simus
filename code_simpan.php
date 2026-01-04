<?php

// filtering
$where = "";

if(!empty($_GET['category'])){
    $id = $_GET['id_category'];
    $where = "WHERE todo.id_category='$id'";
}

$sql = "SELECT todo.*, category.category FROM todo JOIN category ON todo.id_category = category.id_category $where";
$query = mysqli_query($koneksi, $sql);

<option value="<?= $todo['id_category']; ?>"><?= $todo['category']; ?></option>

 <?php while($k = mysqli_fetch_assoc($query_k)){?>
                            <option value="<?= $k['id_category']?>" <?= $k['category'] == 'work' ? 'selected' : ''?>>Work</option>
                            <option value="study" <?= $k['category'] == 'study' ? 'selected' : ''?>>Study</option>
                            <option value="other" <?= $k['category'] == 'other' ? 'selected' : ''?>>Other</option>
                        <?php } ?>

<select name="id_category" required>
            <option value="">Pilih Kategori</option>
            <?php
            $kategori_query = mysqli_query($koneksi,"SELECT * FROM category");
            while($kategori = mysqli_fetch_assoc($kategori_query)){
                $selected = ($kategori['id_category']==$todo['id_category'])?'selected':'';
                echo "<option value='".$kategori['id_category']."'$selected>".$kategori['category']."</option>";
            }
            ?>
        </select><br>


 <select name="id_category" id="">
                        <?php while($k = mysqli_fetch_assoc($query_k)){?>
                            <option value="<?= $k['id_category']?>" <?= (isset($_GET['id_category']) && $_GET['id_category'] == $k['id_category'] ? 'selected' : '' )?>>
                            <?= $k['category'] ?></option>
                        <?php } ?>
                    </select><br>
?>


 <div class="color-card">
        <div class="todo-card <?= $todo['status'] == 'done' ? 'dark':'light' ?>">
            <h5 class="<?= $todo['status'] == 'done' ? 'line-through' : '' ?>">
                <?= $todo['title']; ?>
            </h5>

            <small class="<?=  $todo['status'] == 'done' ? 'line-through' : '' ?>">
                <?= $todo['description']; ?>
            </small>

            <p class="<?= $todo['status'] == 'done' ? 'line-through' : ''?>">
                <strong>Kategori:</strong> <?= $todo['category']; ?>
            </p>

            <p class="<?= $todo['status'] == 'done' ? 'line-through' : ''?>">
                <strong>Status: </strong> <?= $todo['status']; ?>
            </p>
        </div>
    </div>


    <style>
    .todo-card.dark{
        background
    }
    
    .todo-card.light{
        background
        color
    }
    .line-through{
        text-decoration:line-through;
    }</style>










    <div class="todo-actions">
                                <button class="btn-edit"><a href="edit.php?id_todo=<?=$todo['id_todo']?>">Edit</a></button>
                                <button class="btn-toggle">
                                    <a href="index.php?toggle=<?= $todo['id_todo'] ?>">
                                        <?= ($todo['status'] == 'done') ? 'Pending' : 'Done' ?>
                                    </a>
                                </button>
                            </div>