<?php

function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

$data = [
    [
        'id' => 1,
        'name' => 'PHP 台北店',
        'mobile' => '0911'
    ],
    [
        'id' => 2,
        'name' => 'PHP 台中店',
        'mobile' => '0922'
    ],
    [
        'id' => 3,
        'name' => 'PHP 高雄店',
        'mobile' => '0933'
    ],
    [
        'id' => 4,
        'name' => 'PHP 台東店',
        'mobile' => '0944'
    ]
];

// dd($data);
echo json_encode($data);
