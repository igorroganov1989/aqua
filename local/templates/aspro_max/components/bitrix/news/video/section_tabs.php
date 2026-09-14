<?
// pr($arParams);


$arSections = [];
$arResult["SECTION"] = [];

$arFilter = Array(
    'IBLOCK_ID' => $arParams["IBLOCK_ID"], 
    'ACTIVE' => 'Y',
    // 'GLOBAL_ACTIVE' => 'Y'
);

$db_list = CIBlockSection::GetList(Array("SORT" => "ASC"), $arFilter, true);

while($ar_result = $db_list->GetNext())
{

    if($ar_result["ELEMENT_CNT"] > 0){

        $ar_result["SELECTED"] = "N";
        if(isset($arResult["VARIABLES"]["SECTION_CODE"]) && $ar_result["CODE"] == $arResult["VARIABLES"]["SECTION_CODE"]){
            $ar_result["SELECTED"] = "Y";
            $arResult["SECTION"] = $ar_result;
        }

        $arSections[] = $ar_result;
    }
}

// pr($arSections);


?>

<?if(count($arSections)>0):?>
<ul class="video-cat-list">

    <li class="video-cat-item <?=empty($arResult["VARIABLES"]["SECTION_CODE"]) ? 'active' : ''?>">
        <a href="<?=$arParams["SEF_FOLDER"]?>">Все</a>
    </li>
    
  
  <?foreach($arSections as $arSection):?>
    <li class="video-cat-item <?=$arSection["SELECTED"]=="Y" ? 'active' : ''?>" >
        <a href="<?=$arSection["SECTION_PAGE_URL"]?>"><?=$arSection["NAME"]?></a>
    </li>
  <?endforeach;?>


</ul>
<?endif;?>