<?php

namespace classes;
use \PDO;

class AccountActions extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }
 public function delAcc(){  
    //$this->login = $data['login'];


            
            
          $_SESSION['deleteacc'] =  rand(1000000, 100000000); // от миллиона до 100 миллионов
          echo $_SESSION['deleteacc'];
          
          mail($this->email, "Подтверждение удаления аккаунта", "Здравствуйте, ".$_SESSION['user'].", подтвердите удаление вашего аккаунта".
                  "<form action='http://".HOSTNAME."/deleteacc' method='POST'>"
                  ."<input name='code' type='hidden' value='".$_SESSION['deleteacc']."'>"
                  ."<button>Подтверждаю</button><form>"
                  , "From: sender@example.com\r\n");
          return $_SESSION['deleteacc']." Письмо-подтверждение было прислано вам на вашу эл. почту почту!";      
  }
  
   public function recoverAcc($data){  
    $this->login = $data['login'];
    $this->pass = $data['pass'];
     $param1 = "SELECT id FROM Users WHERE login = '$this->login' AND pass = '$this->pass' ";
    $selONE = $this->db->query($param1);
        $this->resu1= $selONE->fetch(PDO::FETCH_ASSOC);
        
    if(!empty($this->resu1)){
        
                $param2 = "UPDATE `Users` SET hidden = 'n' WHERE login='$this->login'";  
                try{
                    $sel2 = $this->db->query($param2);
                }catch(PDOException $e2){
                echo $e2."404";
                }
                $param3 = "UPDATE `pages` SET confirmStatus = 'verifed' WHERE author='$this->login'";  
                try{
                    $sel3 = $this->db->query($param3);
                }catch(PDOException $e3){
                echo $e3."404";
                }
                
                
        echo 'аккаунт восстановлен';    
    }
    if(empty($this->resu1)){
       return "Неверный пароль или логин!";
    }
    
  }
  
  public function verifyMailDeleteAcc($code){
    //echo "11".$data['updatePass'];
    $this->code = $code;

    if($_SESSION['deleteacc'] ==  $this->code){
        if(isset($_SESSION['user']) && !empty($_SESSION['user'])){
            if(isset($_SESSION['pass']) && !empty($_SESSION['pass'])){
                  mail($this->email, "Вы можете восстановить ваш аккаунт, нажав на кнопку ниже.".
                  "<form action='http://".HOSTNAME."/recoveracc' method='POST'>"
                  ."<button>Восстановить</button><form>"
                  , "From: sender@example.com\r\n");
                echo "ОК";                
                $param = "UPDATE `Users` SET hidden = 'y' WHERE login='$_SESSION[user]'";  
                try{
                    $sel = $this->db->query($param);
                }catch(PDOException $e){
                echo $e."404";
                }
                $param1 = "UPDATE `pages` SET confirmStatus = 'nonVerifed' WHERE author='$_SESSION[user]'";  
                try{
                    $sel1 = $this->db->query($param1);
                }catch(PDOException $e1){
                echo $e1."404";
                }
            }
        }
    }
  }
  
  public function recoverPassMail($data){  
$this->login = $data['login'];

     

    $param1 = "SELECT email FROM Users WHERE login = '$this->login'";
    $selONE = $this->db->query($param1);
        $this->email= $selONE->fetch(PDO::FETCH_ASSOC);
        
    if(!empty($this->email)){
           $_SESSION['user'] = $this->login;

         mail($this->email['email'], "Восстановление пароля", "Здравствуйте, ".$this->login.", вы запросили восстановление пароля".
                  "<form action='http://".HOSTNAME."/recoverPass' method='POST'>"
                  ."<button>Далее</button><form>"
                  , "From: sender@example.com\r\n");
          return " Письмо-подтверждение было прислано вам на вашу эл. почту почту!"; 
        
    }
    if(empty($this->email)){
       return "assddfsdf ".$this->email."Неверный логин или аккаунта не существует!";
    }
 
  }
  
  public function verifyRecoverPass($data){
    $this->newpass = $data['newpass']; 
    $this->repeatpass = $data['repeatpass']; 
    if(isset($_SESSION['user'])){
      if($this->newpass == $this->repeatpass){
            $param = "UPDATE `Users` SET pass = '$this->newpass' WHERE login='$_SESSION[user]'";  
            try{
                $sel = $this->db->query($param);
            }catch(PDOException $e){
                echo $e."404";
            }
      }
      
    }else{echo".";}
  }
  
  
  
  

}
        