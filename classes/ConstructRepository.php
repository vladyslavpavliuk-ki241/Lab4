<?php
require_once('./classes/Construct.php');
require_once('./classes/BaseRepository.php');

class ConstructRepository extends BaseRepository {
    public function add($dataArray) {
        $this->lastid++;
        $dataArray['id'] = $this->lastid;
        $construct = new Construct($dataArray);
        array_push($this->list, $construct);
    }
    
    public function displayAll($categoryRepository) {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData($categoryRepository);
        }
    }
    
    function loadFromCSV($file) {
        if (!file_exists($file)) return;
        $fileHandle = fopen($file, "r");
        
        $bom = fread($fileHandle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($fileHandle);
        }
        
        while (!feof($fileHandle)) {
            $csvdata = fgetcsv($fileHandle, null, ';');
            if ($csvdata && count($csvdata) >= 4) {
                $construct = new Construct([
                    'id' => $csvdata[0], 
                    'name' => $csvdata[1],
                    'syntax' => $csvdata[2],
                    'categoryId' => $csvdata[3]
                ]);
                array_push($this->list, $construct);
                $this->lastid = max($this->lastid, intval($csvdata[0]));
            }
        }
        fclose($fileHandle);
    }
}
?>