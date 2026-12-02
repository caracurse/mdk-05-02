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
        <h2>Задание 1</h2>
        <?php
        $array = [5, 4, 3, 2, 1, 0, -1, -2, -3, -4, -5];
        echo 'Начальный массив: ';
        print_r($array);
        echo "<br><br>";
        function PosNum($val)
        {
            return $val > -1;
        }
        $numbers = array_filter($array, "PosNum");
        echo 'Результат: ';
        echo htmlspecialchars(implode(', ', $numbers));
        ?>

        <hr>

        <h2>Задание 2</h2>
        <?php
        $array = [1, 2, 3, 4, 5, -1, -2, -3, -4, -5];
        echo "Начальный массив: ";
        print_r($array);
        echo "<br><br>Результат: ";
        $res = array_product($array);
        echo $res;
        ?>
        <hr>

        <h2>Задание 3</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 0, -1, -2, -3, -4, -5];

        $min = 0;
        $max = 0;
        echo "Начальный массив: ";
        print_r($array);
        echo "<br><br>";

        foreach ($array as $index => $num) {
            if ($num < $array[$min]) {
                $min = $index;
            }
            if ($num > $array[$max]) {
                $max = $index;
            }
        }

        $temp = $array[$min];
        $array[$min] = $array[$max];
        $array[$max] = $temp;

        
        print_r($array);
        ?>
        <hr>
        <h2>Задание 4</h2>
        <?php
        $array = [1, 0, 3, 0, 5, 0];
        $zeros = [];

        $zeros = array_keys(
            array_filter(
                $array,
                function ($value) {
                    return $value == 0;
                }
            )
        );

        print_r($array);
        echo "<br>";
        print_r($zeros);

        ?>
        <hr>

        <h2>Задание 5</h2>
        <?php
        $array = [1, 0, 3, 0, 5, 0];

        $array1 = array_filter(
            $array,
            function ($value) {
                return $value != 0;
            }
        );

        print_r($array1);
        ?>

        <hr>

        <h2>Задание 6</h2>
        <?php
        $a = [
            3 => 11,
            1 => 22,
            2 => 33,
        ];
        $a[0] = 44;

        print_r(array_values($a));
        ?>

        <hr>

        <h2>Задание 7</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];

        $odds = array_filter(
            $array, 
            function ($value) {
                return $value & 1;
            }
        );

        $totalCount = count($array);
        $oddCount = count($odds);

        $res = ($oddCount / $totalCount) * 100;

        print_r($res);
        ?>
        
        <hr>

        <h2>Задание 8</h2>
        <?php
        function isPrime($n)
        {
            
            if ($n < 2) {
                return false;
            }

            
            for ($i = 3; $i < $n; $i++) {
                if ($n % $i == 0) {
                    return false;
                }
            }

            return true;
        }


        $arr = [0, 1.5, 2.7, 3.1, 4.8, 5.2, 6.3, 7.7, 8.5, 9.4, 10.2, 11.3];
        $sum = 0.0;

        foreach ($arr as $index => $value) {
            if (isPrime($index)) {
                $sum += $value;
                echo $value . "<br>";
            }
        }

        echo "Сумма по простым индексам: " . $sum;
        ?>

    </center>
</body>

</html>