<?php
header("Content-Type: text/html; charset=UTF-8");
echo "<meta charset='UTF-8'>";

if (!isset($_FILES["file"])) {
    die("Файл не вибрано. <a href='index.html'>Назад</a>");
}

$file = $_FILES["file"];

if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
    die("Помилка завантаження (можливо файл більший за 2 МБ). <a href='index.html'>Назад</a>");
}

$name = $file["name"];
$dot = strrpos($file["name"], ".");
$ext = $dot === false ? "" : strtolower(substr($file["name"], $dot + 1));

if (!in_array($ext, ["png", "jpg", "jpeg"]) || getimagesize($file["tmp_name"]) === false) {
    die("Можна завантажувати тільки зображення png, jpg, jpeg. <a href='index.html'>Назад</a>");
}

if ($file["size"] > 2 * 1024 * 1024) {
    die("Файл більший за 2 МБ. <a href='index.html'>Назад</a>");
}

if (!is_dir("uploads")) {
    mkdir("uploads");
}

if (file_exists("uploads/" . $name)) {
    echo "<p>Файл з таким ім'ям вже існує, ім'я буде змінено.</p>";
    $base = substr($name, 0, strrpos($name, "."));
    $name = $base . "_" . date("Ymd_His") . "_" . rand(100, 999) . "." . $ext;
}

if (move_uploaded_file($file["tmp_name"], "uploads/" . $name)) {
    echo "<h2>Файл завантажено</h2>";
    echo "<p>Ім'я: " . htmlspecialchars($name) . "</p>";
    echo "<p>Тип: " . mime_content_type("uploads/" . $name) . "</p>";
    echo "<p>Розмір: " . round($file["size"] / 1024, 2) . " КБ</p>";
    echo "<a href='uploads/" . rawurlencode($name) . "' download>Скачати файл</a><br>";
} else {
    echo "Не вдалося зберегти файл<br>";
}

echo "<a href='index.html'>Назад</a>";
