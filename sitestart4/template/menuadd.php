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
      <script type="text/javascript" src="jquery/jquery-3.7.1.min.js"></script> 
        <script type="text/javascript" src="js/js.js"></script>
    </head>
    <body><h1><?= RESULT; ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Создание меню</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      
    <form action="" method="POST" class="form">

  <div class="container">
    <input type="hidden"  name="action" value = "classes/menu/add" required>
    <label for="uname"><b>Название меню</b></label>
    <input type="text" name="name" required>
    <label for="uname"><b>Положение меню:</b></label><br>  
    <div class="form-check">
    <input name="location" class="form-check-input" type="checkbox" value="top" id="locationMenuTop">
    <label class="form-check-label" for="flexCheckDefault">Сверху</label>
    </div>
    <div class="form-check">
    <input name="location" class="form-check-input" type="checkbox" value="right" id="locationMenuLeft">
    <label class="form-check-label" for="flexCheckDefault">Справо</label>
    </div>  
    <button type="submit">Создать</button>
  </div>
        
</form> 
            </div>
        </div>
        </div>
       </div>
        
        
        
        
        

    </div>

        <?php
  
        ?>
    </body>
</html>
