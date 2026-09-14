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
?>
<div class="blog-list">
<?if($arParams["DISPLAY_TOP_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?><br />
<?endif;?>


<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
	<div class="post-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">

		<div class="post-item-row">
			<div class="image-col">
				

				<?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])):?>
					<?if(!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])):?>
						<a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><img border="0" src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" width="<?=$arItem["PREVIEW_PICTURE"]["WIDTH"]?>" height="<?=$arItem["PREVIEW_PICTURE"]["HEIGHT"]?>" alt="<?=$arItem["NAME"]?>" hspace="0" vspace="3" title="<?=$arItem["NAME"]?>" class="post-img" /></a>
					<?else:?>
						<img border="0" src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" width="<?=$arItem["PREVIEW_PICTURE"]["WIDTH"]?>" height="<?=$arItem["PREVIEW_PICTURE"]["HEIGHT"]?>" hspace="0" vspace="2" alt="<?=$arItem["NAME"]?>" title="<?=$arItem["NAME"]?>" class="post-img" />
					<?endif;?>
				<?elseif(is_array($arItem["DISPLAY_PROPERTIES"]["DOC_TYPE"]) && file_exists($_SERVER['DOCUMENT_ROOT'].$templateFolder."/images/".mb_strtolower($arItem["DISPLAY_PROPERTIES"]["DOC_TYPE"]["VALUE_XML_ID"]).".gif")):?>
						<a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><img border="0" src="<?= $templateFolder."/images/".mb_strtolower($arItem["DISPLAY_PROPERTIES"]["DOC_TYPE"]["VALUE_XML_ID"]).".gif"?>" width="19" height="19" alt="<?=$arItem["DISPLAY_PROPERTIES"]["DOC_TYPE"]["VALUE_ENUM"]?>" hspace="0" vspace="3" title="<?=$arItem["DISPLAY_PROPERTIES"]["DOC_TYPE"]["VALUE_ENUM"]?>" class="post-img" /></a>
				<?endif?>

			</div>
			
			<div class="info-col">
				<?if($arParams["DISPLAY_NAME"]!="N" && $arItem["NAME"]):?>
					<div class="post-title">
					<?if(!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])):?>
						<a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a>
					<?else:?>
						<span><?=$arItem["NAME"]?></span>
					<?endif;?>
					</div>
				<?endif;?>

			
				<div class="shows-block-cont">
					<?if($arParams["DISPLAY_DATE"]!="N" && $arItem["DISPLAY_ACTIVE_FROM"]):?>
						
						<div class="post-indicator read-time" title="Дата публикации">
							<img src="<?=$templateFolder?>/images/icon-calendar.svg" alt="">
							<span class="post-item-date"><?=$arItem["DISPLAY_ACTIVE_FROM"]?></span>
						</div>
					<?endif?>

				
					<div class="post-indicator read-time" title="Время прочтения">
						<img src="<?=$templateFolder?>/images/svg/icon-clock.svg" alt="">
						<span><?=$arItem["POST_READ_TIME"]?></span>
					</div>
					<div class="post-indicator show-counter" title="Прочсмотров статьи">
						<img src="<?=$templateFolder?>/images/svg/icon-eye.svg" alt="">
						<?$frame = $this->createFrame()->begin("...");?>
						<span><?=$arItem["SHOW_COUNTER"]?></span>
						<?$frame->end();?>
					</div>
					<div class="post-indicator like-counter" title="Отметок Нравится">
						<img src="<?=$templateFolder?>/images/svg/icon-like.svg" alt="">
						<?$frame = $this->createFrame()->begin("...");?>
						<span><?=$arItem["LIKE_CNT"]?></span>
						<?$frame->end();?>
					</div>
				</div>

				


				<?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arItem["PREVIEW_TEXT"]):?>
					<?=$arItem["PREVIEW_TEXT"];?>
				<?endif;?>
				
				<?foreach($arItem["FIELDS"] as $code=>$value):?>
					<small>
					<?=GetMessage("IBLOCK_FIELD_".$code)?>:&nbsp;<?=$value;?>
					</small><br />
				<?endforeach;?>

				<?foreach($arItem["DISPLAY_PROPERTIES"] as $pid=>$arProperty):
					if($pid=="DOC_TYPE")
						continue;
					?>
					<small>
					<?=$arProperty["NAME"]?>:&nbsp;
					<?if(is_array($arProperty["DISPLAY_VALUE"])):?>
						<?=implode("&nbsp;/&nbsp;", $arProperty["DISPLAY_VALUE"]);?>
					<?else:?>
						<?=$arProperty["DISPLAY_VALUE"];?>
					<?endif?>
					</small><br />
				<?endforeach;?>
			</div>
		</div>

		

		
	</div>

<?endforeach;?>


<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>
</div>
