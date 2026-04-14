<?php
/**
 * Decodes a JSON file and returns an associative array.
 *
 * @param string $filePath The path to the JSON file 
 * @return mixed The decoded data from the JSON file
 */
function decodeFile(string $filePath): mixed {
    return json_decode(file_get_contents($filePath), true);
}

/**
 * Encodes an array and writes it to a JSON file.
 *
 * @param string $filePath The path to the JSON file
 * @param array $data The data to be written to the file.
 */
function encodeFile(string $filePath, array $data): void {
    file_put_contents($filePath, json_encode($data));
}

/**
 * Calculate the percentage of correct answers.
 *
 *
 * @param int $correctCount The number of correct answers.
 * @param int $totalQuestions The total number of questions.
 * @return float The percentage of correct answers.
 */
function calculatePercentage($correctCount, $totalQuestions){
    return round(($correctCount / $totalQuestions) * 100);
}
