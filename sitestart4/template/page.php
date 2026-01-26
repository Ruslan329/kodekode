<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="description" content="<?php echo RESULT2['description']?>">
        <meta name="keywords" content="<?php echo RESULT2['keywords']?>">
        <meta name="author" content="<?php echo RESULT2['author']?>">	
        <title><?php echo RESULT2['title']?></title>
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="template/css/style.css">  
        <link rel="stylesheet" href="template/css/pageadd.css">  
        <script type="text/javascript" src="jquery/jquery-3.7.1.min.js"></script> 
        <script type="text/javascript" src="js/js.js"></script>
    </head>
    <body>
        <?php
        
        echo "<h1>".RESULT2['title']."</h1>";
        echo RESULT2['text']."<hr>";
        
        
//        foreach(RESULT3 AS $key => $items) {
//                echo $items['title'].", ";
//        }
        echo '<pre>';
        
     echo '<pre>';
     print_r(RESULT3);
        

        ?>
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>
