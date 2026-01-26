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
        <h1 style="text-align: center;">Создание страницы</h1>
        <div style="" class="widthformaddpage">
        <div style="width: 100%;">
            
<form action="" method="POST" class="form">
  <div class="container">
    <input type="hidden"  name="action" value = "classes/Page/update" required>
    <input type="hidden" name="id" value=" <?php echo RESULT2['id'];?>" required>
    <label for="uname"><b>Название страницы</b></label>
    <input type="text" name="name" value=" <?php echo RESULT2['name'];?>" required>
    <label for="uname"><b>Заголовок</b></label>
    <input type="text" name="title" value=" <?php echo RESULT2['title'];?>" required>
    <label for="uname"><b>Ключевые слова</b></label>
    <input type="text" name="keywords" value=" <?php echo RESULT2['keywords'];?>" required>
    <label for="uname"><b>Описание</b></label>
    <textarea name="description" required><?php echo RESULT2['description'];?></textarea>
        <label for="uname"><b>Текст</b></label>
    <textarea name="text" required> <?php echo RESULT2['text'];?></textarea>
    <button type="submit">Создать</button>
  </div>
</form> 
            
        </div>
        </div>
        </div>
        </div>
    </body>
</html>
