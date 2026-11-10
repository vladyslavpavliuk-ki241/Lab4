<?php
require_once('./classes/BaseEntity.php');

class Construct extends BaseEntity {
    private $name;
    private $syntax;
    private $categoryId;
    
    public function __construct($dataArray) {
        $this->id = intval($dataArray['id']);
        $this->name =$dataArray['name'];
        $this->syntax =$dataArray['syntax'];
        $this->categoryId = intval($dataArray['categoryId']);
    }
    
    public function getAsArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'syntax' => $this->syntax,
            'categoryId' => $this->categoryId
        ];
    }
    
    public function displayData($categoryRepository) {
        $categoryData =$categoryRepository->findById($this->categoryId);$catName = $categoryData ? $categoryData['name'] : 'Невідомо';
        echo "{$this->id}. <b>{$this->name}</b>. <i>Синтаксис: `{$this->syntax}`</i>, Категорія: {$catName}</br>";
    }
    
    public function updateData($dataArray) {
        if(isset($dataArray['name'])) $this->name =$dataArray['name'];
        if(isset($dataArray['syntax'])) $this->syntax =$dataArray['syntax'];
        if(isset($dataArray['categoryId'])) $this->categoryId = intval($dataArray['categoryId']);
    }
}
?>