<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

use Bitrix\Main\Web\Json;

$content = function ($arItem, $img) { ?>
	<img class="slider-block__only-img" loading="lazy" src="<?= $img['src'] ?>" alt="<?= $arItem['NAME'] ?>" width="<?= $img['width'] ?>" height="<?= $img['height'] ?>">
	<div class="swiper-lazy-preloader"></div>
<?
};

$options = [
	'SLIDER_SPACING' => 'spaceBetween',
	'SLIDER_PER_VIEW' => 'slidesPerView',
];
$swiperParams = [
	'loop' => $arParams['SLIDER_LOOP'] == 'Y' ? true : false,
];
foreach ($options as $param => $swiperKey) {
	if (!empty($arParams[$param])) {
		if (is_array($arParams[$param])) {
			foreach ($arParams[$param] as $key => $value) {
				if ($key == 0) {
					$swiperParams[$swiperKey] = $value;
				} else {
					[$breakpoint, $settingValue] = array_map('floatval', explode(':', $value));
					$swiperParams['breakpoints'][$breakpoint][$swiperKey] = $settingValue;
				}
			}
		} else {
			$swiperParams[$swiperKey] = $arParams[$param];
		}
	}
}
?>
<div class="slider-block swiper" <?= $arParams['SLIDER_MOBILE_OFF'] == 'Y' ? 'data-slider-on-mobile-off="true"' : '' ?> <?= !empty(array_values($swiperParams)) ? 'data-swiper-options=' . Json::encode($swiperParams) : '' ?>>
	<div class="slider-block__top">
		<div class="slider-block__top-left">
			<h2 class="slider-block__title main-title">
				<?= !empty($arParams['SLIDER_TITLE']) ? $arParams['SLIDER_TITLE'] : $arResult['NAME'] ?>
			</h2>
			<!-- <button class="slider-block__top-link bold-blue" type="button">Оставить отзыв</button> -->
		</div>
		<div class="slider-block__top-right">
			<? if (!empty($arParams['SLIDER_COUNTING']) && $arParams['SLIDER_COUNTING'] == 'Y') { ?>
				<div class="slider-block__pagination swiper-pagination"></div>
			<? } ?>
			<div class="slider-block__arrows">
				<div class="slider-block__arrow slider-block__arrow_prev swiper-button-prev">
					<svg class="slider-block__icon">
						<use xlink:href="/include/svg-sprites.svg#arrow">
					</svg>
				</div>
				<div class="slider-block__arrow slider-block__arrow_next swiper-button-next">
					<svg class="slider-block__icon">
						<use xlink:href="/include/svg-sprites.svg#arrow">
					</svg>
				</div>
			</div>
		</div>
		<? if (!empty($arParams['SLIDER_DESC'])) { ?>
			<div class="slider-block__top-bottom">
				<p class="slider-block__description">
					<?= $arParams['SLIDER_DESC'] ?>
				</p>
			</div>
		<? } ?>
	</div>
	<div class="slider-block__slides swiper-wrapper">
		<? foreach ($arResult["ITEMS"] as $arItem): ?>
			<?
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

			$width = !empty($arParams['SLIDER_IMG_WIDTH']) ? $arParams['SLIDER_IMG_WIDTH'] : '';
			$height = !empty($arParams['SLIDER_IMG_HEIGHT']) ? $arParams['SLIDER_IMG_HEIGHT'] : '';
			$img = CFile::ResizeImageGet(
				$arItem['PREVIEW_PICTURE'],
				['width' => $width, 'height' => $height],
				BX_RESIZE_IMAGE_PROPORTIONAL,
				true
			);
			?>
			<div class="slider-block__slide <?= $arParams['SLIDER_BG_SLIDE'] == 'Y' ? 'slider-block__slide_gray' : '' ?> swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
				<? if ($arParams['SLIDER_ALLOW_FANCYBOX'] == 'Y') { ?>
					<a href="<?= $arItem['PREVIEW_PICTURE']['SRC'] ?>" data-fancybox class="slider-block__img slider-block__img_zoom">
						<?= $content($arItem, $img) ?>
					</a>
				<? } else { ?>
					<div class="slider-block__img">
						<?= $content($arItem, $img) ?>
					</div>
				<? } ?>
			</div>
		<? endforeach; ?>
	</div>
	<? if (!empty($arParams['BTN_NAME']) || !empty($arParams['BTN_LINK'])) { ?>
		<div class="slider-block__bottom">
			<a href="<?= $arParams['BTN_LINK'] ?? '#' ?>" class="slider-block__bottom-link btn-invert btn-large">
				<?= $arParams['BTN_NAME'] ?? 'Перейти' ?>
			</a>
		</div>
	<? } ?>
</div>