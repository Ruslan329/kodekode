<?php

namespace classes;
use \PDO;

class Login extends DB{

  public $db, $pass, $login, $resu;
//------------------------------------------------- 
  public function  __construct() {
    $this->db = parent:: __construct();   
  }
//-------------------------------------------------  
  public function log($data){
    $this->pass = $data['password'];
    $this->login = $data['login'];
    
    $param = "SELECT hidden FROM `users`WHERE login = '$this->login'";          
 		try{
$sel = $this->db->query($param);
        $this->resu = $sel->fetch(PDO::FETCH_ASSOC);
      

 
}catch(PDOException $e){ return "err"; }   

 if($this->resu['hidden'] != 'y'){  
    
     
     
     
    

    $param1 = "SELECT id FROM Users WHERE login = '$this->login' AND pass = '$this->pass' ";
    $selONE = $this->db->query($param1);
        $this->resu1= $selONE->fetch(PDO::FETCH_ASSOC);
        
    if(!empty($this->resu1)){
        
       
        
      $_SESSION['user'] = $this->login;
      $_SESSION['pass'] = $this->pass;
      if(isset( $_SESSION['user'])){
          echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/tools" >';  
      }     
    }
    if(empty($this->resu1)){
       return "Неверный пароль или логин!";
    }
    
    
    
}
else{echo 'Аккаунт удален.';}




  }

}



