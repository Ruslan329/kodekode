<?php

namespace classes;
use \PDO;

class Editor extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   

  }
  public function insert($data){

  
    echo 123123123123;


    $this->pageData = $data['pageData'];
    $param = "INSERT INTO Pages (text) VALUES ('$this->pageData') WHERE id='43'";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Страница успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;} 
  }  
 
  
}
        