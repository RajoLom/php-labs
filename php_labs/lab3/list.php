<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<meta charset="UTF-8">
<h2>Файли в папці uploads</h2>
<?php
$files = is_dir("uploads") ? array_diff(scandir("uploads"), [".", ".."]) : [];

if (count($files) == 0) {
    echo "Файлів немає";
}

foreach ($files as $file) {
    echo htmlspecialchars($file) . " - <a href='uploads/" . rawurlencode($file) . "' download>Скачати</a><br>";
}
?>
<p><a href="index.html">Назад</a></p>
