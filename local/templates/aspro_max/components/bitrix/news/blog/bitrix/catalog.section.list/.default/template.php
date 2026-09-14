<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

// pr($arResult);

?>
<div class="blog-sections">
	<div class="h2 blog-sections-title">Рубрики</div>
	
<?foreach($arResult["SECTIONS"] as $section):?>
	<div class="blog-sections-item <?=$section["SELECTED"] == "Y" ? "selected" : ""?>">
		<a href="<?=$section["SECTION_PAGE_URL"]?>"><?=$section["NAME"]?></a>
	</div>
<?endforeach;?>
</div>