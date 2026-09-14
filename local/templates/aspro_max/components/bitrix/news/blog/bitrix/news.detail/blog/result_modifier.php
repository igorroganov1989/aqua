<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Application;

$ogImage = false;
if (!empty($arResult['DETAIL_PICTURE']['SRC'])) {
    $ogImage = $arResult['DETAIL_PICTURE']['SRC'];
} elseif (!empty($arResult['PREVIEW_PICTURE']['SRC'])) {
    $ogImage = $arResult['PREVIEW_PICTURE']['SRC'];
} elseif (!empty($arResult['DETAIL_PICTURE'])) {
    $ogImage = CFile::GetPath($arResult['DETAIL_PICTURE']);
} elseif (!empty($arResult['PREVIEW_PICTURE'])) {
    $ogImage = CFile::GetPath($arResult['PREVIEW_PICTURE']);
}

CMax::AddMeta(array(
    'og:type' => 'article',
    'og:description' => $arResult['PREVIEW_TEXT'] ?? '',
    'og:image' => $ogImage,
));
$transliteParams = array(
    "replace_space" => '-',
    "replace_other" => "-",
);

$arResult["POST_LENGHT"] = 0;

$arResult["PARAGRAFS"] = [];

if(!empty($arResult["DISPLAY_PROPERTIES"]["PARAGRAF"]["VALUE"])){
    foreach($arResult["DISPLAY_PROPERTIES"]["PARAGRAF"]["~VALUE"] as $key=>$paragraf){
        
        $code = \Cutil::translit($arResult["DISPLAY_PROPERTIES"]["PARAGRAF"]["DESCRIPTION"][$key], "ru", $transliteParams);

        // pr($paragraf);
        
        $arResult["PARAGRAFS"][$code] = [
            "NAME" => $arResult["DISPLAY_PROPERTIES"]["PARAGRAF"]["DESCRIPTION"][$key],
            "CODE" => $code,
            "TEXT" => $paragraf["TEXT"],
            "IMAGE" => $paragraf["IMAGE"],
        ];


        // $arResult["POST_LENGHT"] += mb_strlen(HTMLToTxt($paragraf["TEXT"]));

    }

    unset($arResult["DISPLAY_PROPERTIES"]["PARAGRAF"]);
    
}


// if(isset($arResult["DETAIL_TEXT"]))
//     $arResult["POST_LENGHT"] += mb_strlen(HTMLToTxt($arResult["DETAIL_TEXT"]));

// $postSeconds = $arResult["POST_LENGHT"] / 1500 * 60;

// $arResult["POST_READ_TIME"] = floor(($postSeconds % 3600) / 60) .':'. floor(($postSeconds % 60));


if(!empty($arResult["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"])){

    $readMin = intval(gmdate("i", $arResult["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"]));
    $readSec = intval(gmdate("s", $arResult["DISPLAY_PROPERTIES"]["READ_TIME"]["VALUE"]));

    if($readSec > 20)
        $readMin++;

    $arResult["POST_READ_TIME"] = $readMin.'&nbsp;мин';

    unset($arResult["DISPLAY_PROPERTIES"]["READ_TIME"]);
}
else{
    $arResult["POST_READ_TIME"] = 0;
}

// $arResult["POST_READ_TIME"] = preg_replace('/^0(\d:\d{2})/i', '$1', $arResult["POST_READ_TIME"]);

if(!empty($arResult["DISPLAY_PROPERTIES"]["LIKE_CNT"]["VALUE"])){
    $arResult["LIKE_CNT"] = $arResult["DISPLAY_PROPERTIES"]["LIKE_CNT"]["VALUE"];
    unset($arResult["DISPLAY_PROPERTIES"]["LIKE_CNT"]);
}
else{
    $arResult["LIKE_CNT"] = 0;
}

// pr($arResult["POST_READ_TIME"]);



$arResult["AUTHOR"] = [];

// pr($arResult["PROPERTIES"]["AUTHOR"]["VALUE"]);

if(!empty($arResult["PROPERTIES"]["AUTHOR"]["VALUE"])){
    $arSelect = Array("ID", "NAME", "PROPERTY_POST", "PREVIEW_PICTURE");
    $arFilter = Array("ACTIVE"=>"Y", "ID" => $arResult["PROPERTIES"]["AUTHOR"]["VALUE"]);
    $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
    if($arAuthor = $res->GetNext())
    {
        if(!empty($arAuthor["PREVIEW_PICTURE"])){
            $arAuthor["PREVIEW_PICTURE"] = CFile::GetFileArray($arAuthor["PREVIEW_PICTURE"]);
        }
        $arResult["AUTHOR"] = $arAuthor;
    }
    // pr($arResult["AUTHOR"]);
}



// pr($arResult["SHOW_COUNTER"]);

// pr(floor(($postSeconds % 3600) / 60));
// pr(floor(($postSeconds % 60)));


$arResult["LIKED"] = [
    "LIKE" => 0,
    "DISLIKE" => 0,
];

if(isset($arResult["PROPERTIES"]["LIKE_CNT"]["VALUE"])){
    $arResult["LIKED"]["LIKE"] = $arResult["PROPERTIES"]["LIKE_CNT"]["VALUE"];
}
if(isset($arResult["PROPERTIES"]["DISLIKE_CNT"]["VALUE"])){
    $arResult["LIKED"]["DISLIKE"] = $arResult["PROPERTIES"]["DISLIKE_CNT"]["VALUE"];
}



// pr("Символов = ".$arResult["POST_LENGHT"]);
// pr("Секунд = ".$postSeconds);
// pr("Врмемя = ".$arResult["POST_READ_TIME"]);
?>