<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('./classes/CategoryRepository.php');
require_once('./classes/ConstructRepository.php');

echo "<h3>1. Читання категорій з CSV</h3>";
$catRepo = new CategoryRepository();
$catRepo->loadFromCSV('./data/categories.csv');
$catRepo->displayAll();

echo "<h3>2. Читання конструкцій з CSV</h3>";
$constructRepo = new ConstructRepository();
$constructRepo->loadFromCSV('./data/constructs.csv');
$constructRepo->displayAll($catRepo);

echo "<h3>3. Додавання нової конструкції та збереження в CSV</h3>";
$constructRepo->add([
    'name' => 'switch...case',
    'syntax' => 'switch(var) { case: break; }',
    'categoryId' => 3
]);
$constructRepo->displayAll($catRepo);
$constructRepo->saveToCSV('./data/constructs.csv'); // Зберігаємо назад у файл
echo "<p style='color:green'>Дані успішно збережено в data/constructs.csv!</p>";
?>