<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная 2 - Ресторан</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; color: #333; margin: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .btn-success { background-color: #28a745; width: 100%; font-size: 16px; margin-top: 10px;}
        .btn-success:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .success-msg { color: #155724; background-color: #d4edda; padding: 10px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 15px; }
        .forms-wrapper { display: flex; gap: 20px; margin-bottom: 30px; }
        .add-form, .search-form { flex: 1; padding: 15px; border: 1px solid #eee; border-radius: 8px; background: #fafafa; }
    </style>
</head>
<body>

<div class="container">
    <h2>Управление заказами ресторана</h2>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<div class='success-msg'>✅ Заказ успешно добавлен!</div>";
    }
    ?>

    <div class="forms-wrapper">
        <div class="add-form">
            <h3>Добавить новый заказ</h3>
            <form action="save.php" method="POST">
                <div class="form-group">
                    <label>Имя клиента:</label>
                    <input type="text" name="client_name" required placeholder="Например: Иван">
                </div>
                <div class="form-group">
                    <label>Название блюда:</label>
                    <input type="text" name="dish" required placeholder="Например: Борщ">
                </div>
                <div class="form-group">
                    <label>Имя повара:</label>
                    <input type="text" name="chef" required placeholder="Например: Шеф Ивлев">
                </div>
                <div class="form-group">
                    <label>Количество порций:</label>
                    <input type="number" name="quantity" min="1" value="1" required>
                </div>
                <button type="submit" class="btn-success">Отправить заказ</button>
            </form>
        </div>

        <div class="search-form">
            <h3>Поиск заказов</h3>
            <form action="index.php" method="GET">
                <div class="form-group">
                    <label>Введите слово для поиска:</label>
                    <input type="text" name="search" placeholder="Блюдо, повар или клиент..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </div>
                <button type="submit">Найти</button>
                <a href="index.php" style="margin-left: 10px; color: #dc3545; text-decoration: none;">Сбросить поиск</a>
            </form>
        </div>
    </div>

    <h3>Список заказов</h3>
    <?php
    $filename = 'orders.csv';

    if (file_exists($filename) && filesize($filename) > 0) {
        $file = fopen($filename, 'r');
        
        echo "<table>";
        $headers = fgetcsv($file);
        echo "<tr>";
        foreach ($headers as $header) {
            echo "<th>" . htmlspecialchars($header) . "</th>";
        }
        echo "</tr>";

        $searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

        while (($row = fgetcsv($file)) !== false) {
            if ($searchQuery !== '') {
                $rowString = implode(" ", $row);
                if (mb_stripos($rowString, $searchQuery) === false) {
                    continue;
                }
            }

            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>" . htmlspecialchars($cell) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        fclose($file);
    } else {
        echo "<p>Заказов пока нет. Будьте первым!</p>";
    }
    ?>
</div>

</body>
</html>