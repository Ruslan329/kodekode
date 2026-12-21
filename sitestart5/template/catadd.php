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
      
    </head>
    <body>
        <div class="row " style="text-align: right; margin: 0px;  "> 
        
            
            
                    <div class="col-xxl-12 col-sm-12  navbar-dark bg-primary" style='  position: fixed;  height: 61px; '>    
            <?php require_once"superuserNavbar.php"?>
        </div> 
           
         <div class="col" style="">
        
          <br><br><br>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 class="h1"style="text-align: center;">Создание категории</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      
    
    <form action="" method="POST" class="form">

  <div class="container">
    <input type="hidden"  name="action" value = "classes/Category/add" required>
    <label for="uname"><b>Название категории</b></label>
    <input type="text" name="name" required>
    
    <button style="width: 100%; height:50px" class="btn btn-primary" type="submit">Создать</button>
  </div>
</form> 
            </div>
        </div>
        </div>
       </div>
        
        
        
        
        

    </div>
</div>
        <?php
  
        ?>
    </body>
</html>
