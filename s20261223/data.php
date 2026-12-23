<?php

function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

// $data = [
//     'num1' => 1000,
//     'num2' => 500,
//     'opt' => '+'
// ];

// $data = [1, 2, 3];
// dd($data);

// Array
// (
//     [num1] => 100
//     [num2] => 50
//     [opt] => +
// )

$data = $_GET;
$data['result'] = $data['num1'] + $data['num2'];



dd($data);
