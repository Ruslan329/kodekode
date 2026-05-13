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
    <body><h1><?php ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Настройка стилей</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      

<div class="form">     
    
<form method="POST" >
  <div class="container">
    <label for="uname"><b>Стиль сайта:</b></label><br>  
    <input type="hidden"  name="action" value = "classes/Settings/set" required>
    <input name="location" type="hidden" value="master" required> 
   <button type="submit">Мастер</button>
  </div>      
</form> 
<form method="POST">
  <div class="container">
    <input type="hidden"  name="action" value = "classes/Settings/set" required>
    <input name="location" type="hidden" value="specialist" required> 
   <button type="submit">Специалист</button>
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
