<!-- Rainier Basilio | DWEB | CYB201 | January 15, 2026 -->

<?php

// Base form
$text = "The Legend of Hei ";
$text2 = "Rainier P. Basilio";
$text3 = "With You and The Rain ";
$number = 67.67;

// Changing the Case of Characters Variable
$text_lower = strtolower($text);
$text_upper = strtoupper($text);
$text_cap = ucwords($text);

// Counting Characters and Words Variable
$num_char = strlen($text2);
$num_words = str_word_count($text2);

// Removing and Replacing Characters Variable
$l_whitespace = ltrim($text3, " ");
$r_whitespace = rtrim($text3, " ");
$lr_whitespace = trim($text3, " ");
$strrep = str_replace("Rain", "Fog", $text3);
$strirep = str_ireplace("rain", "Sun", $text3);
$stringrepi = str_repeat($text3, 2);

// Other Built-in Functions Variable
$strpos_f = strpos($text3, "n");
$strpos_l = strrpos($text3, "Rain", 3);
$contains = str_contains($text3, "You");
$starts = str_starts_with($text3, "and");
$round = round($number, 2);
$ceil = ceil($number);
$random = mt_rand(10, 1000);
$is_num = is_numeric($number);
$square = sqrt($number);


// Array for loop
$case = [
    "Lowercase" => $text_lower,
    "Uppercase" => $text_upper,
    "Capitalize" => $text_cap
];

$count = [
    "Number of Characters" => $num_char,
    "Number of Words" => $num_words
];

$rem_rep = [
    "Remove whitespaces from left" => $l_whitespace,
    "Remove whitespaces from right" => $r_whitespace,
    "Remove whitespace from left and right." => $lr_whitespace,
    "String replace" => $strrep,
    "String ireplace" => $strirep,
    "String repeat" => $stringrepi
];

$other = [
    "Returns position of first match" => $strpos_f,
    "Returns position of last match" => $strpos_l,
    "Checks is a substring is found in a string" => $contains,
    "Check is string starts with substring" => $starts,
    "Rounds floating point numbers" => $round,
    "Rounds a number up to the nearest integer" => $ceil,
    "Creates a random number" => $random,
    "Checks if a value is a number" => $is_num,
    "Returns the square root of a number." => $square
];

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Built-in Functions</title>

    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Build-in Function</h1>
    </header>

    <h2>Changing the Case of Characters</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>FUNCTION</th>
                    <th>RESULT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($case as $def => $res) { ?>
                    <tr>
                        <td><?= $def ?></td>
                        <td><?= $res ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table><br>
    </div>
    
    <h2>Counting Characters and Words</h2>
    <div class="table-container">    
        <table>
            <thead>
                <tr>
                    <th>FUNCTION</th>
                    <th>RESULT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($count as $def => $res) { ?>
                    <tr>
                        <td><?= $def ?></td>
                        <td><?= $res ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table><br>
    </div>
    
    <h2>Removing and Replacing Characters</h2>
    <div class="table-container">    
        <table>
            <thead>
                <tr>
                    <th>FUNCTION</th>
                    <th>RESULT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rem_rep as $def => $res) { ?>
                    <tr>
                        <td><?= $def ?></td>
                        <td><?= $res ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table><br>
    </div>
    
    <h2>Other Built-in Functions</h2>
    <div class="table-container">    
        <table>
            <thead>
                <tr>
                    <th>FUNCTION</th>
                    <th>RESULT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($other as $def => $res) { ?>
                    <tr>
                        <td><?= $def ?></td>
                        <td><?= $res ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table><br>
    </div>

    <Footer>
        <p>Created by: Rainier Basilio - January 2026</p>
    </Footer>

</body>
</html>