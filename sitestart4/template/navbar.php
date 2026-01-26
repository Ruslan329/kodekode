<div class="row">
  <div style="background-color: red;" class="col-12">    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Навбар</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Переключатель навигации">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php
                foreach(RESULT3 AS $first_key22 => $arr22) {
    if($arr22['category'] == 'null'){
        echo "<li class='nav-item'>
          <a class='nav-link' href='#'>".$arr22['title']."</a>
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

    echo  "<li><a class='dropdown-item' href='#'>".$arr2['title']."</a></li>";

    }
}



       echo "</ul></li>";

            }

}

?>

      </ul>
    </div>
  </div>
</nav>
  

  
  
  </div>
  <div style="background-color: blue; height: 100%; "class="col-1">.col-1
      

  </div>
  <div style="background-color: green; height: 100%; " class="col-10">.col-8</div>
  <div style="background-color: blue;  height: 100%; " class="col-1">.col-1</div>
  <div style="background-color: red; height: 56px" class="col-12">.col-12</div>
</div>







   <?php
echo "<pre >";


print_r(RESULT3);
echo "<pre>";
?>


