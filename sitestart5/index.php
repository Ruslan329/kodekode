<?php
session_start();
spl_autoload_extensions('.php');
spl_autoload_register(); 
require_once 'settings/settings.php';
require_once 'settings/init.php';

//echo HOSTNAME;


require_once 'vamlchad/rout.php';
//if(isset($_POST['action'])){ echo "!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!"; exit();}

$obj = new Controller;

$result = $obj->result();
define("RESULT", $result);
//print_r(RESULT);
if(isset($_POST['ajax'])){ echo RESULT; exit; }
//$obj1 = new vamlEditor\classes\imageUpload();

//print_r($_POST);

//
//echo $_SESSION['user'];
//
//
//
//echo $_SESSION['pass'];
//echo $_SESSION['updatepass'];
//print_r($_POST);

router\Router::route('/pageup', function(){  
require_once 'marker.php';
  print_r(RESULT);
    require_once 'template/pageup.php';  
});







  
router\Router::route('/test', function(){
    require_once 'template/test.php';
});
router\Router::route('/(\w+)/(\d+)', function($categories, $id){                                       

 $obj3 = new \classes\Page();   
 $obj4 = new \classes\Settings();

 $res2 = $obj3->selectOne($id);                                         
 define("RESULT2", $res2);                                             
 
 $res3 = $obj3->menu(RESULT2['menu'], RESULT2['category'], RESULT2['author']);
  define("RESULT3", $res3);                 

 $res4 = $obj4->style(RESULT2['author']);                                                      
  define("TEMPLATE", $res4);                                              

 require_once 'template/page.php';

// echo RESULT2['menu1']."@".RESULT2['menu2']."@".RESULT2['author'];
});

//
//router\Router::route('/(\d+)', function($id){
//    // sitestart4/page/123
//    
//    
//     $obj = new \classes\Page();
// $res = $obj->selectOne($id);
// define("RESULT2", $res);
// require_once 'template/page.php';
//});
  
  //  $obj = new \classes\Account();
 //   $resu = $obj->verifyMailUpdatePass();




router\Router::route('/updatepass', function(){  
   print_r($_POST);
//echo '/(\w+)/(\d+)'.$category.$id;
 
//    die();
       
    $obj = new \classes\Account();
    $resu = $obj->verifyMailUpdatePass($_POST['code'],$_POST['pass']);
    
});
router\Router::route('/deleteacc', function(){  
   print_r($_POST);
//echo '/(\w+)/(\d+)'.$category.$id;
 
//    die();
       
    $obj = new \classes\AccountActions();
    $resu = $obj->verifyMailDeleteAcc($_POST['code']);
    
});
router\Router::route('/deleteacc', function(){  
   print_r($_POST);
//echo '/(\w+)/(\d+)'.$category.$id;
 
//    die();
       
    $obj = new \classes\AccountActions();
    $resu = $obj->verifyMailDeleteAcc($_POST['code']);
    
});
router\Router::route('/recoveracc', function(){  
  require_once 'template/recoveracc.php';

});
router\Router::route('/recoverPass', function(){  
  require_once 'template/recoverPass.php';

});

// ниже пример использованияж пример!
router\Router::route('/', function(){
require_once 'template/main.php';
});
router\Router::route('/registration', function(){
    //classes/Registration/registr
    require_once 'template/registration.php';
});


router\Router::route('/login', function(){  
    require_once 'template/login.php';
});

router\Router::route('/loginAdmin', function(){  
    require_once 'template/loginAdmin.php';
});

router\Router::route('/emailtest', function(){  
    require_once 'emailTEST.php';
});

router\Router::route('/forgetPass', function(){  
    require_once 'template/forgetPass.php';
});


router\Router::route('/confirmPage', function(){  
    require_once 'verifyAdmin.php';
      $obj = new \classes\Confirm();
      
 $res = $obj->confirmPage();
 define("RESULT2", $res);

    require_once 'template/confirmPage.php';
});
router\Router::route('/confirmAcc', function(){  
    require_once 'verifyAdmin.php';
      $obj = new \classes\Confirm();
 $res = $obj->confirmAcc();
 define("RESULT2", $res);
    require_once 'template/confirmAcc.php';
});



router\Router::route('/checkPage/admin/(\d+)', function($id){  
    require_once 'verifyAdmin.php';
  echo $id;
    $obj = new \classes\Confirm();
    $res = $obj->checkPage($id);
    define("RESULT2", $res);
    require_once 'template/checkPage.php';
});
router\Router::route('/checkAcc/admin/(\d+)', function($id){  
    require_once 'verifyAdmin.php';
  echo $id;
    $obj = new \classes\Confirm();
    $res = $obj->checkAcc($id);
    $res2 = $obj->checkConn($id);
    define("RESULT2", $res);
    define("RESULT3", $res2);
    require_once 'template/checkAcc.php';
});

router\Router::route('/allAccs', function(){  
    require_once 'verifyAdmin.php';
    $obj = new \classes\Confirm();
    $res = $obj->selectAll();
      define("RESULT2", $res);
 
    require_once 'template/allAccs.php';
});
router\Router::route('/Acc/admin/(\d+)', function($id){  
    require_once 'verifyAdmin.php';
    $obj = new \classes\Confirm();
    $res = $obj->checkAcc($id);
    $res2 = $obj->selectPages($id);
    define("RESULT2", $res);
    define("RESULT3", $res2);
    require_once 'template/acc.php';
});

router\Router::route('/reply', function(){  
    require_once 'verifyAdmin.php';
    $obj = new \classes\Reply();
    $res = $obj->selectThemes();
    define("RESULT2", $res);
   
    require_once 'template/reply.php';
});



