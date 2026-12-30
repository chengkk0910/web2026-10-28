<?php
$data = [
    [
        'id' => 1,
        'name' => '台北店',
        'mobile' => '0911'
    ],
    [
        'id' => 2,
        'name' => '台中店',
        'mobile' => '0922'
    ],
    [
        'id' => 3,
        'name' => '高雄店',
        'mobile' => '0933'
    ],
    [
        'id' => 4,
        'name' => '台東店',
        'mobile' => '0944'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- 載入bs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!-- 載入 jquery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>

    <div class="container mt-3">
        <h2>HTML TO JS Table</h2>
        <p>The .table-bordered class adds borders on all sides of the table and the cells:</p>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>mobile</th>
                </tr>
            </thead>
            <tbody id="myTbody">

                <!-- foreach -->

                <?php foreach ($data as $key => $value) : ?>
                    <tr>
                        <td id="myID"><?= $value['id']; ?></td>
                        <td id="myName"><?= $value['name']; ?></td>
                        <td id="myMobile"><?= $value['mobile']; ?></td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

</body>

</html>