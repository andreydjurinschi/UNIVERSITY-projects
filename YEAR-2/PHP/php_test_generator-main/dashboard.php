<?php 
    require_once 'helpers/dashboard_helper.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard_style.css">
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Пользователь</th>
                <th>Правильных ответов</th>
                <th>Процент</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $results): ?>
                <tr>
                    <td><?php echo $results['username']; ?></td>
                    <td><?php echo $results['correct_count']; ?></td>
                    <td><?php echo $results['percentage']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>