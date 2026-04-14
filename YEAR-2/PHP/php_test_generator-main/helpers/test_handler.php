<?php
require_once 'helpers/utils.php';
$isCompleted = false;
$test = decodeFile('data/tests.json');
$user = decodeFile('data/users.json');
$user = $user[count($user) - 1];
$resultFile = 'data/results.json';
$result = decodeFile($resultFile);
$correctCount = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($test['questions'] as $question) {
        $questionID = $question['id'];
        $userAnswer = isset($_POST[$questionID]) ? (array)$_POST[$questionID] : [];
        $correctAnswers = [];
        foreach ($question['answers'] as $answers) {
            if ($answers['is_correct'] == true) {
                $correctAnswers[] = $answers['answer_title'];
            }
        }
        if ($question['type'] === 'checkbox') {
            sort($userAnswer);
            sort($correctAnswers);
            if ($userAnswer === $correctAnswers) {
                $correctCount++;
            }
        } else {
            if (!empty($userAnswer) && in_array($userAnswer[0], $correctAnswers)) {
                $correctCount++;
            }
        }
    }
    $perc = calculatePercentage($correctCount, count($test['questions']));
    $result[] = [
        'username' => $user['username'],
        'correct_count' => $correctCount,
        'percentage' => $perc,
    ];
    encodeFile($resultFile, $result);
    $isCompleted = true;
}
