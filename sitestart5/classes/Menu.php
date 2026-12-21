<?php

namespace classes;
use \PDO;

class Menu extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }

  public function add($data){   
    $this->name = $data['name'];
    $this->location = $data['location'];
    $param = "INSERT INTO Menu (name, location, author, categories, pages) VALUES ('$this->name $this->location', '$this->location', '$_SESSION[user]', ' ', ' ')";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Меню успешно создано!";
    }
    catch(PDOException $e){echo "Error".$e;}   
  }
  
  public function selectMenu(){   
    $param = "SELECT id, name, categories, pages FROM `Menu` WHERE author='$_SESSION[user]'";  
    try{
        $sel = $this->db->query($param);
        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
        {
            $this->resu[] = $resu;
        }    
        return $this->resu;       
    }
    catch(PDOException $e){
        echo $e."404";
    }  
  }
  
//  public function locationMenu(){   
//    $param = "SELECT id, name, location FROM `Menu` WHERE author='$_SESSION[user]'";  
//    try{
//        $sel = $this->db->query($param);
//        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
//        {
//            $this->resu[] = $resu;
//        }  
//         
//
//        return $this->resu;       
//     
//    }
//    catch(PDOException $e){
//        echo $e."404";
//    }  
//  }
//  
  
  
}






  