<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>

<?$this->setFrameMode(true);?>	
<?use \Bitrix\Main\Localization\Loc;?>

<noindex>

<div class="post-detail" itemscope itemtype="https://schema.org/Article">
        <meta itemprop="name" content="<?= $arResult["NAME"] ?>">

        <div class="row row-xs-full">
            <div class="col-md-8 col-lg-9" itemprop="articleBody">


                <? if ((!isset($arParams["DISPLAY_PREVIEW_TEXT"]) || $arParams["DISPLAY_PREVIEW_TEXT"] != "N") && ($arResult["PREVIEW_TEXT"] ?? '') !== ''): ?>
                    <div class="content-block">


                        <div class=" shows-block-mobile">
                            <? if ((!isset($arParams["DISPLAY_DATE"]) || $arParams["DISPLAY_DATE"] != "N") && $arResult["DISPLAY_ACTIVE_FROM"]): ?>

                                <div class="post-indicator post-item-date-" itemprop="datePublished">
                                    <img src="<?= $templateFolder ?>/images/svg/icon-calendar.svg" alt="">
                                    <span><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></span>
                                </div>
                            <? endif; ?>
                            <div class="post-indicator read-time">
                                <img src="<?= $templateFolder ?>/images/svg/icon-clock.svg" alt="">
                                <span><?= $arResult["POST_READ_TIME"] ?></span>
                            </div>
                            <div class="post-indicator show-counter">
                                <img src="<?= $templateFolder ?>/images/svg/icon-eye.svg" alt="">
                                <? $frame = $this->createFrame()->begin("..."); ?>
                                <span><?= $arResult["SHOW_COUNTER"] ?></span>
                                <? $frame->end(); ?>
                            </div>
                            <div class="post-indicator like-counter">
                                <img src="<?= $templateFolder ?>/images/svg/icon-like.svg" alt="">
                                <? $frame = $this->createFrame()->begin("..."); ?>
                                <span><?= $arResult["LIKE_CNT"] ?></span>
                                <? $frame->end(); ?>
                            </div>
                        </div>

                        <?= $arResult["PREVIEW_TEXT"]; ?>
                    </div>
                <? endif; ?>


                <? if ((!isset($arParams["DISPLAY_PICTURE"]) || $arParams["DISPLAY_PICTURE"] != "N") && is_array($arResult["DETAIL_PICTURE"])): ?>
                    <div class="image-block">

                        <img
                                class="detail_picture"
                                border="0"
                                src="<?= $arResult["DETAIL_PICTURE"]["SRC"] ?>"
                                width="<?= $arResult["DETAIL_PICTURE"]["WIDTH"] ?>"
                                height="<?= $arResult["DETAIL_PICTURE"]["HEIGHT"] ?>"
                                alt="<?= $arResult["DETAIL_PICTURE"]["ALT"] ?>"
                                title="<?= $arResult["DETAIL_PICTURE"]["TITLE"] ?>"
                                itemprop="image"
                        />
                    </div>
                <? endif ?>


                <?
                // pr($arResult["PROPERTIES"]["PARAGRAF"]);
                ?>


                <div class="content-block">


                    <? if (!empty($arResult["PARAGRAFS"])): ?>
                        <div class="h2">Содержание статьи</div>
                        <ul>

                            <? foreach ($arResult["PARAGRAFS"] as $paragraf): ?>
                                <? if (!empty($paragraf["CODE"])): ?>
                                    <li>
                                        <a href="#<?= $paragraf["CODE"] ?>"><?= $paragraf["NAME"] ?></a>
                                    </li>
                                <? endif; ?>
                            <? endforeach; ?>
                        </ul>

                    <? endif; ?>

                    <? if ((isset($arParams["DISPLAY_PREVIEW_TEXT"]) || $arParams["DISPLAY_PREVIEW_TEXT"] == "N") && ($arResult["PREVIEW_TEXT"] ?? '') == ''): ?>
                        <div class=" shows-block-mobile">
                            <? if ((!isset($arParams["DISPLAY_DATE"]) || $arParams["DISPLAY_DATE"] != "N") && $arResult["DISPLAY_ACTIVE_FROM"]): ?>

                                <div class="post-indicator post-item-date-" itemprop="datePublished">
                                    <img src="<?= $templateFolder ?>/images/svg/icon-calendar.svg" alt="">
                                    <span><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></span>
                                </div>
                            <? endif; ?>
                            <div class="post-indicator read-time">
                                <img src="<?= $templateFolder ?>/images/svg/icon-clock.svg" alt="">
                                <span><?= $arResult["POST_READ_TIME"] ?></span>
                            </div>
                            <div class="post-indicator show-counter">
                                <img src="<?= $templateFolder ?>/images/svg/icon-eye.svg" alt="">
                                <? $frame = $this->createFrame()->begin("..."); ?>
                                <span><?= $arResult["SHOW_COUNTER"] ?></span>
                                <? $frame->end(); ?>
                            </div>
                            <div class="post-indicator like-counter">
                                <img src="<?= $templateFolder ?>/images/svg/icon-like.svg" alt="">
                                <? $frame = $this->createFrame()->begin("..."); ?>
                                <span><?= $arResult["LIKE_CNT"] ?></span>
                                <? $frame->end(); ?>
                            </div>
                        </div>
                    <? endif; ?>


                    <? if ((!isset($arParams["DISPLAY_NAME"]) || $arParams["DISPLAY_NAME"] != "N") && $arResult["NAME"]): ?>
                        <h3><?= $arResult["NAME"] ?></h3>
                    <? endif; ?>


                    <? if ($arResult["NAV_RESULT"]): ?>
                        <? if ($arParams["DISPLAY_TOP_PAGER"]): ?><?= $arResult["NAV_STRING"] ?><br/><? endif; ?>
                        <? echo $arResult["NAV_TEXT"]; ?>
                        <? if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?><br/><?= $arResult["NAV_STRING"] ?><? endif; ?>
                    <? elseif ($arResult["DETAIL_TEXT"] <> ''): ?>
                        <? echo $arResult["DETAIL_TEXT"]; ?>
                    <? else: ?>
                        <? //echo $arResult["PREVIEW_TEXT"];?>
                    <? endif ?>



                    <?
                    /*
                    foreach($arResult["FIELDS"] as $code=>$value):
                        if ('PREVIEW_PICTURE' == $code || 'DETAIL_PICTURE' == $code)
                        {
                            ?><?=GetMessage("IBLOCK_FIELD_".$code)?>:&nbsp;<?
                            if (!empty($value) && is_array($value))
                            {
                                ?><img border="0" src="<?=$value["SRC"]?>" width="<?=$value["WIDTH"]?>" height="<?=$value["HEIGHT"]?>"><?
                            }
                        }
                        else
                        {
                            ?><?=GetMessage("IBLOCK_FIELD_".$code)?>:&nbsp;<?=$value;?><?
                        }
                        ?><br />
                    <?endforeach;
                    */


                    ?>



                    <? if (!empty($arResult["PARAGRAFS"])): ?>
                        <? foreach ($arResult["PARAGRAFS"] as $paragraf): ?>

                            <div class="paragraf-item">
                                <h2 id="<?= $paragraf["CODE"] ?>"><?= $paragraf["NAME"] ?></h2>
                                <?= $paragraf["TEXT"] ?>
                                <? if (isset($paragraf["IMAGE"])): ?>
                                    <img src="<?= $paragraf["IMAGE"] ?>" alt="" class="img-fluid">
                                <? endif; ?>
                            </div>
                        <? endforeach; ?>

                    <? endif; ?>


                    <div class="ya-share2" data-curtain data-size="l" data-color-scheme="whiteblack"
                         data-services="vkontakte,odnoklassniki,telegram,whatsapp"></div>


                </div>

                <div class="content-block">


                    <? $frame = $this->createFrame()->begin("Loading..."); ?>
                    <div class="like-row like-buttons disabled" data-post-id="<?= $arResult['ID'] ?>">
                        <div class="like-btn like disable-" data-post-id="<?= $arResult['ID'] ?>"
                             onclick="setPostLike(this)">
                            <span class="cnt"><?= $arResult["LIKED"]["LIKE"] ?></span>
                        </div>
                        <? /*?>
					<div class="like-btn dislike disable-" data-post-id="<?=$arResult['ID']?>" onclick="setPostLike(this)">
						<span class="cnt"><?=$arResult["LIKED"]["DISLIKE"]?></span>
					</div>
					<?*/ ?>
                        <span class="off-liked">Поставьте лайк, если статья была для Вас полезной. Так мы будем знать, что потрудились не зря.</span>
                        <span class="on-liked">Спасибо за Вашу оценку!</span>

                    </div>
                    <? $frame->end(); ?>


                </div>


            </div>
            <div class="col-md-4 col-lg-3">
                <div class="content-block">

                    <div class="author-block-cont">

                        <? if (!empty($arResult["AUTHOR"])): ?>
                            <div class="autor-block-title">Автор</div>
                            <div class="author-block">
                                <img class="author-image" src="<?= $arResult["AUTHOR"]["PREVIEW_PICTURE"]["SRC"] ?>"
                                     alt="">
                                <div class="name-col">

                                    <div class="author-name" itemprop="author"><?= $arResult["AUTHOR"]["NAME"] ?></div>

                                    <? if ((!isset($arParams["DISPLAY_DATE"]) || $arParams["DISPLAY_DATE"] != "N") && $arResult["DISPLAY_ACTIVE_FROM"]): ?>
                                        <div class="post-item-date"
                                             itemprop="datePublished"><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></div>
                                    <? endif; ?>
                                </div>
                            </div>

                        <? else: ?>


                            <? if ((!isset($arParams["DISPLAY_DATE"]) || $arParams["DISPLAY_DATE"] != "N") && $arResult["DISPLAY_ACTIVE_FROM"]): ?>
                                <div class="post-date-row">
                                    <span class="post-item-date"><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></span>
                                </div>
                            <? endif; ?>
                        <? endif; ?>


                    </div>


                    <div class="shows-block-cont my-3">
                        <div class="post-indicator read-time">
                            <img src="<?= $templateFolder ?>/images/svg/icon-clock.svg" alt="">
                            <span><?= $arResult["POST_READ_TIME"] ?></span>
                        </div>
                        <div class="post-indicator show-counter">
                            <img src="<?= $templateFolder ?>/images/svg/icon-eye.svg" alt="">
                            <? $frame = $this->createFrame()->begin("..."); ?>
                            <span><?= $arResult["SHOW_COUNTER"] ?></span>
                            <? $frame->end(); ?>
                        </div>
                        <div class="post-indicator like-counter">
                            <img src="<?= $templateFolder ?>/images/svg/icon-like.svg" alt="">
                            <? $frame = $this->createFrame()->begin("..."); ?>
                            <span><?= $arResult["LIKE_CNT"] ?></span>
                            <? $frame->end(); ?>
                        </div>

                        <? if (array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y") {
                            ?>

                            <div class="ya-share2" data-curtain data-color-scheme="blackwhite" data-limit="0"
                                 data-more-button-type="short"
                                 data-services="vkontakte,odnoklassniki,telegram,whatsapp"></div>

                            <? /*?>
						<div class="news-detail-share">
							<noindex>
							<?
							$APPLICATION->IncludeComponent("bitrix:main.share", "", array(
									"HANDLERS" => $arParams["SHARE_HANDLERS"],
									"PAGE_URL" => $arResult["~DETAIL_PAGE_URL"],
									"PAGE_TITLE" => $arResult["~NAME"],
									"SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
									"SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
									"HIDE" => $arParams["SHARE_HIDE"],
								),
								$component,
								array("HIDE_ICONS" => "Y")
							);
							?>
							</noindex>
						</div>
						<?*/
                            ?>
                            <?
                        } ?>
                    </div>


                </div>


                <? $APPLICATION->IncludeFile(SITE_DIR . "include/blocks/baner-select-help.php", array("BLOCK_CLASS" => "", "BLOCK_TITLE" => "Давайте поможем?", "BLOCK_TEXT" => "Мы позвоним и предложим лучшее решение по оптимальной цене"), array("MODE" => "html", "NAME" => GetMessage('CT_BCE_CATALOG_DOP_DESCR'))); ?>
            </div>
        </div>
    </div>


</noindex>

