<?php
date_default_timezone_set("Europe/Kyiv");

// отримання даних
$name  = $_POST["name"];
$email = $_POST["email"];
$os    = $_POST["os"];
$level = $_POST["level"];
$tech  = $_POST["tech"];

// створення папки survey (якщо не існує)
if (!is_dir("survey")) {
    mkdir("survey", 0777, true);
}

// формування імені файла
$time = date("Y-m-d_H-i-s");
$filename = "survey/response_" . $time . ".txt";

// створення тексту
$content = "Дата: $time\n";
$content .= "Ім’я: $name\n";
$content .= "Email: $email\n";
$content .= "Операційна система: $os\n";
$content .= "Рівень користування: $level\n";
$content .= "Технології: $tech\n";

// запис у файл
file_put_contents($filename, $content);

echo "<h2>Дякуємо за відповідь!</h2>";
echo "Дата та час відправлення: <b>$time</b>";
echo "<br><br><a href='form.php'>Назад до форми</a>";
?>