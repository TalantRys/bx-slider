import Swiper from 'swiper';
import fancybox from "@fancyapps/fancybox";
/*
* init all sliders on page with basic settings 
*/
function initSwiper() {
	const Swipers = document.querySelectorAll('.slider-block');
	if (Swipers.length == 0) return;

	const options = {
		autoplay: {
			delay: 10000,
		},
		slidesPerView: 3, // default view for all slides
		slidesPerGroup: 1,
		spaceBetween: 32,
		navigation: {
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		},
		pagination: {
			el: ".swiper-pagination",
			type: "fraction",
		},
		on: {
			init: function (swiper) {
				if (swiper.el.dataset.sliderOnMobileOff) sliderMobileOff(swiper.el);
			}
		}
	};

	/** change params if data is exists */
	const changeParam = (slider) => {
		const dataOptions = JSON.parse(slider.dataset.swiperOptions);
		if (dataOptions != undefined) {
			new Swiper(slider, { ...options, ...dataOptions });
			return;
		}

		console.log('no data for slider', slider);
		new Swiper(slider, options);
	}

	Swipers.forEach(changeParam);
}

function sliderMobileOff(slider) {
	let swiperInstance = slider.swiper;

	const initOrDestroySwiper = () => {
		const media = window.matchMedia("(max-width: 575px)");

		if (media.matches) {
			if (!swiperInstance.destroyed) {
				swiperInstance.destroy(false);
			}
		} else {
			if (swiperInstance.destroyed) {
				swiperInstance = new Swiper(swiperInstance.el, swiperInstance.params);
			}
		}
	}
	// Инициализация при загрузке страницы
	initOrDestroySwiper();
	// Обработчик изменения размера окна
	window.addEventListener('resize', initOrDestroySwiper);
}


initSwiper();