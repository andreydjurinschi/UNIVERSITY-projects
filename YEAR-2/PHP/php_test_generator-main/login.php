<?php 
    require_once 'helpers/login_helper.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <div class="form">
    <h2>Войти в систему</h2>
    <form method="post">

            <label for="username">Имя пользователя:</label>
            <input type="text" id="username" name="username" value = "<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : "" ?>" >
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" value = "<?= isset($_POST['password']) ? htmlspecialchars($_POST['password']) : "" ?>" >
            <button type="submit" class="button">Войти</button>

    </form>
    </div>
</div>
</body>
</html>