<?php
header("Content-Type: text/html; charset=UTF-8");

$cacheFile = "cache/report.html";
$start = microtime(true);

if (isset($_GET["clear"]) && file_exists($cacheFile)) {
    unlink($cacheFile);
}

if (file_exists($cacheFile) && time() - filemtime($cacheFile) < 600) {
    echo "<p><b>Взято з кешу за " . round(microtime(true) - $start, 3) . " с</b></p>";
    echo file_get_contents($cacheFile);
    exit;
}

$names = ["Іван", "Олена", "Петро", "Марія", "Андрій"];

$html = "<meta charset='UTF-8'><h2>Звіт</h2>";
$html .= "<p>Створено: " . date("d.m.Y H:i:s") . "</p>";
$html .= "<p><a href='generate-report.php?clear=1'>Очистити кеш</a></p>";
$html .= "<table border='1'><tr><th>№</th><th>Ім'я</th><th>Сума</th><th>Дата</th></tr>";

for ($i = 1; $i <= 25; $i++) {
    $name = $names[array_rand($names)];
    $sum = rand(100, 1000);
    $date = date("d.m.Y", time() - rand(0, 365) * 86400);
    $html .= "<tr><td>$i</td><td>$name</td><td>$sum</td><td>$date</td></tr>";
}
$html .= "</table>";

if (!is_dir("cache")) {
    mkdir("cache");
}
file_put_contents($cacheFile, $html);

echo "<p><b>Згенеровано заново за " . round(microtime(true) - $start, 3) . " с</b></p>";
echo $html;
