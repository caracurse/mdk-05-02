<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <center>
        <h1>Callback-функции</h1>
        <h2>Функция array_map()</h2>
        <?php
        function cube($n)
        {
            return ($n * $n * $n);
        }

        $a = [1, 2, 3, 4, 5];
        $b  = array_map('cube', $a);
        print_r($b);
        ?>

        <hr>

        <h2>Фильтрация массива - array_filter()</h2>
        <?php
        function odd($var)
        {
            return $var & 1;
        }

        function even($var)
        {
            return !($var & 1);
        }

        $array1 = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5];
        $array2 = [6, 7, 8, 9, 10, 11, 12];

        echo "Нечётные: ";
        echo "<br>";
        print_r(array_filter($array1, "odd"));
        echo "<br>";
        echo "Чётные: ";
        echo "<br>";
        print_r(array_filter($array2, "even"));
        ?>
        <hr>
        <h2>Функция array_reduce()</h2>
        <?php

        function sum($carry, $item)
        {
            $carry += $item;
            return $carry;
        }

        function product($carry, $item)
        {
            $carry *= $item;
            return $carry;
        }

        $a = [1, 2, 3, 4, 5];
        $x = [];

        print_r(array_reduce($a, "sum"));
        echo "<br>";
        print_r(array_reduce($a, "product", 10));
        echo "<br>";
        print_r(array_reduce($x, "sum", "Нет данных"));
        ?>
        <hr>
        <h2>Функция usort()</h2>
        <?php
        function cmp($a, $b)
        {
            if ($a == $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        }

        $a = [3, 2, 5, 6, 1];

        usort($a, "cmp");

        foreach ($a as $key => $value) {
            echo "$key: $value" . "<br>";
        }

        ?>
        <hr>
        <h2>Применение функции к каждому элементу - array_walk()</h2>
        <?php

        $fruits = array("d" => "лимон", "a" => "апельсин", "b" => "банан", "c" => "яблоко");

        function test_alter(&$item1, $key, $prefix)
        {
            $item1 = "$prefix: $item1";
        }

        function test_print($item2, $key)
        {
            echo "$key. $item2" . "<br>";
        }

        echo "До:…<br>";
        array_walk($fruits, 'test_print');

        array_walk($fruits, 'test_alter', 'фрукт');
        echo "<br>…и после:<br>";

        array_walk($fruits, 'test_print');

        ?>
    </center>
</body>

</html>