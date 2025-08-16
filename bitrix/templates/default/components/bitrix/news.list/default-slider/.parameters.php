<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
Loc::loadLanguageFile(__FILE__);

if (!Loader::includeModule('iblock')) {
	return;
}

$arTemplateParameters = [
	"SLIDER_TITLE" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_TITLE'),
		"TYPE" => "STRING",
		"SORT" => "20",		
	),
	"SLIDER_DESC" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_DESC'),
		"TYPE" => "STRING",
		"SORT" => "20",
	),
	"SLIDER_PER_VIEW" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_PER_VIEW'),
		"TYPE" => "STRING",
		"MULTIPLE" => "Y",
		"SORT" => "20",
		"DEFAULT" => "3",
	),
	"SLIDER_SPACING" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_SPACING'),
		"TYPE" => "STRING",
		"MULTIPLE" => "Y",
		"SORT" => "20",
		"DEFAULT" => "32",
	),
	"SLIDER_MOBILE_OFF" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_MOBILE_OFF'),
		"TYPE" => "CHECKBOX",
		"SORT" => "20",
		"DEFAULT" => "N",
	),
	"SLIDER_LOOP" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_LOOP'),
		"TYPE" => "CHECKBOX",
		"SORT" => "20",
		"DEFAULT" => "N",
	),
	"SLIDER_COUNTING" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_COUNTING'),
		"TYPE" => "CHECKBOX",
		"SORT" => "20",
		"DEFAULT" => "N",
	),
	"SLIDER_IMG_WIDTH" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_IMG_WIDTH'),
		"TYPE" => "STRING",
		"SORT" => "20",
	),
	"SLIDER_IMG_HEIGHT" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_IMG_HEIGHT'),
		"TYPE" => "STRING",
		"SORT" => "20",
	),
	"SLIDER_BG_SLIDE" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_BG_SLIDE'),
		"TYPE" => "CHECKBOX",
		"SORT" => "20",
		"DEFAULT" => 'N'
	),
	"SLIDER_ALLOW_FANCYBOX" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_ALLOW_FANCYBOX'),
		"TYPE" => "CHECKBOX",
		"SORT" => "20",
		"DEFAULT" => 'N'
	),
	"BTN_NAME" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('BTN_NAME'),
		"TYPE" => "STRING",
		"SORT" => "20",
	),
	"BTN_LINK" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('BTN_LINK'),
		"TYPE" => "STRING",
		"SORT" => "20",
	),
];
