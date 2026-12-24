<?php
header("Content-Type: text/html; charset=UTF-8");
echo "Hello, World!"; 
echo "<br>";         

echo "<h3>Змінні</h3>";
$name = "Іван";     
$age = 19;          
$height = 1.82;    
$isStudent = true; 

echo $name . "<br>";
echo $age . "<br>";
echo $height . "<br>";
echo $isStudent . "<br>";

var_dump($name);      
echo "<br>";
var_dump($age);
echo "<br>";
var_dump($height);
echo "<br>";
var_dump($isStudent);

echo "<h3>Конкатенація</h3>";
$first = "Вивчаю ";
$second = "PHP";
$result = $first . $second; 
echo $result;

echo "<h3>Парне чи непарне</h3>";
$number = 7;
if ($number % 2 == 0) {
    echo "Число $number парне";
} else {
    echo "Число $number непарне";
}

echo "<h3>Цикл for</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<h3>Цикл while</h3>";
$i = 10;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}

echo "<h3>Масив студента</h3>";
$student = [
    "Ім'я" => "Іван",
    "Прізвище" => "Петренко",
    "Вік" => 19,
    "Спеціальність" => "Комп'ютерні науки"
];
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}

$student["Середній бал"] = 85.5;
echo "<h3>Оновлений масив</h3>";
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}
