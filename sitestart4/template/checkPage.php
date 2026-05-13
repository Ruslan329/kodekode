<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css"> 
      <link rel="stylesheet" href="/template/css/style.css">  
      <link rel="stylesheet" href="/template/css/pageadd.css">  
    </head>
    <body>
       <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Ожидает подтверждения</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
        <?php
        echo "<h5>";
        echo "id ---- ".RESULT2['id']."<br>";
        echo "name ---- ".RESULT2['name']."<br>";
        echo "date ---- ".RESULT2['date']."<br>";
        echo "text ---- ".RESULT2['text']."<br>";
        echo "title ---- ".RESULT2['title']."<br>";
        echo "keywords ---- ".RESULT2['keywords']."<br>";
        echo "descr ---- ".RESULT2['description']."<br>";
        echo "author ---- ".RESULT2['author']."<br>";
        echo "category ---- ".RESULT2['category']."<br>";
        echo "main ---- ".RESULT2['main']."<br>";
        echo "style ---- ".RESULT2['style']."<br>";
        echo "confirmStatus ---- ".RESULT2['confirmStatus']."<br>";
        echo "</h5>";
      // echo "<pre>";
       // print_r(RESULT2);
        
        ?>
        
        
        
        
        
          <form action="" method="POST" class="form">

  <div class="container">
    <input type="hidden"  name="action" value = "classes/Confirm/verifyPage" required>
          <input name="verifed" class="form-check-input" type="checkbox" value="verifed" id="locationMenuLeft">
          <input name="id" class="form-check-input" type="hidden" value="<?php echo RESULT2['id'];?>" id="locationMenuLeft">
          <label class="form-check-label" for="flexCheckDefault">соответствует правилам</label>
          <button type="submit">Подтвердить</button>
  </div>
</form> 
        
        
        
    </body>
</html>
