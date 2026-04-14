<?php
    /**
     * This script includes utility functions and decodes a JSON file.
     * JSON file is located at 'data/results.json'      
     **/
    require_once 'helpers/utils.php';
    $result = decodeFile('data/results.json');