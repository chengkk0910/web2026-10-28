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
        <h2>PHP Table </h2>
        <p>The .table-bordered class adds borders on all sides of the table and the cells:</p>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Num1</th>
                    <th>Num2</th>
                    <th>Opt</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <?= $data['num1']; ?>
                    </td>
                    <td>
                        <?= $data['num2']; ?>
                    </td>
                    <td>
                        <?= $data['opt']; ?>
                    </td>
                    <td>
                        <?= $data['result']; ?>
                    </td>

                </tr>

            </tbody>
        </table>
    </div>
    <script>
        // jquery 
        $(document).ready(function() {



        });
        // jquery end
    </script>

</body>

</html>