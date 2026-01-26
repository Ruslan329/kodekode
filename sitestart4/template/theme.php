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
        <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css"> 
      <link rel="stylesheet" href="/template/css/style.css">  
      <link rel="stylesheet" href="/template/css/pageadd.css">  
    </head>
    <body><h1><?= RESULT; ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Отправка письма в потдержку</h1>
        <div style="" class="widthformaddpage">
        <div style="width: 100%;">
            <?php 
foreach($res3 AS $first_key => $array) {
    foreach($array AS $key => $value){
        echo $value."<br>";
    }
}
?>
<form action="" method="POST" class="form">
  <div class="container">
    <input type="hidden"  name="action" value = "classes/Help/message" required>
    
    <label for="theme"><b>Тема</b></label>
    <input type="hidden" name="theme" value="  <?php echo $theme['theme'];?>  " required>
    <h5><?php echo $theme['theme'];?></h5>
    <label for="text"><b>Текст</b></label>
    <textarea name="text" required></textarea>
    
    <button type="submit">Отправить</button>
  </div>
</form> 

        </div>
        </div>
        </div>
        </div>
    </body>
</html>
