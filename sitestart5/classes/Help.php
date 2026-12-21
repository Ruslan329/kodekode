<?php

namespace classes;
use \PDO;

class Help extends DB{

  public $db, $resu, $id, $res1;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }

  public function message($data){
    $this->theme = $data['theme'];
    $this->text = $data['text'];
    $this->date = date(DATE_RFC822);
//    if(isset($data['idtheme'])){
//       $this->idtheme = $data['idtheme'];         
//    }else{
//       $this->idtheme = time(); 
//    };
  //  $param = "INSERT INTO messages (login, theme, text, status, date, idtheme) VALUES ('$_SESSION[user]', '$this->theme', '$this->text', 'AdminUnread', '$this->date','$this->idtheme')";
     $param = "INSERT INTO messages (login, theme, text, status, date) VALUES ('$_SESSION[user]', '$this->theme', '$this->text', 'AdminUnread', '$this->date')";
   
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        $_SESSION['selected'] = 'N';
        return "Страница успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;}  
  }
  public function selectThemes(){
  //  $param = "SELECT id, theme, text, status, idtheme FROM messages WHERE login='$_SESSION[user]' ORDER BY id DESC";  
      $param = "SELECT id, theme, text, status FROM messages WHERE login='$_SESSION[user]' ORDER BY id DESC"; 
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

  
  
    public function selectNewMessage(){
    $param = "SELECT id, theme, status FROM messages  WHERE login='$_SESSION[user]' and status = 'UserUnread'";  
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
  

  public function returnTheme($id){
    return $id;
  }
  
  public function selectMessage($id){
    $this->id = $id;
    $param = "SELECT theme FROM messages  WHERE id='$this->id'";  
    try{    
        $sel = $this->db->query($param);
        $this->resu = $sel->fetch(PDO::FETCH_ASSOC);
        return $this->resu;
    }
    catch(PDOException $e){
        echo $e."404";
    }    
  }
  
  public function selectMessages($data){
    $this->theme = $data['theme'];
    $param2 = "UPDATE messages SET status='UserReaded' WHERE theme='$this->theme' AND login = '$_SESSION[user]' AND status='UserUnread'";  
    try{    
        $ex = $this->db->prepare($param2);    $ex->execute(); 
    }
    catch(PDOException $e){
        echo $e."404";
    }    
    $param = "SELECT theme, text, status FROM messages  WHERE theme = '$this->theme' AND login = '$_SESSION[user]' ";  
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


