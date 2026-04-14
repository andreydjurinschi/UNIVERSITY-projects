<?php
    require_once 'helpers/test_handler.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест</title>
    <link rel="stylesheet" href="css/test_style.css">

</head>
<body>

<form method="POST">
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'){ ?>
<h3>Результат: <?= $correctCount ?> из <?= count($test['questions']) ?> правильных ответов ( <?= $perc = calculatePercentage($correctCount, count($test['questions']))?> %)</h3>
<a href="dashboard.php" class="button">Перейти к списку лидеров</a>
<?php }else{ ?>
    <?php foreach ($test['questions'] as $question): ?>
        <?php $questionID = $question['id']; ?>
        <h2><?= $question['question_title'] ?></h2>

        <?php foreach ($question['answers'] as $answer){ ?>
            <label>
                <input type="<?= $question['type'] === 'radio' ? 'radio' : 'checkbox' ?>" 
                       name="<?= $questionID ?><?= $question['type'] === 'checkbox' ? '[]' : '' ?>" 
                       value="<?= $answer['answer_title'] ?>">
                <?= $answer['answer_title'] ?>
            </label><br>
            <?php } ?>
        <?php endforeach; ?>
        <button type="submit">Отправить тест</button>
    <?php } ?>



</form>



</body>
</html>
