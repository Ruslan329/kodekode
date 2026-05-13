<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> 
      <link rel="stylesheet" href="template/css/style.css">  
      <link rel="stylesheet" href="template/css/pageadd.css">  
    </head>
    <body><h1><?php print_r(RESULT[0]); ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Ответить на письмо</h1>
        <div style="" class="widthformaddpage">
        <div style="width: 100%;">
                <?php
               // print_r(RESULT2);
    
//                foreach(RESULT2 as $key => $items){
//                    if($items['status'] == "UserUnread" ){
//                            $_SESSION['UNREAD'] = "TRUE";
//                        }
//                }
//                
               if( !empty(RESULT2)){
             
                
                
                
                foreach(RESULT2 as $i => $array){
                    if("adminUnread" == $array['status']){
                        $info = "%";
                    }else{ $info = '';}
                    $array2[] = $array['theme'].$info;      
                      
                }
                $array2 = array_unique($array2);
                
                
                   foreach($array2 as $key => $items){
                        if("%" == substr($items, -1)  ){                   
                            unset($items);                       
                            echo '%';
                       }else{
                            echo "        
                                <form action='' method='POST' style=''>
                                    <input type='hidden'  name='action' value = 'classes/Reply/selectMessages' required>
                                    <input type='hidden'  name='theme' value = ".$items." required>
                                    <button type='submit'>".$items."</button>
                                </form>
                            "; 
                       }               

                   
                   
                }
               }
              
                
              
                
                if(isset(RESULT[0]['theme'])){   
                    foreach(RESULT as $key => $items){
                    
                    echo $items['login']."<br>";    
                    echo $items['text']."<br>";
                    echo $items['status']."<br><br>";
                    
                    }
                   
                    echo "
                        <form action='' method='POST' class='form'>
                            <div class='container'>
                                <input type='hidden'  name='action' value = 'classes/Reply/reply' required>   
                                
                                <label for='theme'><b>Тема</b></label>
                                <h5>".RESULT[0]['theme']."</h5>
                                <input type='hidden'  name='theme' value = ".RESULT[0]['theme']." required>
                                <input type='hidden'  name='login' value = ".RESULT[0]['login']." required>
                                <label for='text'><b>Текст</b></label>
                                <textarea name='text' required></textarea>   
                                <button type='submit'>Отправить</button>
                            </div>
                        </form>   ";
                }
//                else{
//                    echo "
//                        <form action='' method='POST' class='form'>
//                            <div class='container'>
//                                <input type='hidden'  name='action' value = 'classes/Help/message' required>   
//                                
//                                <label for='theme'><b>Тема</b></label>
//                                <input type='text' name='theme' required>
//    
//                                <label for='text'><b>Текст</b></label>
//                                <textarea name='text' required></textarea>   
//                                <button type='submit'>Отправить</button>
//                            </div>
//                        </form> 
//                    ";                   
//                }

                
               
                
//                
//                
                
                
                
                //                    if($_SESSION['items'])
//                    $_SESSION['items'] = $items['theme'];
                    
                   //print_r($items);
//                    foreach($items as $key => $value){
//                       if($items['theme']){}
//                    }
//                    $no_duplicates = array_intersect_key( $items , array_unique( array_map('serialize' , $items ) ) );
//                    print_r($no_duplicates);s
                
                
//                foreach(RESULT2 as $key => $items){
//                    echo "<a style='margin-left: 5px' href='/theme/".$items['id']."'>".$items['theme']."</a>";
//                }      
            ?>  


            
                           
            
            
        </div>
        </div>
        </div>
        </div>
    </body>
</html>
