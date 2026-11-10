<?php
require_once('./classes/Category.php');
require_once('./classes/BaseRepository.php');

class CategoryRepository extends BaseRepository {
    public function add($dataArray) {
        $this->lastid++;
        $dataArray['id'] = $this->lastid;
        $cat = new Category($dataArray);
        array_push($this->list, $cat);
    }
    
    public function displayAll() {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData();
        }
    }
    
    function loadFromCSV($file) {
        if (!file_exists($file)) return;
        $fileHandle = fopen($file, "r");
        
        // Видалення BOM, якщо він є
        $bom = fread($fileHandle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($fileHandle);
        }
        
        while (!feof($fileHandle)) {
            $csvdata = fgetcsv($fileHandle, null, ';');
            if ($csvdata && count($csvdata) >= 2) {
                $cat = new Category([
                    'id' => $csvdata[0], 
                    'name' => $csvdata[1]
                ]);
                array_push($this->list, $cat);
                $this->lastid = max($this->lastid, intval($csvdata[0]));
            }
        }
        fclose($fileHandle);
    }
}
?>