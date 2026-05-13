<?php

namespace classes;
use \PDO;

class Page extends DB{

  public $db;

  public function  __construct() {
    $this->db = parent:: __construct();   

  }
  public function menu($menu, $category,  $loginAuthor){
   $param2 = "SELECT id, title, author, category, main FROM `Pages` WHERE author = '$loginAuthor' AND confirmStatus = 'verifed'";  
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
 
  public function selectPages(){
    $param = "SELECT id, name, date, text, title, keywords, description, author, category, menu1, main, confirmStatus FROM `Pages`";  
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
  
  public function add($data){
    $this->name = $data['name'];
    $this->date = date(DATE_RFC822);
    $this->text = $data['text'];
    $this->title = $data['title'];
    $this->keywords = $data['keywords'];
    $this->description = $data['description'];
    $this->cat = $data['cat'];
    $this->menu1 = $data['menu1'];
    $this->main = $data['main'];
    
    //   если новая главная
    //-----------------------------------------------------------------------------------\\
    if($this->main == 'y'){         
            //        удаление у из старой главной
    $param2 = "UPDATE Pages SET main='n' WHERE author='$_SESSION[user]' AND main='y'";
    try{    
        $sel2 = $this->db->query($param2);  
    }
    catch(PDOException $e1){echo "Error".$e1;} 
            // добавление новой
    $param = "INSERT INTO Pages (name, date, text, title, keywords, description, author, category, menu1, main, style, confirmStatus) VALUES ('$this->name', '$this->date', '$this->text', '$this->title', '$this->keywords', '$this->description', '$_SESSION[user]', '$this->cat', '$this->menu1', '$this->main', 'specialist', 'nonVerifed')";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Страница успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;}         
    //-----------------------------------------------------------------------------------//
    
    
    
    //   если обычная
    //-----------------------------------------------------------------------------------\\
    }else{
        
    $param = "INSERT INTO Pages (name, date, text, title, keywords, description, author, category, menu1, main, confirmStatus) VALUES ('$this->name', '$this->date', '$this->text', '$this->title', '$this->keywords', '$this->description', '$_SESSION[user]', '$this->cat', '$this->menu1', '$this->main', 'specialist', 'nonVerifed' )";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Страница успешно создана!";
    }
    catch(PDOException $e){echo "Error".$e;} 
    
    }  
    //-----------------------------------------------------------------------------------//
  }  
  
  public function del($data){
    $this->id = $data['id'];
    $param = "DELETE FROM Pages WHERE id='$this->id'";
    try{       
        $ex = $this->db->prepare($param);      
        $ex->execute(); 
        return "Страница успешно Удалена!";
    }
    catch(PDOException $e){echo "Error".$e;}      
          
  } 
  
  public function selectOne($id){
    $this->id = $id;
    $param = "SELECT id, name, date, text, title, keywords, description, author, category, menu1, main FROM `Pages` WHERE id='$this->id'";  
    try{    
        $sel = $this->db->query($param);
        $res = $sel->fetch(PDO::FETCH_ASSOC);
        return  $res;
       
      
    }
    catch(PDOException $e){
        echo $e."404";
    }      
  }  

   
  public function update($data){
    $this->id = $data['id'];
    $this->name = $data['name'];
    $this->text = $data['text'];
    $this->title = $data['title'];
    $this->keywords = $data['keywords'];
    $this->description = $data['description'];   
    $param = "UPDATE `pages` SET name='$this->name', text='$this->text', title='$this->title', keywords='$this->keywiords', description='$this->description' WHERE id='$this->id'";  
    try{
        $sel = $this->db->query($param);
    }catch(PDOException $e){
        echo $e."404";
    }
  }  
  /*
   public function menu($menu, $category,  $loginAuthor){
   $param2 = "SELECT id, title, category FROM `Pages` WHERE author = '$loginAuthor' ";  
         try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;     
        }   
  foreach($res2 as $i => $array){         
               $cat[] = $array['category'];                           
                }
                $category = array_unique($cat);             
                  foreach($category as $i => $arra){ 
 foreach($res2 as $i => $array22){ 
 if( $arra == $array22['category']){
if (@in_array($arra, $session)) { 
                   if($arra <> "null"){
                 $elementArrayCategory =  "fals";
                   }
              }else{
              $elementArrayCategory =  $arra;    
              }
     $session[] = $arra;
     $resultic[] = [ "category" =>$elementArrayCategory, [
    "title" => $array22['title']           
        ]];  
 }}}
                return $resultic; 
         }
        catch(PDOException $e){
        echo $e."404";     
  }
 } 
  public function menu($menu, $category,  $loginAuthor){

        $param = "SELECT id, title FROM `Pages` WHERE author = '$loginAuthor' and category = 'null'";  
         try{
        $sel = $this->db->query($param);
        while($resu = $sel->fetch(PDO::FETCH_ASSOC))
        {
            $res[] = $resu;
        }        
         }
        catch(PDOException $e){
        echo $e."404";        
  }
   $param2 = "SELECT DISTINCT category FROM `Pages` WHERE author = '$loginAuthor' and category != 'null' ";  
         try{
        $sel2 = $this->db->query($param2);
        while($resu2 = $sel2->fetch(PDO::FETCH_ASSOC))
        {          
            $res2[] = $resu2;
         $cat = $resu2['category'];
            
                    $param3 = "SELECT id, title, category FROM `Pages` WHERE author = '$loginAuthor' and category = '$cat'";  

        $sel3 = $this->db->query($param3);
        while($resu3 = $sel3->fetch(PDO::FETCH_ASSOC))
        {
            $res2[] = $resu3;
        }   
        }    
         return $res2;
         }
        catch(PDOException $e){
        echo $e."404";     
  }
 }  
   */
}
        