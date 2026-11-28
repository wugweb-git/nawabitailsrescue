jQuery(document)
	.on(
		'focus',
		'.elisen-hover-effect .wp-block-button__link.wp-element-button',
		function () {
			jQuery(this)
				.closest('.elisen-hover-effect')
				.addClass('focus');
		}
	)
	.on(
		'blur',
		'.elisen-hover-effect .wp-block-button__link.wp-element-button',
		function () {
			jQuery(this)
				.closest('.elisen-hover-effect')
				.removeClass('focus');
		}
	);