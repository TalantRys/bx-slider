document.addEventListener('DOMContentLoaded', function () {
	const mainSlider = document.querySelector('.main-slider-block').swiper;
	// change params and reset slider
	mainSlider.params.spaceBetween = 0;

	mainSlider.params.pagination.type = 'bullets';
	mainSlider.params.pagination.clickable = true;

	mainSlider.pagination.destroy();
	mainSlider.pagination.enable(mainSlider.pagination.el);
	mainSlider.pagination.update();
	mainSlider.update();
});