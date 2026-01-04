<?php 
$name= $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$birth_date = $_POST['birth_date'];

$sql = "INSERT INTO user(username, passsword, name, email, birth_date) VALUES ('$username', md5('$passsword'), '$name', '$email','$birth_date')";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?register=sukses");
    exit;
}else{
   header("location:index.php?register=gagal");
    exit; 
}
?>