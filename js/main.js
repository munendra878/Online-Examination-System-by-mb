jQuery(document).ready(function($){
	//open-close submenu on mobile
	$('.cd-main-nav').on('click', function(event){
		if($(event.target).is('.cd-main-nav')) $(this).children('ul').toggleClass('is-visible');
	});
});



var termsChecked = document.forms["form"]["terms"].checked;
if (!termsChecked) {
	alert("You must agree to the Terms & Conditions before signing up.");
	return false;
}