// router\Router::route('/admin', function(){
//     require_once 'template/admin.php';
// });
// router\Router::route('/adminPanel', function(){   
//     $obj = new \classes\sCategory;
//     $obj1 = new \classes\Admin();
//     $obj2 = new \classes\AdminPage();
//     $resu = $obj->cat();
//     $resu2 = $obj1->catId();
//     $resu3 = $obj->pageName();
//     $resu4 = $obj2->page();

//     define("RESULTCATEGORIES",    $resu);  
//     define("RESULTCATEGORIESID",    $resu2); 
//     define("RESULTPAGENAME",    $resu3);
//     define("RESULTAPAGEADMIN",    $resu3);
//     //print_r(RESULTAPAGEADMIN);
//     require_once 'template/panel.php';
// });

router\Router::route('/addpage', function(){
    require_once 'marker.php';
    require_once 'verifySupUser.php';
    $obj = new \classes\Menu();
    $resu = $obj->selectMenu();
    define("RESULT2", $resu);
    
    $obj2 = new \classes\Category();
    $resu2 = $obj2->selectCat();
    //print_r($resu2);
    define("RESULT4", $resu2);
    require_once 'template/pageadd.php';

});

router\Router::route('/addpageTest', function(){
    require_once 'marker.php';
    require_once 'verifySupUser.php';
    $obj = new \classes\Menu();
    $resu = $obj->selectMenu();
    define("RESULT2", $resu);
    echo 123123123123;
    $obj2 = new \classes\Category();
    $resu2 = $obj2->selectCat();
    //print_r($resu2);
    define("RESULT4", $resu2);
    require_once 'template/pageadd_test.php';
});

router\Router::route('/catadd', function(){
    require_once 'marker.php';
    require_once 'verifySupUser.php';
    $obj = new \classes\Menu();
    $resu = $obj->selectMenu();
        define("RESULT2", $resu);
    require_once 'template/catadd.php';
});
//router\Router::route('/menuadd', function(){
//    require_once 'verifySupUser.php';
//    require_once 'template/menuadd.php';
//});

router\Router::route('/help', function(){
    require_once 'verifySupUser.php';
   require_once 'marker.php';
   
    require_once 'template/help.php';
});


router\Router::route('/pagedel', function(){ 
    require_once 'marker.php';
    require_once 'verifySupUser.php';
 $obj = new \classes\Page();
 $res = $obj->selectPages();
 define("RESULT2", $res);

    require_once 'template/pagedel.php';  
});


router\Router::route('/test1', function(){
     $obj = new \classes\Page();
 $res = $obj->selectPages();
 define("RESULT2", $res);
    require_once 'template/test1.php';
});

router\Router::route('/style', function(){
    require_once 'marker.php';
   require_once 'verifySupUser.php';
    require_once 'template/settings.php';
});
// router\Router::route('/(\d+)', function($category){
//     echo $category." site/цифры";
// });
//---------------------------
router\Router::route('/pageup/'.$_SESSION['user'].'/(\d+)', function($id){  
    require_once 'marker.php';
    require_once 'verifySupUser.php';
//echo $id;
    $obj = new \classes\Page();
    $res = $obj->selectOne111($id);
    define("RESULT2", $res);
    require_once 'template/pageup.php';
});

//router\Router::route('/theme/(\S)', function($id){  
//    
//      echo "111";
//    $obj = new \classes\Help();
//    $res = $obj->returnTheme($id);
//    $id = $res;
//    $res1 = $obj->selectMessage($id);
//    $theme = $res1;
//    $res2 = $obj->selectMessages($theme['theme']);
//  //  echo $theme['theme']."<br>";
//
//    echo "111";
//
//    
//    print_r($res3)."<br><br>";
//    require_once 'template/theme.php';    
//});



router\Router::route('/tools', function(){  
    require_once 'verifySupUser.php';
    require_once 'marker.php';
    require_once 'template/tools.php';
});

router\Router::route('/toolsAdmin', function(){  
    require_once 'verifyAdmin.php';
 //   $obj = new \classes\Category;
 //   $obj1 = new \classes\Admin();
 //  $resu = $obj->cat();
 //  $resu2 = $obj1->catId();
  //  $resu3 = $obj->pageName();
 
    
//  define("RESULTCATEGORIES",    $resu);  
 //   define("RESULTCATEGORIESID",    $resu2); 
  //  define("RESULTPAGENAME",    $resu3);

    require_once 'template/toolsAdmin.php';
});
router\Router::route('/account', function(){
    require_once 'marker.php';
    require_once 'verifySupUser.php';
    $obj = new \classes\Account;
    $result = $obj->user();
    define("RESULT2",    $result);
    
    //print_r(RESULT2);
   // $obj = new \classes\Category;
 //   $obj1 = new \classes\Admin();
  // $resu = $obj->cat();
//   $resu2 = $obj1->catId();
  //  $resu3 = $obj->pageName();
 
    
  //define("RESULTCATEGORIES",    $resu);  
  // define("RESULTCATEGORIESID",    $resu2); 
 //   define("RESULTPAGENAME",    $resu3);

    
    require_once 'template/account.php';
});



//router\Router::route('/(\w+)/(\d+)', function($page, $id){  
    //echo $page.$id;
    //    ВЫВОД СТРАНИЦ
//    $obj = new \classes\Category;
//    $resu = $obj->cat();
//    $resu3 = $obj->pageName();     
//    define("RESULTCATEGORIES",    $resu);  
//    define("RESULTPAGENAME",    $resu3);
//
//    
//      $obj =  new classes\Page;
//  $result = $obj->id($id);
//  define("RESULTPAGE",    $result);
//  require_once 'template/Page.php';
//});



  
  
  
  





router\Router::execute($_SERVER['REQUEST_URI']);


?>

