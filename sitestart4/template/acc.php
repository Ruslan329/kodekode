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
        <h1 style="text-align: center;">Пользователь</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
        <?php
        echo "<h5>";
        echo "id ---- ".RESULT2['id']."<br>";
        echo "login ---- ".RESULT2['login']."<br>";
        echo "name ---- ".RESULT2['name']."<br>";
        echo "surnname ---- ".RESULT2['surnname']."<br>";
        echo "fathername ---- ".RESULT2['fathername']."<br>";
        echo "phone ---- ".RESULT2['phone']."<br>";
        echo "photo ---- ".RESULT2['photo']."<br>";
        echo "typeactivit ---- ".RESULT2['typeactivit']."<br>";
        echo "title ---- ".RESULT2['title']."<br>";
        echo "pass ---- ".RESULT2['pass']."<br>";
        echo "datetime ---- ".RESULT2['datetime']."<br>";
        echo "email ---- ".RESULT2['email']."<br>";
        echo "descr ---- ".RESULT2['descr']."<br>";
        echo "confirmStatus ---- ".RESULT2['confirmStatus']."<br>";
        echo "</h5>";

//if(!empty(RESULT3)){foreach(RESULT3 AS $key => $items) {     
//      echo " <form action='' method='POST' class=''>
//    <input type='hidden'  name='action' value = 'classes/Confirm/reroutePage' required>";
//                echo "<input type='hidden'  name='id' value = '".$items['id']."' required>";   
//                echo "<button type='submit'>".$items['name']."</button>";   
//                echo "   </form>";
//    }}else{echo "<h4>".'Нет страниц, ожидающих подтверждения'."</h4>";}
// 
    
if(!empty(RESULT3)){
    foreach(RESULT3 AS $key => $items) {     
        echo "<a href='sitestart4/".$items['author'].$items['id']."'>".$items['name']."</a><br>";
//        echo "<input type='hidden'  name='id' value = '".$items['id']."' required>";   
//        echo "<button type='submit'>".$items['name']."</button>";   
//        echo "</form>";
    }
}
else{echo "<h4>".'У пользователя нет страниц'."</h4>";}
        ?>
        
        
        
        
     
    </body>
</html>
