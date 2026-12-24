<?php
function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

// $data = [
//     'num1' => 100,
//     'num2' => 50,
//     'opt' => '+'
// ];

// http://localhost/s20261224/data.php?num1=100&num2=50&opt=%2B

$data = $_GET;

$data['result'] = $data['num1'] + $data['num2'];

// dd($data);

// php array to json 

// echo json_encode($data);
echo json_encode($data);

// 非常重要 先確認 php 查看 資料正確 最後可以使用ajax