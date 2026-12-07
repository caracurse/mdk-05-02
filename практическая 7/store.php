<?php
$products = [
    [
        "name" => "Fender CD-60S Dreadnought",
        "category" => "Акустические гитары",
        "price" => 24990,
        "brand" => "Fender",
        "imageUrl" => "images/fender.jpg",
        "stock" => 12,
        "offer" => "Скидка 10% при покупке от 2 гитар"
    ],
    [
        "name" => "Yamaha P-125a Digital Piano",
        "category" => "Цифровые пианино",
        "price" => 79990,
        "brand" => "Yamaha",
        "imageUrl" => "images/yamaha.jpg",
        "stock" => 5,
        "offer" => "Бесплатная доставка по России"
    ],
    [
        "name" => "Stentor Student II 4/4",
        "category" => "Скрипки",
        "price" => 32500,
        "brand" => "Stentor",
        "imageUrl" => "images/stentor.jpg",
        "stock" => 8,
        "offer" => "Кейс и смычок в комплекте"
    ],
    [
        "name" => "Kelly OB 5-String Banjo",
        "category" => "Банджо",
        "price" => 58000,
        "brand" => "Kelly",
        "imageUrl" => "images/kelly.jpg",
        "stock" => 3,
        "offer" => null
    ],
    [
        "name" => "Kala KA-15S Soprano Ukulele",
        "category" => "Укулеле",
        "price" => 9500,
        "brand" => "Kala",
        "imageUrl" => "images/kala.jpg",
        "stock" => 25,
        "offer" => "Чехол в подарок"
    ],
    [
        "name" => "Tulskiy Bajn Harmonica Tulskaya 100",
        "category" => "Аккордеоны",
        "price" => 120000,
        "brand" => "Тульская гармонь",
        "imageUrl" => "images/harmonica.jpg",
        "stock" => 2,
        "offer" => "Рассрочка 0% на 12 месяцев"
    ],
];
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Интернет-магазин</title>
    <style>
        table {
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px 12px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .product-card {
            border: 1px solid #999;
            padding: 15px;
            width: 220px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <center>
        <h1>Задание 2. Список товаров</h1>
        <?php
        $short = array_map(function ($p) {
            return $p['name'] . ' - ' . $p['category'] . ' - ' . $p['brand'] . ' ' . $p['price'] . 'р';
        }, $products);
        echo implode('<br>', $short);
        ?>
        <hr>

        <h1>Задание 3. Таблица товаров</h1>
        <?php
        $headers = ['Наименование', 'Категория', 'Бренд', 'Цена'];
        $fields  = ['name', 'category', 'brand', 'price'];

        $rows = array_map(function ($p) use ($fields) {
            return array_map(function ($f) use ($p) {
                return $p[$f];
            }, $fields);
        }, $products);

        echo '<table>';
        echo '<tr>';
        foreach ($headers as $h) {
            echo '<th>' . $h . '</th>';
        }
        echo '</tr>';

        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $c) {
                echo '<td>' . $c . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
        ?>
        <hr>

        <h1>Задание 4. Просмотр категории</h1>
        <form method="get">
            <input type="text" name="category" placeholder="Введите категорию">
            <button type="submit">Найти</button>
        </form>
        <?php
        if (isset($_GET['category'])) {
            $categories = array_unique(array_column($products, 'category'));
            if (!in_array($_GET['category'], $categories)) {
                echo 'Ничего не найдено';
            } else {
                $found = array_filter($products, function ($p) {
                    return $p['category'] == $_GET['category'];
                });

                if (count($found) == 0) {
                    echo 'В категории пока нет товаров';
                } else {
                    echo '<ul style="list-style: none">';
                    foreach ($found as $p) {
                        echo '<li>' . $p['name'] . ' - ' . $p['brand'] . ' ' . $p['price'] . 'р</li>';
                    }
                    echo '</ul>';
                }
            }
        }
        ?>
        <hr>

        <h1>Задание 5. Карточка товара</h1>
        <form method="get" style="padding-bottom: 10px;">
            <input type="text" name="product" placeholder="Введите наименование">
            <button type="submit">Найти</button>
        </form>
        <?php
        if (isset($_GET['product'])) {
            $names = array_column($products, 'name');
            $index = array_search($_GET['product'], $names);

            if ($index == false) {
                echo 'Ничего не найдено';
            } else {
                $p = $products[$index];
                echo '<div class="product-card">';
                echo '<h3>' . $p['name'] . '</h3>';
                echo '<img src="' . $p['imageUrl'] . '" alt="' . $p['name'] . '" style="max-width:100px; max-height:100px;">';
                echo '<p>Бренд: ' . $p['brand'] . "<br>" . 'Категория: ' . $p['category'] . '</p>';
                if ($p['offer'] !== '') {
                    echo '<p style="color:red;">Акция: ' . $p['offer'] . '</p>';
                }
                if (!$p['stock']) {
                    echo '<p><b>Нет на складе</b></p>';
                }
                echo '<p>Цена: ' . $p['price'] . ' руб.</p>';
                echo '</div>';
            }
        }
        ?>
        <hr>

        <h1>Задание 6. Таблица, отсортированная по цене</h1>
        <?php
        $byPrice = $products;
        usort($byPrice, function ($a, $b) {
            return $a['price'] <=> $b['price']; // "космический корабль" -1 / 0 / 1
        });

        echo '<table>';
        echo '<tr>';
        foreach ($headers as $h) {
            echo '<th>' . $h . '</th>';
        }
        echo '</tr>';

        foreach ($byPrice as $p) {
            echo '<tr>';
            echo '<td>' . $p['name'] . '</td>';
            echo '<td>' . $p['category'] . '</td>';
            echo '<td>' . $p['brand'] . '</td>';
            echo '<td>' . $p['price'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        ?>
        <hr>

        <h1>Задание 7. Товары по категориям</h1>
        <?php
        $byCategory = $products;
        usort($byCategory, function ($a, $b) {
            return strcmp($a['category'], $b['category']);
        });

        $current = null;
        foreach ($byCategory as $p) {
            if ($p['category'] !== $current) {
                $current = $p['category'];
                echo '<h3>' . $current . '</h3>';
            }
            echo '<p>' . $p['name'] . ' - ' . $p['brand'] . ' ' . $p['price'] . ' р.</p>';
        }
        ?>
        <hr>

        <h1>Задание 8. Таблица, отсортированная по категории</h1>
        <?php
        $byCategory = $products;
        usort($byCategory, function ($a, $b) {
            return strcmp($a['category'], $b['category']);
        });

        echo '<table>';
        echo '<tr>';
        foreach ($headers as $h) {
            echo '<th>' . $h . '</th>';
        }
        echo '</tr>';

        foreach ($byCategory as $p) {
            echo '<tr>';
            echo '<td>' . $p['name'] . '</td>';
            echo '<td>' . $p['category'] . '</td>';
            echo '<td>' . $p['brand'] . '</td>';
            echo '<td>' . $p['price'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        ?>
    </center>
</body>

</html>