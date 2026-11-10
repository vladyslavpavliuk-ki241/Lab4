<?php
abstract class BaseRepository {
    protected $list;
    protected $lastid;
    
    public abstract function loadFromCSV($file);
    
    public function __construct() {
        $this->list = [];
        $this->lastid = 0;
    }
    
    public abstract function add($dataArray);
    
    public function findById($id) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $id) {
                return $this->list[$i]->getAsArray();
            }
        }
        return null;
    }
    
    function getDataAsJSON() {
        $dataArray = [];
        for ($i = 0; $i < count($this->list); $i++) {
            array_push($dataArray, $this->list[$i]->getAsArray());
        }
        return json_encode($dataArray, JSON_UNESCAPED_UNICODE);
    }
    
    public function updateById($dataArray) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $dataArray['id']) {
                $this->list[$i]->updateData($dataArray);
                break;
            }
        }
    }
    
    public function getDataAsJSONById($id) {
        $data = $this->findById($id);
        if ($data === null) return "null";
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    
    public function deleteById($id) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $id) {
                array_splice($this->list, $i, 1);
                break;
            }
        }
    }
    
    function saveToCSV($file) {
        $fileHandle = fopen($file, "w");
        foreach ($this->list as $entity) {
            // Записуємо властивості, розділені крапкою з комою
            fputcsv($fileHandle, array_values($entity->getAsArray()), ';', '"', '');
        }
        fclose($fileHandle);
    }
}
?>