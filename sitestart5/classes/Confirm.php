<?php

namespace classes;
use \PDO;

class Confirm extends DB{

  public $db, $addcat, $delcat, $idcat, $loginAdmin, $passwordAdmin, $resu;

  public function  __construct() {
    $this->db = parent:: __construct();   
  }

  public function confirmPage(){
    $param2 = "SELECT id, name, date, text, title, keywords, description, author, category, main, style, confirmStatus FROM `Pages` WHERE confirmStatus = 'nonVerifed' ";  
        try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   

                return $res2; 
         }
        catch(PDOException $e){
        echo $e."404";     
    }       
  }
  public function reroutePage($data){
   //   print_r($_POST);
$this->id = $data['id'];    
//echo '11111'.$this->id.'22222';
  
 echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/checkPage/admin/'.$this->id.'" >'; 
   // echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/login" >'; 
   // echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/checkAcc/admin/'.$this->id.'" >';  
 header('Location: http://'.HOSTNAME.'/checkPage/admin/'.$this->id.'');
    
  }

  public function checkPage($id){      
    $this->id = $id;
    $param = "SELECT id, name, date, text, title, keywords, description, author, category, main, style, confirmStatus FROM `Pages` WHERE id = '$this->id' ";  
        try{
            $sel = $this->db->query($param);
            $res = $sel->fetch(PDO::FETCH_ASSOC);
            return  $res;
         }
        catch(PDOException $e){
        echo $e."404";     
    }       
  }

  public function verifyPage($data){      
    $this->verifed = $data['verifed']; 
    $this->id = $data['id']; 
    $param = "UPDATE Pages  SET confirmStatus='$this->verifed' WHERE id = '$this->id' ";  
        try{
            $ex = $this->db->prepare($param);      
        $ex->execute(); 
           
         }
        catch(PDOException $e){
        echo $e."404";     
    }       
  }

  
   public function confirmAcc(){
    $param2 = "SELECT id,login,name,surname,fathername,phone,photo,typeactivit,title,pass,datetime,email,descr,confirmStatus FROM `Users` WHERE confirmStatus = 'nonVerifed' ";  
        try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   

                return $res2; 
         }
        catch(PDOException $e){
        echo $e."404";     
    }       
  }
    public function rerouteAcc($data){
        $this->id = $data['id'];      
        
        echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/checkAcc/admin/'.$this->id.'" >';       
        header('Location: http://'.HOSTNAME.'/checkAcc/admin/'.$this->id.'');
    }
    public function checkAcc($id){      
        $this->id = $id;
        $param = "SELECT id, login, name, surname, fathername, phone, photo, typeactivit, title, pass, datetime, email, descr, confirmStatus FROM `Users` WHERE id = '$this->id' ";  
            try{
                $sel = $this->db->query($param);
                $res = $sel->fetch(PDO::FETCH_ASSOC);
                return  $res;
            }
            catch(PDOException $e){
                echo $e."404";     
            }       
    }
     public function verifyAcc($data){      
        $this->verifed = $data['verifed']; 
        $this->id = $data['id']; 
        $this->login1 = $data['login1']; 
        $this->login = substr($this->login1, 0, -1);
        

        $param1 = "DELETE FROM `Users` WHERE login='$this->login'";    
        try{
            $sel1 = $this->db->query($param1);
        }catch(PDOException $e1){ return " 404"; }       
        
        
        $param = "UPDATE Users SET login='$this->login', confirmStatus='$this->verifed' WHERE id = '$this->id' ";  
        try{
            $ex = $this->db->prepare($param);      
        $ex->execute(); 
           
         }
        catch(PDOException $e){
        echo $e."404";     
    }  
     }
     public function checkConn($id){      
        $this->id = $id;
         $param3 = "SELECT login FROM `Users` WHERE id = '$this->id' ";  
        try{
        $sel3 = $this->db->query($param3);
        $res3 = $sel3->fetch(PDO::FETCH_ASSOC);
       
      
        $result = $res3['login'];
       
        $res3 = substr($result, 0, -1);
        echo $res3;
         }
      catch(PDOException $e3){echo $e3."404";}
        
        
        $param2 = "SELECT id, name, date, text, title, keywords, description, author, category, main, style, confirmStatus FROM `Pages` WHERE confirmStatus = 'nonVerifed' AND author = '$res3'";  
        try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   

                return $res2; 
         }
        catch(PDOException $e){
        echo $e."404";     
    }      
    }
    //---------------------------------------------------------------------------------
    public function selectAll(){      
        $param2 = "SELECT id, login FROM `Users` WHERE confirmStatus = 'verifed'";  
        try{
     
             $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   

                return $res2; 
        }
      catch(PDOException $e3){echo $e3."404";}   
    }
    public function rerouteAllAccs($data){
        $this->id = $data['id'];      
        echo '<meta  http-equiv="refresh" content="0;http://'.HOSTNAME.'/Acc/admin/'.$this->id.'" >';        
    }
    public function selectPages($id){      
        $this->id = $id;
        $param3 = "SELECT login FROM `Users` WHERE id = '$this->id' ";  
        try{
        $sel3 = $this->db->query($param3);
        $res3 = $sel3->fetch(PDO::FETCH_ASSOC);
       
      
        $res3['login'];
       
  
         }catch(PDOException $e){
        echo $e."404";     
        }
        $author = $res3['login'];
        $param2 = "SELECT id, name, date, text, title, keywords, description, author, category, main, style, confirmStatus FROM `Pages` WHERE author = '$author' AND confirmStatus = 'verifed'";  
        try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   
                return $res2; 
        }
        catch(PDOException $e){
        echo $e."404";     
        }       
  }
    
}