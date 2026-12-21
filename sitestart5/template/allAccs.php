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
            <div class="row " style="text-align: right; margin: 0px;  "> 
           <div class="col-xxl-6 col-sm-3  navbar-dark bg-primary" style='  position: fixed;  height: 61px;  opacity: 75%'>   
                    <div class="container-fluid"  style=""> 
           <nav class="navbar navbar-expand-lg navbar-dark bg-primary" style="position: fixed; height: 61px;   width: 200px;   ">
           <div class="container-fluid">    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
<li class='nav-item'>
    <a class='nav-link active' style=" " aria-current='page' href='http://sitestart4/toolsAdmin'>Инструменты&nbsp;админа</a>
        </li>      
<li class='nav-item'>
    <a class='nav-link' style="text-align: right; margin: 0px;" aria-current='page' href='http://sitestart4/confirmPage'>Подтвердить&nbsp;страницу</a>
        </li>
<li class='nav-item' >
    <a class='nav-link' aria-current='page' style="text-align: right; margin: 0px;" href='http://sitestart4/confirmAcc'>Подтвердить&nbsp;аккаунт</a>
</li>       
<li class='nav-item' >
    <a class='nav-link' aria-current='page' style="text-align: right; margin: 0px;" href='http://sitestart4/allAccs'>Все&nbsp;аккаунты</a>
</li>
<li class='nav-item' >
    <a class='nav-link' aria-current='page' style="text-align: right; margin: 0px;" href='http://sitestart4/reply'>Ответы&nbsp;тех.&nbsp;поддержки</a>
</li>                     
      </ul>
     </div>
           </div>
           </nav>  
           </div>   
        </div>        
    <div class="fake col-xxl-6 col-sm-9 navbar-dark bg-primary" style="
         justify-content: right; 
float: right;
right: 0px;
         position: fixed; 
height: 61px; 
    display: flex;
    align-items: center;
    opacity: 75%
    
    ">           
            <span class="navbar-brand mb-0 h1" style=" " >&nbsp;&nbsp;&nbsp;<a class='logo' style="text-decoration: none; color: whitesmoke;" href="">Sitestart</a></span>   
    </div>           
         <div class="col" style=""> 
          <br><br><br>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Все пользователи</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      
    

    <?php

    foreach(RESULT2 AS $key => $items) {     
      echo " <form action='' method='POST' class=''>
    <input type='hidden'  name='action' value = 'classes/Confirm/rerouteAllAccs' required>";
                echo "<input type='hidden'  name='id' value = '".$items['id']."' required>";   
                echo "<button type='submit'>".$items['login']."</button>";   
                echo "   </form>";
    }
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
