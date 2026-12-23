<?php

$obj = new \classes\Help();
    $res = $obj->selectThemes();
    define("RESULT3", $res);   
    if(!empty(RESULT3)){
        foreach(RESULT3 as $i => $array2){              
            $statuses[] = $array2['status']; 
        }
        if (in_array("UserUnread", $statuses)) {
            define("RESULTNOTIF", "<p style='color: red;'>Пришел ответ от администратора.</p>" );
        }else{define("RESULTNOTIF", " " );} 
    }else{define("RESULTNOTIF", " " );}