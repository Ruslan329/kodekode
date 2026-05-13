<?php

namespace classes;
use \PDO;

class Reply extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }
       
   public function selectThemes(){   
    $param = "SELECT theme, text, status FROM `messages` ";  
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
    public function selectMessages($data){
    $this->theme = $data['theme'];
//    $param2 = "UPDATE messages SET status='readed' WHERE theme = '$this->theme' && login = '$_SESSION[user]' ";  
//    try{    
//        $ex = $this->db->prepare($param2);      
//        $ex->execute(); 
//        echo 1111111111;
//    }
//    catch(PDOException $e){
//        echo $e."404";
//    } 
//    
    $param = "SELECT login, theme, text, status FROM messages  WHERE theme = '$this->theme'";  
    try{    
        $sel = $this->db->query($param);
        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
        {
            $this->resu[] = $resu;
        }   
    
        $_SESSION['selected'] = 'Y';
        return $this->resu;  
    }
    catch(PDOException $e){
        echo $e."404";
    }   
    
    
  }
  public function reply($data){
    $this->user = $data['login']; 
    echo $data['login'];
    $this->theme = $data['theme'];
    $this->text = $data['text'];
    $this->date = date(DATE_RFC822);
    $param = "INSERT INTO messages (login, theme, text, status, date) VALUES ('$this->user', '$this->theme', '$this->text', 'UserUnread', '$this->date')";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        $_SESSION['selected'] = 'N';
        return "Страница успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;}  
  }
    
}