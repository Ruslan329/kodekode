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
//    $param = "SELECT id, theme FROM messages WHERE login='$_SESSION[user]' ORDER BY id DESC";  
//    try{
//        $sel = $this->db->query($param);
//        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
//        {
//            $this->resu[] = $resu;
//        }    
//        return $this->resu;       
//    }
//    catch(PDOException $e){
//        echo $e."404";
//    }
    

    $param = "SELECT id, theme, status FROM messages  WHERE login='$_SESSION[user]' ORDER BY id DESC";  
    try{    
        $sel = $this->db->query($param);
        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
        {
            $this->resu[] = $resu;
        }    
        
        
        
        
         
        
        
        
//        $val1 = array( 111, 222);
//        $val2 = array( 111, 333);
//        $val3 = array( 111, 444);
//        $val4 = array( 222, 222);
//        $val5 = array( 222, 333);
//        $val6 = array( 333, 222);
//        $arr1 = array( $val1, $val2, $val3, $val4, $val5, $val6);
        
        
   
        return $this->resu;
     
    }
    catch(PDOException $e){
        echo $e."404";
    }   
  }
  
  
//   public function super_unique($array){
//        $resu = array_map("unserialize", array_unique(array_map("serialize", $array)));
//        foreach ($resu as $key => $value)
//        {
//            if ( is_array($value) )
//            {
//              
//                
//                
//                
//                
//                $resu[$key] = $this->super_unique($value);
//            }
//        }
//        return $resu;       
//    }
  
    
    
    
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
    $param = "SELECT theme, text, status FROM messages  WHERE theme = '$this->theme' AND login = '$_SESSION[user]' ";  
    try{    
        $sel = $this->db->query($param);
        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
        {
            $this->resu[] = $resu;
        }   
        echo 222222222222;
        $_SESSION['selected'] = 'Y';
        return $this->resu;  
    }
    catch(PDOException $e){
        echo $e."404";
    }   
    
    
  }

  

}


