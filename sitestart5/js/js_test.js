$(document).ready(function(){
    
    

    









    
   
$('#button123').click(function() {  
              
   var editor = $('.ql-editor').html();
   $('#editorData').val(editor); 
   var serialized = $('#form2').serialize(); 
   $.ajax({
       url: '',
       data: serialized,
       type: 'POST',   
       dataType: 'json',
       beforeSend: function () {
//alert('beforeSend'); 
       },
       success: function (data) {
        $('.result1').html(data);
//        alert('success'); 
//alert(data);
//$('#divTest').html(data['name']); 
       }
    });
    return false;

    
    
    
});



//$("#delitImage").click(function(){
//  //  alert('test');
//   var action = "classes/imageUpload/delete";
//   var ajax = "ajax";
//       $.ajax({
//       url: '',
//       type: 'POST',
//       data:{action: action, ajax: ajax},
//       beforeSend: function () {
//          $('.res').html("<img class='' src='img/loading.gif' />").show(); 
//       },
//       success: function (data) {
//
//       }
//    
//    });
//    return false;
//});   
    








});
