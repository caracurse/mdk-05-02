<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Анонимные функции</h1>
    <h2>Анонимные функции в callbacks</h2>
    <?php
    $nums = [23, 7, 889, 4, 55];
    $res = array_map(
        function ($item) {
            return $item ** 2;
        },
        $nums
    );
    var_dump($res);
    ?>

    <h2>Фильтрация анонимными функциями</h2>
    <?php
    $nums = [23, 7, 889, 4, 55];
    $res = array_filter(
        $nums,
        function ($item) {
            return $item < 30;
        }
    );
    var_dump($res);
    ?>
</body>

</html>