<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <center>
        <h1>Анонимные функции</h1>
        <h2>Задание 1</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];

        $odds = array_filter(
            $array,
            function ($value) {
                return !($value & 1);
            }
        );
        print_r($odds);
        ?>
        <hr>
        <h2>Задание 2</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 6, 7];
        $array = array_map(
            function ($val) {
                return ($val * $val);
            },
            $array
        );
        print_r($array);
        ?>
        <hr>
        <h2>Задание 3</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

        $product = array_reduce($array, function ($carry, $item) {
            return $carry * $item;
        }, 1);

        $sum = array_reduce($array, function ($carry, $item) {
            return $carry + $item;
        });

        $n = count($array);
        $geometric = pow($product, 1 / $n);
        $average = $sum / count($array);

        echo "Среднее арифметическое: " . "<b>$average</b>";
        echo "<br>";
        echo "Среднее геометрическое: " . "<b>$geometric</b>";

        ?>
        <hr>
        <h2>Задание 4</h2>
        <?php
        $students = [
            [
                'name' => 'Вася',
                'birth' => 2005,
                'height' => 175,
            ],
            [
                'name' => 'Аня',
                'birth' => 2006,
                'height' => 162,
            ],
            [
                'name' => 'Дима',
                'birth' => 2004,
                'height' => 180,
            ],
            [
                'name' => 'Катя',
                'birth' => 2007,
                'height' => 168,
            ],
            [
                'name' => 'Игорь',
                'birth' => 2005,
                'height' => 178,
            ],
            [
                'name' => 'Лена',
                'birth' => 2006,
                'height' => 165,
            ],
        ];

        $tallStudents = array_filter($students, function ($student) {
            return $student['height'] > 170;
        });

        $count = count($tallStudents);
        $names = array_column($tallStudents, 'name');

        echo "Число студентов выше 170 см: <b>$count</b><br>";
        echo "Список имен: " . "<b>" . implode(', ', $names) . "</b>" . "<br>";

        ?>
        <hr>
        <h2>Задание 5</h2>
        <?php
        $array = [-5, -4, -3, -2, -1, 0, 0, 0, 1, 2, 3, 4, 5];

        $pos = count(array_filter($array, fn($v) => $v > 0));
        $zeros = count(array_filter($array, fn($v) => $v == 0));
        $neg = count(array_filter($array, fn($v) => $v < 0));

        echo "Положительных: <b>$pos</b><br>Нулей: <b>$zeros</b><br>Oтрицательных: <b>$neg</b>";
        ?>
        <hr>
        <h2>Задание 6</h2>
        <?php
        $array = [-5, -4, -3, -2, -1, 0, 0, 0, 1, 2, 3, 4, 5];
        $k = 2;
        $pos = count(array_filter($array, fn($v) => $v > $k));
        $zeros = count(array_filter($array, fn($v) => $v == $k));
        $neg = count(array_filter($array, fn($v) => $v < $k));

        echo "N > K: <b>$pos</b><br>N == K: <b>$zeros</b><br>N < K: <b>$neg</b>";
        ?>
        <hr>
        <h2>Задание 7</h2>
        <?php

        $numbers = [3, 6, 9, 12, 15, 20, 25];
        $M = 3;
        $L = 5;
        $N = 18;

        $count = count(
            array_filter($numbers, function ($num) use ($M, $L, $N) {
                return $num >= $L && $num <= $N && $num % $M == 0;
            })
        );

        echo "Количество элементов: <b>$count</b>";
        ?>

        <hr>
    </center>
</body>

</html>