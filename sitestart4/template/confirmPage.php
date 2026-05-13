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
    <body><h1><?php ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Ожидает подтверждения</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      
    

    <?php
if(!empty(RESULT2)){
    foreach(RESULT2 AS $key => $items) {     
        echo "<form action='' method='POST' class=''>
              <input type='hidden'  name='action' value = 'classes/Confirm/reroutePage' required>";
        echo "<input type='hidden'  name='id' value = '".$items['id']."' required>";   
        echo "<button type='submit'>".$items['name']."</button>";   
        echo "</form>";
    }
}
    else{echo "<h4>".'Нет страниц ожидающий подтверждения'."</h4>";}
    
        ?>
    
 
  </div>

            </div>
        </div>
        </div>
       </div>
        
        
        
        
        

    </div>

        <?php
        
        echo "<pre>";
  print_r(RESULT2);
        ?>
    </body>
</html>
