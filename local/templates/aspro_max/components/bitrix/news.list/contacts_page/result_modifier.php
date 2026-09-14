<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
  die();
}

foreach ($arResult["ITEMS"] as &$arItem) {
  if (!empty($arItem["DISPLAY_PROPERTIES"]["PICTURE"]["FILE_VALUE"]["SRC"])) {
    $arItem["PICTURE"] = $arItem["DISPLAY_PROPERTIES"]["PICTURE"]["FILE_VALUE"]["SRC"];
  }
  if (!empty($arItem["DISPLAY_PROPERTIES"]["ADDRESS"]["VALUE"]["TEXT"])) {
    $arItem["ADDRESS"] = $arItem["DISPLAY_PROPERTIES"]["ADDRESS"]["VALUE"]["TEXT"];
  }
  if (!empty($arItem["DISPLAY_PROPERTIES"]["TIME"]["VALUE"]["TEXT"])) {
    $arItem["TIME"] = $arItem["DISPLAY_PROPERTIES"]["TIME"]["VALUE"]["TEXT"];
  }
  if (!empty($arItem["DISPLAY_PROPERTIES"]["PHONE"]["VALUE"])) {
    $arItem["PHONE"] = $arItem["DISPLAY_PROPERTIES"]["PHONE"]["VALUE"];
    $arItem["PHONE_DESCRIPTION"] = $arItem["DISPLAY_PROPERTIES"]["PHONE"]["DESCRIPTION"];
  }
  if (!empty($arItem["DISPLAY_PROPERTIES"]["EMAIL"]["VALUE"])) {
    $arItem["EMAIL"] = $arItem["DISPLAY_PROPERTIES"]["EMAIL"]["VALUE"];
  }
  if (!empty($arItem["DISPLAY_PROPERTIES"]["WHERE"]["VALUE"]["TEXT"])) {
    $arItem["WHERE"] = $arItem["DISPLAY_PROPERTIES"]["WHERE"]["VALUE"]["TEXT"];
  }

  $arItem["SHOW_MAP"] = false;
  $arItem["MAP_IS_PICTURE"] = false;
  if ($arParams["USE_MAP"]) {
    if (!empty($arItem["DISPLAY_PROPERTIES"]["MAP"]["VALUE"])) {
      $arCoords = explode(",", $arItem["DISPLAY_PROPERTIES"]["MAP"]["VALUE"]);

      if (!empty($arItem["DISPLAY_PROPERTIES"]["MAP_TITLE"]["VALUE"])) {
        $arItem["MAP_TITLE"] = $arItem["DISPLAY_PROPERTIES"]["MAP_TITLE"]["VALUE"];
      }

      if (!empty($arCoords[0]) && !empty($arCoords[1])) {
        $arItem["MAP"] = [
          "yandex_lat" => trim($arCoords[0]),
          "yandex_lon" => trim($arCoords[1]),
          "yandex_scale" => 17,
          "PLACEMARKS" => [
            [
              "LAT" => trim($arCoords[0]),
              "LON" => trim($arCoords[1]),
              "TEXT" => !empty($arItem["MAP_TITLE"]) ? $arItem["MAP_TITLE"] : $arItem["NAME"],
              "ITEM_ID" => $arItem["ID"]
            ]
          ]
        ];
        $arItem["MAP_SERIALIZE"] = serialize($arItem["MAP"]);

        $arItem["SHOW_MAP"] = true;
      }
    } elseif (!empty($arItem["DISPLAY_PROPERTIES"]["MAP_PICTURE"]["FILE_VALUE"]["SRC"])) {
      $arItem["MAP_PICTURE"] = $arItem["DISPLAY_PROPERTIES"]["MAP_PICTURE"]["FILE_VALUE"]["SRC"];
      $arItem["SHOW_MAP"] = true;
      $arItem["MAP_IS_PICTURE"] = true;
    }
  }
}