<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    date_default_timezone_set('Europe/Moscow');
    
    $client_name = htmlspecialchars(trim($_POST['client_name']));
    $dish        = htmlspecialchars(trim($_POST['dish']));
    $chef        = htmlspecialchars(trim($_POST['chef']));
    $quantity    = htmlspecialchars(trim($_POST['quantity']));
    $date        = date('d.m.Y H:i');

    $order_data = [$date, $client_name, $dish, $chef, $quantity];

    $filename = 'orders.csv';

    $file = fopen($filename, 'a');

    if (filesize($filename) == 0) {
        fwrite($file, "\xEF\xBB\xBF");
        fputcsv($file,['Дата', 'Имя клиента', 'Блюдо', 'Повар', 'Количество порций']);
    }

    fputcsv($file, $order_data);

    fclose($file);

    header("Location: index.php?status=success");
    exit();
} else {
    echo "Ошибка доступа. Пожалуйста, отправьте форму.";
}
?>