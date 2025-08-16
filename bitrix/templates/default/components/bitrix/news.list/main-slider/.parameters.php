<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;
Loc::loadLanguageFile(__FILE__);

$arTemplateParameters = [
	"SLIDER_PER_VIEW" => Array(
		"PARENT" => "BASE",
		"NAME" => Loc::getMessage('SLIDER_PER_VIEW'),
		"TYPE" => "STRING",
		"SORT" => "20",
		"DEFAULT" => "3",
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
	)
];
