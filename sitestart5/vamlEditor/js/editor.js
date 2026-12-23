$(document).ready(function(){
$('#locationMenuTop').click(function(){
 $('#locationMenuLeft:checked').prop('checked', false);
});
        $('#locationMenuLeft').click(function(){
 $('#locationMenuTop:checked').prop('checked', false);
});
  
   
   
   // alert(jQuery.fn.jquery);
            //$('.img2').src = 'image.jpg?anti_cache=' + (new Date()).getTime();
        // var images = $('.img2').attr(src);
       // alert(";;;;");
      //  var img = images+".jpeg?anti_cache=" + Math.random();
      //  $('.img2').html("<div><img id ='i' class='' src='answer/classes/imageUpload/i/"+img+"?version=1234434343' /></div>");

//alert('test13123');
    
//$('#image').css('opacity',0);   
//$('#imageUploadBlock').css('display', 'block');
       ///////////////////////////////////
//$('#fileInput').html("<input  type='file' style='opacity: 0; position: absolute; margin-top: -53px;' id='image' name='file' />");




 var fileReal = $('#fileRealEditor').val();
if(fileReal != "false"){ 
        
var i = fileReal+".jpeg?anti_cache=" + Math.random();
var img  = "<img class='' src='"+i+"' />";
    
    
    
$('.resEditor').html(img).show();
$('#delitImageEditor').show();
//$('#uploadImageEditor').hide();
$('#fileInputEditor').hide();
}
else{
$('#delitImageEditor').hide();  
$('.resEditor').hide();

$('#uploadImageEditor').show();

}
//$('#buttonBlock').html("<div class='buttonImageUploadLogoElement' style='text-align: center;' id='uploadImage'>Логотип сайта</div>");
//$('$fileInput').html("<input  type='file' style='position: absolute; margin-top: -53px;' id='image' name='file' />");
    ////////////////////////////////////////////////////////////////
$('#imageEditor').change(function () {  
   var action = $('#actionEditor').val();
   var ajax = $('#ajaxEditor').val();
   var file = $('#imageEditor').get(0).files[0];
   var data = new FormData(); 
   data.append('action', action);
   data.append('ajax', ajax); 
   data.append('file', file);
  
   $.ajax({
       url: '',
       data: data,
       type: 'POST',
      cache: false,
       contentType: false,
       processData: false, 
       dataType: 'json',
       beforeSend: function () {
          alert('beforeSend');
          $('.resEditor').html("<img class='' src='img/loading.gif' />").show(); 
       
       },
       success: function (data) {
 alert('success');
$('#delitImageEditor').show();
//$('#uploadImageEditor').hide();
//"<div><img id ='i' class='' src='i/avatar_".$_SESSION['user'].".jpeg' /></div>";
//var img = data['2']+".jpeg?anti_cache=" + Math.random();
//"<div><img id ='i' class='' src='i/avatar_".$_SESSION['user'].".jpeg' /></div>";

//var avatar = data.split('_');
//alert(avatar['0']);
//var imagesStr = 'i/avatar';
//var imagesStr2 =  avatar['0'];
//alert(avatar['0']+'-'+imagesStr);

           //if(imagesStr2.text() == imagesStr.text()){
    //var i = data+".jpeg?anti_cache=" + Math.random();
 //  alert('avatarh');
//}
    
var i = data['0']+".jpeg";
var titleimg = data['0']+".jpeg";
var img  = "<img class='' src='"+i+"' />";
//alert("!"+img);
$('.resEditor').html(img).show();
   $('.input123Editor').val(titleimg).show(); 
 //$('#fileInput').remove();  
 $('#fileInputEditor').hide();
 
       }
    
    });
    return false;
});



$("#delitImageEditor").click(function(){
  //  alert('test');\
 

   var action = "classes/imagePageUpload/delete";
   var ajax = "ajax";
       $.ajax({
       url: '',
       type: 'POST',
       data:{action: action, ajax: ajax},
       beforeSend: function () {

          $('.resEditor').html("<img class='' src='img/loading.gif' />").show(); 
       },
       success: function (data) {
         
//$('#uploadImageEditor').show();
$('#delitImageEditor').hide();
$('.resEditor').hide(); 
//$('#fileInput').html("<input  type='file' style='opacity: 0; position: absolute; margin-top: -53px;' id='image' name='file' />").show();    
$('#fileInputEditor').show(); 
       }
    
    });
    return false;
});   









});
