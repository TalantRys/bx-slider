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

$swiperParams = [
	'loop' => $arParams['SLIDER_LOOP'] == 'Y' ? true : false,
];
if (!empty($arParams['SLIDER_PER_VIEW'])) {
	if (is_array($arParams['SLIDER_PER_VIEW'])) {
		foreach ($arParams['SLIDER_PER_VIEW'] as $key => $value) {
			if ($key === array_key_first($arParams['SLIDER_PER_VIEW']))
				$swiperParams['slidesPerView'] = $value;
			else
				$swiperParams['breakpoints'][$key]['slidesPerView'] = $value;
		}
	} else {
		$swiperParams['slidesPerView'] = $arParams['SLIDER_PER_VIEW'];
	}
}
?>
<div class="slider-block main-slider-block swiper" <?= !empty(array_values($swiperParams)) ? 'data-swiper-options=' . Json::encode($swiperParams) : '' ?>>
	<!-- <div class="slider-block__arrows"> -->
	<div class="slider-block__arrow slider-block__arrow_prev swiper-button-prev">
		<svg class="slider-block__icon">
			<use xlink:href="/include/svg-sprites.svg#main-slider-arrow">
		</svg>
	</div>
	<div class="slider-block__arrow slider-block__arrow_next swiper-button-next">
		<svg class="slider-block__icon">
			<use xlink:href="/include/svg-sprites.svg#main-slider-arrow">
		</svg>
	</div>
	<!-- </div> -->

	<div class="slider-block__slides swiper-wrapper">
		<? foreach ($arResult["ITEMS"] as $arItem): ?>
			<?
			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

			$itemProps = $arItem['PROPERTIES'];
			$isDarkMode = $itemProps['COLOR_REVERSE']['VALUE'] == 'Y';			
			$width = !empty($arParams['SLIDER_IMG_WIDTH']) ? $arParams['SLIDER_IMG_WIDTH'] : '';
			$height = !empty($arParams['SLIDER_IMG_HEIGHT']) ? $arParams['SLIDER_IMG_HEIGHT'] : '';
			$img = CFile::ResizeImageGet(
				$itemProps['MAIN_IMG']['VALUE'],
				['width' => $width, 'height' => $height],
				BX_RESIZE_IMAGE_PROPORTIONAL,
				true
			);
			$mobile_img = CFile::ResizeImageGet(
				$itemProps['MAIN_MOBILE_IMG']['VALUE'],
				['width' => $width, 'height' => $height],
				BX_RESIZE_IMAGE_PROPORTIONAL,
				true
			);
			
			?>
			<div class="slider-block__slide main-slider-block__slide swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">

				<div class="slide-content <?= $isDarkMode ? 'slide-content_dark' : '' ?> slider-block__slide-content main-slider-block__slide-content">
					<div class="slide-content__wrapper">
						<? if (!empty($itemProps['TOP_TEXT_HTML']['~VALUE'])) { ?>
							<div class="slide-content__top">
								<?= $itemProps['TOP_TEXT_HTML']['~VALUE']['TEXT'] ?? ''; ?>
							</div>
						<? } ?>
						<? if (!empty($itemProps['FIRST_TITLE']['VALUE']) || !empty($itemProps['FIRST_TITLE_HTML']['~VALUE'])) { ?>
							<div class="slide-content__title">
								<?= $itemProps['FIRST_TITLE_HTML']['~VALUE']['TEXT'] ?? $itemProps['FIRST_TITLE']['VALUE']; ?>
							</div>
						<? } ?>
						<? if (!empty($itemProps['SECOND_TITLE']['VALUE']) || !empty($itemProps['SECOND_TITLE_HTML']['~VALUE'])) { ?>
							<div class="slide-content__subtitle">
								<?= $itemProps['SECOND_TITLE_HTML']['~VALUE']['TEXT'] ?? $itemProps['SECOND_TITLE']['VALUE']; ?>
							</div>
						<? } ?>
						<? if (!empty($arItem['~PREVIEW_TEXT'])) { ?>
							<div class="slide-content__desc">
								<?= $arItem['~PREVIEW_TEXT']; ?>
							</div>
						<? } ?>
						<? if (!empty($itemProps['BTN_LINK']['VALUE']) || !empty($itemProps['BTN2_LINK']['VALUE'])) { ?>
							<div class="slide-content__bottom">
								<? foreach (['BTN', 'BTN2'] as $i => $btn) {
									if (!empty($itemProps[$btn . '_LINK']['VALUE']) || !empty($itemProps[$btn . '_TEXT']['VALUE'])) { ?>
										<? $color = !empty($itemProps[$btn . '_COLOR']['VALUE']) ? "style=\"background-color: #{$itemProps[$btn . '_COLOR']['VALUE']}; border-color: #{$itemProps[$btn . '_COLOR']['VALUE']};\"" : ''; ?>
										<a href="<?= $itemProps[$btn . '_LINK']['VALUE'] ?: '#' ?>" <?= $color ?>
											class="slide-content__link <?= $btn == 'BTN' ? 'btn-normal' : 'btn-invert' ?>">
											<?= $itemProps[$btn . '_TEXT']['VALUE'] ?: 'Перейти' ?>
										</a>
								<? }
								} ?>
							</div>
						<? } ?>
					</div>
				</div>
				<div class="slider-block__img">
					<picture>
						<source srcset="<?= $mobile_img['src'] ?>" media="(max-width: 767px)">
						<img loading="lazy" src="<?= $img['src'] ?>" alt="<?= $arItem['NAME'] ?>" width="<?= $img['width'] ?>" height="<?= $img['height'] ?>">
					</picture>
					<div class="swiper-lazy-preloader"></div>
				</div>
			</div>
		<? endforeach; ?>
	</div>

	<? if (!empty($arParams['SLIDER_COUNTING']) && $arParams['SLIDER_COUNTING'] == 'Y') { ?>
		<div class="slider-block__pagination swiper-pagination"></div>
	<? } ?>
</div>