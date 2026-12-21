<?php

namespace classes;
use \PDO;

class Reply extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }
       
   public function selectThemes(){   
    $param = "SELECT * FROM `messages` WHERE status='AdminUnread'";  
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
//    $this->theme = str_replace('_', ' ', $this->theme);
 // echo "$$$".$this->theme;
    $param = "SELECT * FROM messages  WHERE theme= '$this->theme'";  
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
        return "Письмо успешно отправлено!";
    }
    catch(PDOException $e){echo "Error".$e;}  
  }
  
  
  
   public function reading($data){
    $this->theme = $data['theme'];
    $this->read = $data['read'];
    $this->login = $data['login'];
//    if($this->read == 'readed'){
//        
//        
//    $this->theme1 = str_replace('_', ' ', $this->theme);
    $param = "UPDATE messages SET status = 'AdminReaded' WHERE theme='$this->theme' AND login='$this->login' AND status='AdminUnread'";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 

        return "Тема прочитана!";
    }
    catch(PDOException $e){echo "Error".$e;}  
    
    
//    }
  }
  
  
  
  
    
}