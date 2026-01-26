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
    $this->menu1 = $data['menu1'];
    $this->menu2 = $data['menu2'];
    $param = "INSERT INTO catigories (name, menu1, menu2, pages, author) VALUES ('$this->name', '$this->menu1', '$this->menu2', 'null', '$_SESSION[user]')";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Категория успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;}   
    }   
    
    public function selectCat(){   
    $param = "SELECT id, name, menu1, menu2, pages, author FROM `catigories` WHERE author='$_SESSION[user]'";  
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

