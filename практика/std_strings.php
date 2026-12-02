<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <h1>Функции для строк</h1>

        <h2>Стандартные функции для строк - strlen & mb_strlen</h2>
        <?php
        $str = "Hello, world";
        $stR = "Привет, мир";

        echo "Длина str - " . strlen($str) . " | $str<br>" . "<br>" . "Длина str2 - " . mb_strlen($stR) . " | $stR";
        ?>

        <h2>Функция strpos & mb_strpos (поиск символа)</h2>
        <?php
        $strTemp = strpos($str, "world");
        echo "Позиция world - $strTemp" . "<br>";

        $strtemp = mb_strpos($stR, "мир");
        echo "Позиция мир - $strtemp"
        ?>

        <h2>Изменение регистра</h2>
        <?php
        $str = "ЩшлвышавлзщаывлЗЩО";
        $res = mb_strtolower($str);

        $str_en = "EOWKOdwpkokeOIQWEowe";
        $res_en = strtolower($str_en);

        echo $res;
        echo "<br>";
        echo $res_en;
        ?>

        <h2>Функция substr</h2>
        <?php
        $str = "world";
        echo $str . "<br>";
        echo substr($str, 0, -1) . "<br>";
        echo substr($str, 1, -1) . "<br>";
        echo substr($str, -2, -1) . "<br>";
        ?>

        <h2>Функция strrev</h2>
        <?php
        $str = "world";
        echo $str . "<br>";
        echo strrev($str);
        ?>

        <h2>Функция explode</h2>
        <?php
            $str = "Работа со строками";
            $res = explode(' ', $str);
            var_dump($res);
        ?>
        
        <h2>Функция implode</h2>
        <?php
        $array = ['имя', 'почта', 'телефон'];
        var_dump(implode(", ", $array));
        ?>
    </body>
</html>