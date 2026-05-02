jQuery(document).ready(function(){
	"use strict";

	/* Sticky menu */
	jQuery(function(jQuery) {
		jQuery(document).ready( function() {
		//enabling stickUp on the '.navbar-wrapper' class
		jQuery('#masthead .menu').stickUp();
		});
	});

	/* Flexslider */
	jQuery(window).load(function() {
		jQuery('.flexslider').flexslider({
			animation: "fade",
			animationLoop: true,
			pauseOnAction: true,
			pauseOnHover: true,
			start: function(slider) {
				jQuery( '.flexslider' ).removeClass('loading');
			}
		});
	});

	/* Mean Menu */
	jQuery(document).ready(function () {
		jQuery('#site-navigation .test').meanmenu();
	});


	/* Masonry */
	jQuery(window).load(function() {
		var jQuerycontainer = jQuery('.js-masonry');
		jQuerycontainer.imagesLoaded(function(){
			jQuerycontainer.masonry({
				itemSelector: '.item',
				columnWidth: 1,
				isAnimated: true,
				animationOptions: {
					duration: 750,
					easing: 'easeInOutCirc',
					queue: false
				}
			});

		});
	});

	jQuery(window).load(function() {
		


		jQuery("article.item").hover(function(){
			jQuery( this ).toggleClass("box-select");
		});

	});

	/* FitVids */
	jQuery(document).ready(function(){
		// Target your .container, .wrapper, .post, etc.
		jQuery("#content, iframe").fitVids();
	});



	/* Tabs */
	jQuery('.panes .tab-content').hide();
	jQuery(".tabs a:first").addClass("selected");
	jQuery(".tabs_table").each(function(){
			jQuery(this).find('.panes .tab-content:first').show();
			jQuery(this).find('a:first').addClass("selected");
	});
	jQuery('.tabs a').click(function(){
			var which = jQuery(this).attr("rel");
			jQuery(this).parents(".tabs_table").find(".selected").removeClass("selected");
			jQuery(this).addClass("selected");
			jQuery(this).parents(".tabs_table").find(".panes").find(".tab-content").hide();
			jQuery(this).parents(".tabs_table").find(".panes").find("#"+which).fadeIn(800);
	});

	/* Toggle */
	jQuery(".toggle-content .expand-button").click(function() {
		jQuery(this).toggleClass('close').parent('div').find('.expand').slideToggle(250);
	});

});