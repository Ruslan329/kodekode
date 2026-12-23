<br><br>
<form>           
<div id="buttonBlock">
                <div style='width: 100% ;  margin-top: -10px;' class="buttonImageUploadLogoElement" id="uploadImageEditor">
                      Добавить шапку сайта </div>
<!--                    <div style='width: 100% ;  margin-top: -10px;' class="buttonImageUploadLogoElement"  id='delitImageEditor'>
                      Удалить шапку сайта</div>-->
</div>
          <input type="hidden" id="fileRealEditor" name="fileReal" value = "false">                                   

           <?php
      $path = 'pageImages/avatar_'.$_SESSION['user'].'.jpeg';     
      if(!file_exists($path)){           
        ?>    
<input type="hidden" id="fileReal" name="fileReal" value = "false">         
        <?php
        }
       elseif(file_exists($path)){
        ?>              
<input type="hidden" id="fileReal" name="fileReal" value = "pageImages/avatar_<?php //echo $_SESSION['user']; ?>">  
        <?php
        }
        ?>
          

     <input type="hidden" id="actionEditor" name="action" value = 'vamlEditor/classes/imageUpload/upload'>     
     
     
     
     <input type="hidden" id="ajaxEditor" name="ajax" value='ajax'>            
     
     
     
     
     <h2 id="fileInputEditor"><input  type='file' style='opacity: 0; position: absolute; margin-top: -53px;' id='imageEditor' name='file' /></h2>   
     
     
     
     <div class='resEditor'>1111</div>
     
     
     
     <div class='delite'></div>          
  </form>
                
   

