<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" maxlength="50" required autofocus><br><br>

        <label>Password:</label>
        <input type="password" name="password" maxlength="100" required><br><br>

        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>