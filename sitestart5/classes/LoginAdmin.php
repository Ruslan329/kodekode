<?php

namespace classes;


class LoginAdmin extends DB{

  public $db, $passAdmin, $loginAdmin;
//------------------------------------------------- 
  public function  __construct() {
    $this->db = parent:: __construct();   
  }
//-------------------------------------------------  
  public function log($data){
    $this->passAdmin = $data['password'];
    $this->loginAdmin = $data['login'];   
    $count = $this->db->query("SELECT COUNT(id) FROM `loginadministrator` WHERE login = '$this->loginAdmin' AND pass = '$this->passAdmin' ")->fetchColumn();
    if($count == true){
      $_SESSION['Admin'] = $this->loginAdmin;
      $_SESSION['passAdmin'] = $this->passAdmin;
      if(isset( $_SESSION['Admin'])){
          echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/toolsAdmin" >';
      }     
    }else{  
      return "!";       
    }  
  }

}



