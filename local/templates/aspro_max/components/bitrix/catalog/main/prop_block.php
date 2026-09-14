<div class="properties__container">
    <? if (strlen($arItem['PROPERTIES']['TIP_NASOSA']['VALUE']) > 0): ?>
        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['TIP_NASOSA']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['TIP_NASOSA']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>
    <? if (strlen($arItem['PROPERTIES']['PROIZVODITELNOST']['VALUE']) > 0): ?>

        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['PROIZVODITELNOST']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['PROIZVODITELNOST']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>
    <? if (strlen($arItem['PROPERTIES']['DAVLENIE_PSI']['VALUE']) > 0): ?>


        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['DAVLENIE_PSI']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['DAVLENIE_PSI']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>

    <? if (strlen($arItem['PROPERTIES']['NAPOR_M']['VALUE']) > 0): ?>

        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['NAPOR_M']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['NAPOR_M']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>

    <? if (strlen($arItem['PROPERTIES']['DIAMETR_FLANTSEV_MM']['VALUE']) > 0): ?>

        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['DIAMETR_FLANTSEV_MM']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['DIAMETR_FLANTSEV_MM']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>
    <? if (strlen($arItem['PROPERTIES']['VID']['VALUE']) > 0): ?>


        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['VID']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['VID']['VALUE'] ?>
            </div>
        </div>
    <? endif ?>
    <? if (strlen($arItem['PROPERTIES']['RABOCHIE_KOLESA']['VALUE']) > 0): ?>


        <div class="properties__item">
            <div class="properties__title font_sxs muted">
                <?= $arItem['PROPERTIES']['RABOCHIE_KOLESA']['NAME'] ?>
            </div>

            <div class="properties__value font_sm darken">
                <?= $arItem['PROPERTIES']['RABOCHIE_KOLESA']['VALUE'] ?>
            </div>
        </div>


    <? endif ?>

</div>