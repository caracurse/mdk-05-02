<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <center>
    <h1>Функции для массивов</h1>
    <h2>Первый элемент - array_first()</h2>
    <?php  // PHP 8.5+
    $nums = [2, 43, 5, 77, 8]; 
    print_r($nums);
    echo "<br>";

    if (!function_exists("array_first")) {
        function array_first(array $nums): mixed
        {
            foreach ($nums as $value) {
                return $value;
            }
            return null;
        }
    }

    $first = array_first($nums);
    echo "Первый элемент массива: " . $first;
    ?>

    <h2>Слияние массивов - array_merge()</h2>
    <?php
    $nums2 = [4, 34, 5];
    $res = array_merge($nums, $nums2);
    print_r($res);
    ?>

    <h2>Флип данных массива</h2>
    <?php
    print_r(array_flip($res))
    ?>

    <h2>Поиск элемента</h2>
    <?php
    $value = array_search("2", $nums);
    echo "Ключ = 2, значение = $value";
    ?>

    <h2>Переворот - array_reverse()</h2>
    <?php
    print_r(array_reverse($nums));
    ?>
    <h2>Функции, изменяющие массив - sort()</h2>
    <?php
    sort($nums);
    var_dump($nums);
    ?>

    <h2>Перемешивание - shuffle()</h2>
    <?php
    shuffle($nums);
    var_dump($nums);
    ?>

    
    </center>
</body>

</html>