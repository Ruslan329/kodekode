

<?php    
//require $_SERVER['DOCUMENT_ROOT'] . '/Globals.php';

if(TEMPLATE['style'] == 'master'){
    require_once 'master/master.php';
}
elseif(TEMPLATE['style'] == 'specialist'){
    require_once 'specialist/specialist.php';
}
?>


   <?php 
echo "<pre >";

//Globals::$pageAuthor = RESULT3[0]['author'];
print_r(RESULT3); 
//echo Globals::$pageAuthor;
?>