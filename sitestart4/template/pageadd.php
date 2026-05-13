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
    <body><h1><?= RESULT; ?></h1>
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Создание страницы</h1>
        <div style="" class="widthformaddpage">
            <div style="width: 100%;">
      
    
    <form action="" method="POST" class="form">

  <div class="container">
    <input type="hidden"  name="action" value = "classes/Page/add" required>
    <label for="uname"><b>Название страницы</b></label>
    <input type="text" name="name" required>

    <label for="uname"><b>Заголовок</b></label>
    <input type="text" name="title" required>
    <label for="uname"><b>Ключевые слова</b></label>
    <input type="text" name="keywords" required>
    <label for="uname"><b>Описание</b></label>
    <input type="text" name="description" required>
    <label for="uname"><b>Меню 1</b></label>
    <select name="menu1" class="form-select" aria-label="Default select example">
        <option value="null">Меню не выбрано</option> 
        <?php          
            foreach(RESULT2 AS $key => $items) {
                echo "<option value='".$items['name']."'>".$items['name']."</option>";   
            }
        ?>
    </select><br>
<!--    <label for="uname"><b>Меню 2</b></label><br>
    <select name="menu2" class="form-select" aria-label="Default select example">
        <option value="null">Меню не выбрано</option> 
        <?php          
            foreach(RESULT2 AS $key => $items) {
                echo "<option value='".$items['name']."'>".$items['name']."</option>";   
            }
        ?>
    </select><br> -->
    <label for="uname"><b>Категория</b></label><br>
    <select name="cat" class="form-select" aria-label="Default select example">
        <option value="null">Категория не выбрана</option> 
        <?php          
            foreach(RESULT3 AS $key => $items) {
                echo "<option value='".$items['name']."'>".$items['name']."</option>";   
            }
        ?>
    </select>
    <br>
    <div class="form-check">
          <input name="main" class="form-check-input" type="checkbox" value="y" id="locationMenuLeft">
          <label class="form-check-label" for="flexCheckDefault">Сделать главной</label>
    </div> 
    <br>
    <label for="uname"><b>Текст</b></label>
    <textarea name="text" required></textarea>
    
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
