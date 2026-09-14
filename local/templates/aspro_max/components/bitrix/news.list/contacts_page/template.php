<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
  die();
}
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
if (empty($arResult["ITEMS"])) {
  return;
}
?>
<?php foreach ($arResult["ITEMS"] as $key => $arItem) : ?>
  <?php
  $this->AddEditAction($arItem["ID"], $arItem["EDIT_LINK"], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
  $this->AddDeleteAction($arItem["ID"], $arItem["DELETE_LINK"], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage("CT_BNL_ELEMENT_DELETE_CONFIRM")));
  ?>
  <div class="alt-contact-item-wrap">
    <div class="item item-shop-detail1  <?=($arItem["SHOW_MAP"] ? 'col-md-6' : 'col-md-12')?>" id="<?= $this->GetEditAreaId($arItem["ID"]); ?>" style="height: auto;min-height: auto;">
      <div class="left_block_store <?=($arItem["SHOW_MAP"] ? '' : 'margin0')?>" style="padding-bottom: 0px;">
        <h3><?= $arItem["NAME"] ?></h3>

        <?php if (!empty($arItem["PICTURE"])) : ?>
          <div class="top_block">
            <div class="contacts_img ">
              <img width="717" height="302" src="<?= $arItem["PICTURE"] ?>">
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($arItem["ADDRESS"]) || !empty($arItem["TIME"]) || !empty($arItem["PHONE"]) || !empty($arItem["EMAIL"]) || !empty($arItem["WHERE"]) || $arParams["USE_FEEDBACK"]) : ?>
          <div class="bottom_block">
            <?php if (!empty($arItem["ADDRESS"]) || !empty($arItem["TIME"]) || !empty($arItem["PHONE"]) || !empty($arItem["EMAIL"])) : ?>
              <div class="properties clearfix">
                <?php if (!empty($arItem["ADDRESS"]) || !empty($arItem["TIME"])) : ?>
                  <div class="col-md-6 col-sm-6">
                    <?php if (!empty($arItem["ADDRESS"])) : ?>
                      <div class="property address">
                        <div class="title font_upper muted">Адрес</div>
                        <div itemprop="address" class="value darken">
                          <?= htmlspecialchars_decode($arItem["ADDRESS"]); ?>
                        </div>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($arItem["TIME"])) : ?>
                      <div class="property schedule">
                        <div class="title font_upper muted">Режим работы</div>
                        <div class="value darken"><?= htmlspecialchars_decode($arItem["TIME"]); ?></div>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>

                <?php if (!empty($arItem["PHONE"]) || !empty($arItem["EMAIL"]) || $arParams["USE_FEEDBACK"]) : ?>
                  <div class="col-md-6 col-sm-6">
                    <?php if (!empty($arItem["PHONE"])) : ?>
                      <div class="property phone">
                        <div class="title font_upper muted">Телефон</div>
                        <div class="value darken" itemprop="telephone">
                          <?php $i = 0; ?>
                          <?php foreach ($arItem["PHONE"] as $k => $phone) : ?>
                            <?php if ($i > 0) : ?><br><?php endif; ?>
                            <a href="tel:<?= $phone ?>"><?= $phone ?></a>
                            <?php if (!empty($arItem["PHONE_DESCRIPTION"][$k])) : ?>
                              <div class="mt-2"><?= $arItem["PHONE_DESCRIPTION"][$k] ?></div>
                            <?php endif; ?>
                            <?php $i++; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($arItem["EMAIL"])) : ?>
                      <div class="property email">
                        <div class="title font_upper muted">E-mail</div>
                        <div class="value darken" itemprop="email">
                          <?php $i = 0; ?>
                          <?php foreach ($arItem["EMAIL"] as $email) : ?>
                            <?php if ($i > 0) : ?><br><?php endif; ?>
                            <a href="mailto:<?= $email ?>"><?= $email ?></a>
                            <?php $i++; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    <?php endif; ?>

                    <?php if($arParams["USE_FEEDBACK"]) : ?>
                      <div class="button_wrap">
                        <span>
                          <span class="btn  btn-transparent-border-color white  animate-load" data-event="jqm" data-param-form_id="ASK" data-name="contacts">Написать сообщение</span>
                        </span>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($arItem["WHERE"])) : ?>
              <div class="properties clearfix">
                <div class="h4">Как доехать</div>
                <p><?= htmlspecialchars_decode($arItem["WHERE"]); ?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="clearboth"></div>
      </div>
    </div>

    <?if($arItem["SHOW_MAP"]):?>
      <div class="item col-md-6 map-full padding0">
        <div class="right_block_store contacts_map">
          <?php if ($arItem["MAP_IS_PICTURE"]) : ?>
            <div class="right_block_store contacts_map" style="background-image:url(<?= $arItem["MAP_PICTURE"] ?>);background-size:cover;background-repeat:no-repeat;"></div>
          <?php else : ?>
            <?php
            $APPLICATION->IncludeComponent(
              "bitrix:map.yandex.view",
              "map",
              Array(
                "API_KEY" => "",
                "CONTROLS" => array("SEARCH"),
                "INIT_MAP_TYPE" => "MAP",
                "MAP_DATA" => $arItem["MAP_SERIALIZE"],
                "MAP_HEIGHT" => "100%",
                "MAP_ID" => "",
                "MAP_WIDTH" => "100%",
                "OPTIONS" => array("ENABLE_DRAGGING"),
                "USE_REGION_DATA" => "Y"
              ),
              false
            );
            ?>
          <?php endif; ?>
        </div>
      </div>
    <?endif;?>
  </div>
<?php endforeach; ?>