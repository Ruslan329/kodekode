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
    <body><h1><?PHP ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Отправка письма в потдержку</h1>
        <div style="" class="widthformaddpage">
        <div style="width: 100%;">
                <?php
                //print_r(RESULT2);
    
//                foreach(RESULT2 as $key => $items){
//                    if($items['status'] == "UserUnread" ){
//                            $_SESSION['UNREAD'] = "TRUE";
//                        }
//                }
//                    echo 111;
            //      echo 118;
          //    print_r(RESULT2);
          //    
          //    
//   ПУСТО             echo "<pre>"."RESULT";
//   ПУСТО             print_r(RESULT);
//   ПУСТО             echo "</pre>"."RESULT";
            echo "<pre>"."RESULT3";
            print_r(RESULT3);
            echo "</pre>"."RESULT3"."<br>";                
                
                
if( !empty(RESULT3)){
             
                
                
                   
                   
                   
                
foreach(RESULT3 as $i => $array1){             
 // если переменная инфо = true, то рядом с темой появляется значек процента. что то новое = true. нового нет = false 
    // процент работет как маркер "что то новое!"
    
    $strict = false; //КОД НЕ МОЙ!!!! Я ЕГО НЕ ПОНИМАЮ!!!!!
    foreach($array1 as $item) {     
        if(($strict ? $item === "UserUnread" : $item == "UserUnread") || (is_array($item) && in_array_r("UserUnread", $item, $strict))) {                                     
            $info = true;
        }
    }
    
    $array2[] = $array1['theme']   ; //ЭТО ВТОРОЙ МАССИВ ТОЛЬКО С ТЕМАМИ. НУЖЕН ДЛЯ ВЫВОДА ТЕМ БЕЗ ПОВТОРА         
}

                $array2 = array_unique($array2); //УДАЛЕНИЕ ПОВТОРОВ 
                foreach($array2 as $key => $items){    
                    
                            echo "        
                                <form action='' method='POST' style=''>
                                    <input type='hidden'  name='action' value = 'classes/Help/selectMessages' required>
                                    <input type='hidden'  name='theme' value = ".$items." required>
                                    <button type='submit'>".$items."</button>
                                </form>"; 
//                            foreach(RESULT3 as $i => $array2){             
//                                echo "<pre>"."array2";
//                                print_r($array2);
//                                echo "</pre>"."array2"."<br>";
//                            }
                            if($info === true ){echo '%';}           
                }
}                            
//--------------------------------------------------------------------------------------------------------------------------------------------------                
                if(isset(RESULT[0]['theme'])){   
                    foreach(RESULT as $key => $items){
                        
                    echo $items['text']."<br>";
                    echo $items['status']."<br>";
                    }
                   
                    echo "
                        <form action='' method='POST' class='form'>
                            <div class='container'>
                                <input type='hidden'  name='action' value = 'classes/Help/message' required>   
                                
                                <label for='theme'><b>Тема</b></label>
                                <h5>".RESULT[0]['theme']."</h5>
                                <input type='hidden'  name='theme' value = ".RESULT[0]['theme']." required>
    
                                <label for='text'><b>Текст</b></label>
                                <textarea name='text' required></textarea>   
                                <button type='submit'>Отправить</button>
                            </div>
                        </form>   ";
                }
                else{
                    echo "
                        <form action='' method='POST' class='form'>
                            <div class='container'>
                                <input type='hidden'  name='action' value = 'classes/Help/message' required>   
                                
                                <label for='theme'><b>Тема</b></label>
                                <input type='text' name='theme' required>
    
                                <label for='text'><b>Текст</b></label>
                                <textarea name='text' required></textarea>   
                                <button type='submit'>Отправить</button>
                            </div>
                        </form> 
                    ";                   
                }

                
               
                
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
