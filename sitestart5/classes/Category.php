<?php 
namespace classes;
use \PDO;

class Category extends DB{
    public $db;

    public function  __construct() {
        $this->db = parent:: __construct();   
    }

    public function add($data){
    $this->name = $data['name'];
    $param = "INSERT INTO catigories (name, author) VALUES ('$this->name', '$_SESSION[user]')";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Категория успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;}   
    }   
    
    public function selectCat(){   
    $param = "SELECT id, name, author FROM `catigories` WHERE author='$_SESSION[user]'";  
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
}

