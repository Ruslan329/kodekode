<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="template/css/style.css">   
        <link rel="stylesheet" href="template/css/styleUpload.css"> 
        <script type="text/javascript" src="jquery/jquery-3.7.1.min.js"></script> 
        <script type="text/javascript" src="js/js.js"></script>
     
    </head>
    <body><h1><?php  echo RESULT;
    ?></h1>
        
          <div class="container-fluid" style=" padding: 0px;">   
    <div class="row " style="text-align: right; margin: 0px;  ">
  
                   <div class="col-xxl-12 col-sm-12  navbar-dark bg-primary" style='  position: fixed;  height: 61px; '>    
            <?php require_once"superuserNavbar.php"?>
        </div> 
    
    <br><br>
    
        
        <div style=" text-align: center;">
        <div style=" text-align: left; display: inline-block;">
        <h1 style="text-align: center;">Аккаунт</h1>
        <div style="max-width: 400px; ">
        <div style="width: 100%;">
              
         

            
                  
    
    
            
            
            
            
        <div  class="form">

            <div class="container" style="">
          <h5><?php echo $result['login']."<br>" ?></h5>    
            
 
          
          
          
          
          <form>    <div id="buttonBlock">
                <div class="buttonImageUploadLogoElement" style="text-align: center;" id="uploadImage">
                      Логотип сайта </div>
                    <div class='buttonImageUploadLogoElement' style='text-align: center;' id='delitImage'>
                      Удалить фото</div>
              </div>
              
        <?php
        $path = 'i/avatar_'.$_SESSION['user'].'.jpeg';     
        if(!file_exists($path)){           
        ?>    
<input type="hidden" id="fileReal" name="fileReal" value = "false">  
        
        <?php
        }
        elseif(file_exists($path)){
        ?>              
<input type="hidden" id="fileReal" name="fileReal" value = "i/avatar_<?php echo $_SESSION['user']; ?>">  
        <?php
        }
        ?>
              
              
              
                <!-- <div class='buttonImageUploadLogoElement' style='text-align: center;' id='delitImage'>
                      Удалить фото</div>-->
     <input type="hidden" id="action" name="action" value = 'classes/imageUpload/upload'>     
     <input type="hidden" id="ajax" name="ajax" value='ajax'>            
     <h2 id="fileInput"><input  type='file' style='opacity: 0; position: absolute; margin-top: -53px;' id='image' name='file' /></h2>
                
     <div class='res'></div>
     <div class='delite'></div>        
          
      </form> 
          
          
          
          
          
          
            
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/Account/updName'>
                <input type="hidden"  name="date" value="<?php echo $result['datetime']; ?>">    
                <input type="hidden"  name="typeactivit" value="<?php echo $result['typeactivit']; ?>">    
                <input type="hidden"  name="phone" value="<?php echo $result['phone']; ?>">    
                <input type="hidden"  name="surname" value="<?php echo $result['surname']; ?>">    
                <input type="hidden"  name="fathername" value="<?php echo $result['fathername']; ?>">    
                <input type="hidden"  name="pass" value="<?php echo $result['pass']; ?>">  
                <input type="hidden"  name="title" value="<?php echo $result['title']; ?>">    
                <input type="hidden"  name="email" value="<?php echo $result['email']; ?>">    
                <input type="hidden"  name="descr" value="<?php echo $result['descr']; ?>">   
                <label for="uname"><b>Имя</b></label>
	      	<input type="text" name="name" value="<?php echo $result['name']; ?>">
		<br>	     
                <button type="submit">Изменить имя</button>
	    </form>
        <?php
        
        ?>           
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/Account/updSurname'>  
                <input type="hidden"  name="date" value="<?php echo $result['datetime']; ?>">    
                <input type="hidden"  name="typeactivit" value="<?php echo $result['typeactivit']; ?>">    
                <input type="hidden"  name="phone" value="<?php echo $result['phone']; ?>">    
                <input type="hidden"  name="name" value="<?php echo $result['name']; ?>">    
                <input type="hidden"  name="fathername" value="<?php echo $result['fathername']; ?>">    
                <input type="hidden"  name="pass" value="<?php echo $result['pass']; ?>">  
                <input type="hidden"  name="title" value="<?php echo $result['title']; ?>">    
                <input type="hidden"  name="email" value="<?php echo $result['email']; ?>">  
                <input type="hidden"  name="descr" value="<?php echo $result['descr']; ?>">  
                <label for="uname"><b>Фамилия</b></label>
	      	<input type="text" name="surname" value="<?php echo $result['surname']; ?>">
		<br>
	        <button type="submit">Изменить фамилию</button>
	    </form>
            <br>
        <?php
        
        ?>           
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/Account/updFathername'> 
                <input type="hidden"  name="date" value="<?php echo $result['datetime']; ?>">    
                <input type="hidden"  name="typeactivit" value="<?php echo $result['typeactivit']; ?>">    
                <input type="hidden"  name="phone" value="<?php echo $result['phone']; ?>">    
                <input type="hidden"  name="name" value="<?php echo $result['name']; ?>">    
                <input type="hidden"  name="surname" value="<?php echo $result['surname']; ?>">    
                <input type="hidden"  name="pass" value="<?php echo $result['pass']; ?>">  
                <input type="hidden"  name="title" value="<?php echo $result['title']; ?>">    
                <input type="hidden"  name="email" value="<?php echo $result['email']; ?>">  
                <input type="hidden"  name="descr" value="<?php echo $result['descr']; ?>">  
                <label for="uname"><b>Отчество</b></label>
	      	<input type="text" name="fathername" value="<?php echo $result['fathername']; ?>">
		<br>
	        <button type="submit">Изменить отчество</button>
	    </form>
            <br>
        <?php
        
        ?> 
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/Account/updPass'>
                <input type="hidden"  name="date" value="<?php echo $result['datetime']; ?>">    
                <input type="hidden"  name="typeactivit" value="<?php echo $result['typeactivit']; ?>">    
                <input type="hidden"  name="phone" value="<?php echo $result['phone']; ?>">    
                <input type="hidden"  name="name" value="<?php echo $result['name']; ?>">    
                <input type="hidden"  name="surname" value="<?php echo $result['surname']; ?>">    
                <input type="hidden"  name="fathername" value="<?php echo $result['fathername']; ?>">  
                <input type="hidden"  name="title" value="<?php echo $result['title']; ?>">    
                <input type="hidden"  name="email" value="<?php echo $result['email']; ?>">
                <input type="hidden"  name="descr" value="<?php echo $result['descr']; ?>">  

                <label for="uname"><b>Старый пароль</b></label>
	         	<input type="password" name="ppass">
                <br>              
                <label for="uname"><b>Новый пароль</b></label>
	         	<input type="password" name="npass">
		        <br>
                <label for="uname"><b>Повтор нового пароля</b></label>
	         	<input type="password" name="repeatnpass">
		        <br>
	            <button type="submit">Изменить пароль</button>
	    </form>
        <br>
        <?php
             
        echo "<br>";  
        
        $path = 'i/avatar_'.$_SESSION['user'].'.jpeg';
        
        if(!file_exists($path)){           
        ?>    
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/imageUpload/upload'>     
	      	<input type="file" name="file">
		<br>
	        <button type="submit">Загрузить аватар</button>         
	    </form>
            <br>
        
        <?php
        }
        elseif(file_exists($path)){
        ?>        
            <img src="i/avatar_<?php echo $_SESSION['user']; ?>.jpeg" alt="avatar">          
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/imageUpload/delete'>
	        <button type="submit">Удалить аватар</button>
	    </form>
            <br>
        <?php
        }
        ?> 
            <form method="post" enctype="multipart/form-data">
                <input type="hidden"  name="action" value = 'classes/Account/descr'>
                <input type="hidden"  name="date" value="<?php echo $result['datetime']; ?>">    
                <input type="hidden"  name="typeactivit" value="<?php echo $result['typeactivit']; ?>">    
                <input type="hidden"  name="phone" value="<?php echo $result['phone']; ?>">    
                <input type="hidden"  name="name" value="<?php echo $result['name']; ?>">    
                <input type="hidden"  name="surname" value="<?php echo $result['surname']; ?>">    
                <input type="hidden"  name="fathername" value="<?php echo $result['fathername']; ?>">
                <input type="hidden"  name="pass" value="<?php echo $result['pass']; ?>">  
                <input type="hidden"  name="title" value="<?php echo $result['title']; ?>">    
                <input type="hidden"  name="email" value="<?php echo $result['email']; ?>">  
                 
                <label for="uname"><b>Описание</b></label>
                <textarea rows="10" cols="45" name="descr" style="width: 365px"><?php echo $result['descr']; ?></textarea>
                
                <?php 
                if(empty($result['descr'])){ 
                ?> 
                    <button type="submit">Добавить описание</button>
                <?php                 
                } 
                elseif(!empty($result['descr'])){ 
                ?> 
                    <button type="submit">Изменить описание</button>
                <?php  
                }               
                ?>   
        </div>
   </div>

    </div>   
   </div>

      </div>

  
        <?php
        // put your code here
        ?>
        </div>
        </div>
        </div>
        
        
                        <script type="text/javascript" src="jquery/jquery-3.7.1.min.js"></script> 
            <script type="text/javascript" src="js/js.js"></script>
    </body>
</html>
