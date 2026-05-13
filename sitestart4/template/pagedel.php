
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">


<script src="bootstrap/js/bootstrap.bundle.min.js"></script> 

<link rel="stylesheet" href="template/css/style.css">  
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> 
<link rel="stylesheet" href="template/css/pageadd.css">

    <meta name="keywords" content="ключевые слова через запятую">
    <meta name="description" content="описание страницы">  
</head>
    <body style="margin: 0px; padding: 0px;">
        
<div class="container-fluid">

<?php  

//print_r(RESULT3);
foreach(RESULT2 as $key => $items){
    echo " <div class=' delcenter'>
            <div class=''>    
                ".$items['name']."
            </div>
            ";
    if($items['confirmStatus'] == 'nonVerifed'){echo 'Проверка'.'<br>';}
    else{echo 'Проверено'.'<br>';}
    echo"
            <a class='floatLeftDel' href='pageup/".$_SESSION['user']."/".$items['id']."'>Изменить</a>

            <div class='floatLeftDel'>     
                /
            </div>
            <form method='POST' class='floatLeftDel'>
                <input type='hidden' name='id' value='".$items['id']."'>  
                <input type='hidden'  name='action' value = 'classes/Page/del' required>
                <button type='submit'>Удалить</button>
            </form>
    
        </div>";
    
} 




        ?>
<!--                <form method='POST' class='floatLeftDel' action=''>
                <input type='hidden' name='id' value='".$items['id']."'>  
                <input type='hidden'  name='action' value = 'classes/Page/selectOne' required>
                <button type='submit'>Изменить</button>
            </form>-->
</div>
    </body>
</html>


