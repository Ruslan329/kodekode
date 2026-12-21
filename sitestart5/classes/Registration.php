<?php

namespace classes;


class Registration extends DB{

    
    
  public $repeatPassword,$login,$name,$surname,$fathername,$phone,$photo,$typeactivit,$title,$pass,$datetime;
//------------------------------------------------- 
  public function  __construct() {
      
 
      $this->db = parent:: __construct();   
  }
//-------------------------------------------------  
  public function registr($data){
    $this->datetime = date('d.m.Y H:i:s');  
    $this->typeactivit = $data['typeactivit'];
    $this->phone = $data['phone'];
    $this->name = $data['name'];
    $this->surname = $data['surname'];
    $this->fathername = $data['fathername'];
    $this->pass = $data['pass'];
    $this->login = $data['login'];
    $this->title = $data['title'];   
    $this->repeatPassword = $data['repeatPass'];
    $this->email = $data['email'];
    return $this->validate();    
  }    
//------------------------------------------------- 
  private function validate(){
    //Проверка кол-ва введенных символов
    $count = $this->db->query("SELECT COUNT(id) FROM `Users` WHERE email= '$this->email'")->fetchColumn();
    if($count == false){                   
    if($this->pass == $this->repeatPassword){
      $lenLogin = strlen($this->login);
      $lenPass = strlen($this->pass);
      //Проверка на совпадение паролей
      if($lenLogin <= 20 && $lenLogin >=6){
        if($lenPass <= 20 && $lenPass >=6){
          //Проверка на существование аккаунта    
            $count = $this->db->query("SELECT COUNT(id) FROM `Users` WHERE login= '$this->login'")->fetchColumn();
            if($count == false){
                $this->dbReg();         
            }else{  
                return "Логин занят!";       
            }  
        }else{
            return "Пароль не корректный!";
        }      
      }else{
          return "Логин не корректный!";
      }
    }else{
        return "Пароли не совпадают! Попробуйте еще раз.";
    } 
    }else{
        return "Эта эл. почта уже привязана!";
    }
    //сделать проверку на разнообразие символов используя pregmatch     
  } 
  
//------------------------------------------------- 
  public function dbReg(){

    //запрос на создание аккаунта
 //   $param = "INSERT INTO Users (login,timepayment,settings,marker,name,surname,fathername,phone,photo,pasportphoto,inn,ogrn,oge,typeactivit,status,pass,datetime') VALUES ('$this->login','','','$this->marker','$this->name','$this->surname','$this->fathername','$this->phone','','','','','','$this->typeactivit','','$this->pass','$this->datetime')";
 $param = "INSERT INTO Users (login,name,surname,fathername,phone,photo,typeactivit,title,pass,datetime,email,descr,confirmStatus) VALUES ('$this->login','$this->name','$this->surname','$this->fathername','$this->phone','$this->photo','$this->typeactivit','$this->title','$this->pass','$this->datetime','$this->email',' ','verifed', 'n')";

 
//  $param = "INSERT INTO Users (login) VALUES ('$this->login')";
      try{
          
      $ex = $this->db->prepare($param);      
      $ex->execute();
      $count = $ex->rowCount();	    
      if(0 === $count){}
      elseif(1 ===$count){  
        $_SESSION['user'] = $this->login; 
        $_SESSION['pass'] = $this->pass;
        $this->loged();
      }
      
    }
    catch(PDOException $e){  echo "Error".$e;}  
  }
//------------------------------------------------- 
  public function loged(){
    if(isset( $_SESSION['user'])){
        echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/tools" >';
      //header('Location: http://sitestart/loged');
    }
    else{
         echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/registration" >';
    //  header('Location: http://sitestart/registration');
    }
  }
//------------------------------------------------- 
}
