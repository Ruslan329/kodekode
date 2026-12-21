<?php

namespace classes;
use \PDO;

class Settings extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   

  }

  public function set($data){

    $this->location = $data['location'];
    $param2 = "UPDATE pages SET style='$this->location' WHERE author='$_SESSION[user]'";
    try{    
        $sel2 = $this->db->query($param2);  
        return $this->location;
    }
    catch(PDOException $e1){echo "Error".$e1;} 
    
  }   
  public function style($author){
   // $author = RESULT2['author'];
    $param = "SELECT style FROM pages WHERE author='$author'";  
    try{    
        $sel = $this->db->query($param);
        $res = $sel->fetch(PDO::FETCH_ASSOC);
        
        
        return $res;
      
    }
    catch(PDOException $e){
        echo $e."404";
    }  
  }  
   
  
  
   
}
        