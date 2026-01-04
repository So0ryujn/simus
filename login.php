<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <form action="proses_login.php" method="post">
            <label for="">Username: </label><br>
            <input type="text" name="username" id=""><br>

            <label for="">Password: </label><br>
            <input type="password" name="password" id=""><br>

            <button type="submit">Login</button>
            <p>Pengguna baru? <a href="register">Sign Up</a></p>
        </form>
    </div>
</body>
</html>