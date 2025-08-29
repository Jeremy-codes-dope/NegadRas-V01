$(document).ready(function(){
	
	$(".nav-icon").click(function(){
		$(".full-nav").addClass("open")
	});
	
	$(".nav-close").click(function(){
		$(".full-nav").removeClass("open")
	});
	
	$(window).scroll(function(){
		var scr = $(window).scrollTop();
		if(scr>100){
			$(".navbar").addClass("sticky");
		}
		else{
			$(".navbar").removeClass("sticky");
		}
		
	});
	
});













