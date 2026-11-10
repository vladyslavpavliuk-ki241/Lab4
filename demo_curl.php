<?php
$url = "http://localhost/lab4/api.php?entity=constructs";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

$headers = array();
$headers[] = "Accept: application/json";
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'CURL Error: ' . curl_error($ch);
    exit;
}
curl_close($ch);

$data = json_decode($result, true);

echo "<h2>Конструкції C++ (отримано через PHP cURL)</h2>";
if ($data && !isset($data['error'])) {
    for ($i = 0; $i < count($data); $i++) {
        echo "{$data[$i]['id']}. {$data[$i]['name']} - <code>{$data[$i]['syntax']}</code> (Категорія ID: {$data[$i]['categoryId']}) </br>";
    }
} else {
    echo "Дані не знайдено або помилка API.";
}
?>