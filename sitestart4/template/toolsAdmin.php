<?php 
if(!isset($_SESSION['Admin'])){
    echo '<meta  http-equiv="refresh" content="0;http://sitestart4/loginAdmin" >';
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="template/css/style.css">   
    </head>
    <body><h1></h1>
                  

        
        
        
        
        
        
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;"></h1>
        <div style="max-width: 400px; ">
        <div style="width: 100%;">
      <h1>VAML</h1>
        <div action="" method="POST"  class="form">

            <div class="container" style="text-align: center;">
           <ul class="nav flex-column">
  <li class="nav-item">
      <a href="/confirmPage" class="btn btn-primary" style="margin-bottom: 4px; width: 100%; padding: 20px;" role="button">ПОДТВЕРДИТЬ СТРАНИЦУ</a>
  </li>
  <li class="nav-item">
      <a href="/confirmAcc" class="btn btn-primary" style="margin-bottom: 4px; width: 100%; padding: 20px;" role="button">ПОДТВЕРДИТЬ АККАУНТ</a>
  </li>
  <li class="nav-item">
      <a href="/allAccs" class="btn btn-primary" style="margin-bottom: 4px; width: 100%; padding: 20px;" role="button">ВСЕ ПОЛЬЗОВАТЕЛИ</a>
  </li>
  <li class="nav-item">
      <a href="/reply" class="btn btn-primary" style="margin-bottom: 4px; width: 100%; padding: 20px;" role="button">ОТВЕТЫ ТЕХПОТДЕРЖКИ</a>
  </li>
<a href="sitestart/account">hr</a>
</ul>


            
        </div>

            </div>
        </div>
    </div>
   
        
        

        <?php
        // put your code here
        ?>
    </body>
</html>
