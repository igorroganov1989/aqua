<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Application;

// pr($arResult["ITEMS"]);

foreach($arResult["ITEMS"] as &$arItem){
    
    if(!empty($arItem["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"])){
        // $arItem["POST_READ_TIME"] = gmdate("i:s", $arItem["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"]);
        
        $readMin = intval(gmdate("i", $arItem["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"]));
        $readSec = intval(gmdate("s", $arItem["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"]));

        if($readSec > 20)
            $readMin++;

        $arItem["POST_READ_TIME"] = $readMin.'&nbsp;мин';

        unset($arItem["DISPLAY_PROPERTIES"]["READ_TIME"]);
    }
    else{
        $arItem["POST_READ_TIME"] = 0;
    }
    
    // $arItem["POST_READ_TIME"] = preg_replace('/^0(\d:\d{2})/i', '$1', $arItem["POST_READ_TIME"]);

    if(!empty($arItem["DISPLAY_PROPERTIES"]["LIKE_CNT"]["VALUE"])){
        $arItem["LIKE_CNT"] = $arItem["DISPLAY_PROPERTIES"]["LIKE_CNT"]["VALUE"];
        unset($arItem["DISPLAY_PROPERTIES"]["LIKE_CNT"]);
    }
    else{
        $arItem["LIKE_CNT"] = 0;
    }

    if(isset($arItem["FIELDS"]["SHOW_COUNTER"]))
        unset($arItem["FIELDS"]["SHOW_COUNTER"]);


    // SHOW_COUNTER
}

?>