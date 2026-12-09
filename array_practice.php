<?php
$scores = [
    '国語' => 80,
    '数学' => 95,
    '英語' => 72,
];

foreach ($scores as $subject => $score) {
    echo $subject . ': ' . $score . '点<br>';

}