  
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
       
        
          <nav class="navbar bg-body-tertiary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Offcanvas navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            
           <?php      
           

foreach(RESULT3 AS $first_key33 => $arr33) {
    
    if($arr33['main'] == 'y'){
      
        echo "<li class='nav-item'>
          <a class='nav-link active' aria-current='page' href='http://sitestart4/".$arr33['author']."/".$arr33['id']."'>Главная</a>
        </li>";
    }
               
    }

                foreach(RESULT3 AS $first_key22 => $arr22) {
    
    if($arr22['category'] == 'null'){
        echo "<li class='nav-item'>
          <a class='nav-link' href='http://sitestart4/".$arr22['author']."/".$arr22['id']."'>".$arr22['title']."</a>
        </li>";
    }
               
    }
 
 
         
        foreach(RESULT3 AS $first_key => $arr) {
          
     
            if(@!in_array($arr['category'], $membor)){              
                  $membor[] = $arr['category'];
                  
           
    
  


if($arr['category'] != 'null'){
echo "<li class='nav-item dropdown'>
<a class='nav-link dropdown-toggle' href='#' id='navbarDropdown' role='button' data-bs-toggle='dropdown' aria-expanded='false'>
".$arr['category']."
</a><ul class='dropdown-menu' aria-labelledby='navbarDropdown'>
        ";
}
foreach(RESULT3 AS $first_key => $arr2) {
    
    if($arr2['category'] == $arr['category'] && $arr2['category'] != 'null'){;

    echo  "<li><a class='dropdown-item' href='http://sitestart4/".$arr2['author']."/".$arr2['id']."'>".$arr2['title']."</a></li>";
    
    }          
}




       echo "</ul></li>";

            }     
       
            

}


?>
        </ul>
      
      </div>
    </div>
  </div>
</nav>
    
        
        
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>

  