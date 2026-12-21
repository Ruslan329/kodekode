$(document).ready(function(){















	$(window).scroll(function(){     
          
              
	            if($(this).scrollTop()>10){
//                        jQuery('#fake').css('opacity', '1').animate;
                        $('#fake').fadeTo(400, 1);
	            }
  	            if ($(this).scrollTop()<10){   
                        $('#fake').fadeTo(800, 0.75);
//                jQuery('#fake').css('opacity', '0.75');
	            }       
                    if($(this).scrollTop()>10){
                        $('#real').fadeTo(400, 1);
//                        jQuery('#real').css('opacity', '1');
	            }
  	            if ($(this).scrollTop()<10){   
                       $('#real').fadeTo(800, 0.75);
//                        jQuery('#real').css('opacity', '0.75');
	            }
        
        
        });   
                







                
});

