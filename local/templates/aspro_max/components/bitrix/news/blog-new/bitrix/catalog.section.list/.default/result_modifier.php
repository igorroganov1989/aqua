<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


// pr($arParams["VARIABLES"]);


foreach($arResult["SECTIONS"] as &$section){
	if($section["CODE"] == $arParams["VARIABLES"]["SECTION_CODE"] || $section["ID"] == $arParams["VARIABLES"]["SECTION_ID"]){
		$section["SELECTED"] = "Y";
	}
	else{
		$section["SELECTED"] = "N";
	}
}