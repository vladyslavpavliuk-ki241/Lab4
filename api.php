<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require_once('./classes/CategoryRepository.php');
require_once('./classes/ConstructRepository.php');

if (isset($_GET['entity'])) {
    if ($_GET['entity'] == 'categories') {
        $catRepo = new CategoryRepository();
        $catRepo->loadFromCSV('./data/categories.csv');
        
        if (isset($_GET['id'])) {
            $result = $catRepo->getDataAsJSONById($_GET['id']);
            if ($result == "null") {
                http_response_code(404);
                echo '{"error":"Not found"}';
            } else {
                echo $result;
            }
        } else {
            echo $catRepo->getDataAsJSON();
        }
        
    } else if ($_GET['entity'] == 'constructs') {
        $constructRepo = new ConstructRepository();
        $constructRepo->loadFromCSV('./data/constructs.csv');
        
        if (isset($_GET['id'])) {
            $result = $constructRepo->getDataAsJSONById($_GET['id']);
            if ($result == "null") {
                http_response_code(404);
                echo '{"error":"Not found"}';
            } else {
                echo $result;
            }
        } else {
            echo $constructRepo->getDataAsJSON();
        }
    } else {
        http_response_code(400);
        echo '{"error":"No such entity"}';
    }
} else {
    http_response_code(400);
    echo '{"error":"Entity is required"}';
}
?>