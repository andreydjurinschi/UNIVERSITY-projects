<?php 
    require_once 'helpers/registration_helper.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form">
    <form method="post">
        <label for="username">Username</label>
        <input type="text" name="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : "" ?>">
        <label for="password">Пароль</label>
        <input type="password" name="password" value="<?= isset($_POST['password']) ? htmlspecialchars($_POST['password']) : "" ?>">
        <?php 
        $isRegistered = checkRegistration();
        if($isRegistered == true){ ?>
            <a href="test.php" class="button">Пройти тест</a>
            <br>
         <?php } else { ?>
            <input type="submit" value="Зарегестрироваться">
        <?php } ?>
        <a href="index.php" class="button_back">Назад</a>
    </form>    
    </div>
    </div>
</body>
</html>