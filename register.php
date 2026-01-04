<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <form action="proses_register.php" method="post">

            <label for="">Username: </label><br>
            <input type="text" name="username" id=""><br>

            <label for="">Name: </label><br>
            <input type="text" name="name" id=""><br>

            <label for="">Email: </label><br>
            <input type="text" name="email" id=""><br>

            <label for="">Password: </label><br>
            <input type="password" name="password" id=""><br>

            <label for="">Birthday Date: </label><br>
            <input type="date" name="birth_date" id=""><br>

            <button type="submit"><a href="login.php">Register</a></button>
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </form>
    </div>
</body>
</html>