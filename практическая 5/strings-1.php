<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <center>
        <h1>Работа со строками и функциями</h1>

        <h2>Задание 1</h2>
        <?php
        $str = 'sdajkak(mama_papa)papaldkm';
        echo $str . "<br>";

        $open = strpos($str, '(');
        $close = strpos($str, ')');
        $content = substr($str, $open + 1, $close - $open - 1);

        echo $content;
        ?>
        <hr>

        <h2>Задание 2</h2>
        <?php
        $str = 'My string is special for you.';
        echo $str . '<br>';

        $len = str_word_count($str);

        echo $len;
        ?>
        <hr>

        <h2>Задание 3</h2>
        <?php
        $str = 'window flute mama attribute except pump';
        echo $str . "<br>";

        $words = explode(' ', trim($str));

        foreach ($words as $word) {
            if (strtolower(substr($word, 0, 1)) == strtolower(substr($word, -1))) {
                echo $word . '<br>';
            }
        }
        ?>
        <hr>

        <h2>Задание 4</h2>
        <?php
        $str = "Lorem ipsum dolor sit amet consectetur adipisicing elit";

        echo "Строка: ";
        echo $str;
        echo "<br><br>";

        foreach (count_chars(trim($str), 1) as $i => $val) {
            echo "\"", chr($i), "\" встречается в строке $val раз(а).<br>";
        }
        ?>
        <hr>

        <h2>Задание 5</h2>
        <?php
        $str = strtolower("Rabota nikogo ne shdet");

        echo "$str<br>";

        $count = substr_count($str, 'r') + substr_count($str, 'k') + substr_count($str, 't');
        echo "Количество букв r, t, k: $count";
        ?>
        <hr>

        <h2>Задание 6</h2>
        <?php
        $str = "Lorem ipsum dolor sit amet consectetur adipisicing elit";


        $words = explode(' ', $str);

        $min = PHP_INT_MAX;
        $max = 0;

        foreach ($words as $word) {
            $len = strlen($word);
            if ($len == 0) {
                continue;
            }
            if ($len < $min) {
                $min = $len;
            }
            if ($len > $max) {
                $max = $len;
            }
        }

        echo "Длина самого короткого слова: " . $min . "<br>";
        echo "Длина самого длинного слова: " . $max;
        // echo "<br>";
        // print_r($words);
        ?>

        <h2>Задание 7</h2>
        <?php
        $str = "Natus a, quasi dicta quam qui ipsam non accusantium totam cum vitae illum ex quisquaaaam provident facere soluta."; // quisquaaaam
        

        ?>
    </center>

</body>

</html>