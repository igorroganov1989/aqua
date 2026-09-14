<?php

declare(strict_types=1);

use Bitrix\Main\Page\Asset;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array<string, mixed> $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);
// Внешний CDN через Asset::addJs на части сайтов не попадает в страницу —
// script.js сам подгружает ECharts при необходимости.
Asset::getInstance()->addJs('https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js');

$rootId  = 'aq-pump-selector-' . $this->randString(6);
$filters = (array)($arResult['FILTERS'] ?? []);
?>
<div
        id="<?= htmlspecialcharsbx($rootId) ?>"
        class="aq-pump-selector"
        data-signed-parameters="<?= htmlspecialcharsbx($this->getComponent()->getSignedParameters()) ?>"
>
    <form class="aq-pump-selector__form" novalidate>
        <?= bitrix_sessid_post() ?>
        <div class="aq-pump-selector__fields">
            <div class="aq-pump-selector__field aq-pump-selector__field--flow">
                <span class="aq-pump-selector__label">Расход Q</span>
                <div class="aq-pump-selector__flow">
                    <input name="q" type="number" min="0.01" step="any" value="500" required>
                    <select name="qUnit" aria-label="Единица расхода">
                        <option value="m3h">м³/ч</option>
                        <option value="lps">л/с</option>
                    </select>
                </div>
            </div>

            <label class="aq-pump-selector__field">
                <span class="aq-pump-selector__label">Напор H</span>
                <input name="h" type="number" min="0.01" step="any" value="70" required>
                <span class="aq-pump-selector__unit">м</span>
            </label>

            <label class="aq-pump-selector__field">
                <span class="aq-pump-selector__label">Частота вращения</span>
                <select name="rpm">
                    <option value="">Не важно</option>
                    <?php foreach ((array)($filters['rpm_values'] ?? []) as $rpm): ?>
                        <option value="<?= (int)$rpm ?>"><?= (int)$rpm ?> об/мин</option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="aq-pump-selector__field">
                <span class="aq-pump-selector__label">Мощность, не более</span>
                <input name="powerMax" type="number" min="0" step="any" placeholder="Любая">
                <span class="aq-pump-selector__unit">кВт</span>
            </label>

            <label class="aq-pump-selector__field">
                <span class="aq-pump-selector__label">DN входного патрубка</span>
                <select name="dn">
                    <option value="">Любой</option>
                    <?php foreach ((array)($filters['dn_values'] ?? []) as $dn): ?>
                        <option value="<?= (int)$dn ?>"><?= (int)$dn ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="aq-pump-selector__unit">мм</span>
            </label>
        </div>

        <fieldset class="aq-pump-selector__brands">
            <legend>Бренд</legend>
            <div class="aq-pump-selector__brands-list">
                <?php foreach ((array)($filters['brands'] ?? []) as $brand): ?>
                    <label>
                        <input name="brands[]" type="checkbox" value="<?= htmlspecialcharsbx((string)$brand) ?>">
                        <span><?= htmlspecialcharsbx((string)$brand) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="aq-pump-selector__footer">
            <div class="aq-pump-selector__stock-block">
                <label class="aq-pump-selector__stock">
                    <input name="inStockOnly" type="checkbox" value="Y">
                    <span>Только в наличии на складе</span>
                </label>
                <p class="aq-pump-selector__stock-hint">
                    По умолчанию показываются все модели, включая «под заказ».
                </p>
            </div>

            <div class="aq-pump-selector__actions">
                <button type="submit">Подобрать</button>
                <button type="reset">Сбросить</button>
            </div>
        </div>

        <div class="aq-pump-selector__error" role="alert" hidden></div>
    </form>

    <section class="aq-pump-selector__results" hidden>
        <div class="aq-pump-selector__design-point"></div>

        <div class="aq-pump-selector__group aq-pump-selector__group--exact">
            <h3>Подходящие модели</h3>
            <div class="aq-pump-selector__table-wrap">
                <table>
                    <thead>
                    <tr></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="aq-pump-selector__group aq-pump-selector__group--close">
            <h3>Близкие по параметрам (±10%)</h3>
            <div class="aq-pump-selector__table-wrap">
                <table>
                    <thead>
                    <tr></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="aq-pump-selector__empty" hidden>
            Подходящие модели не найдены. Запросите подбор у инженера.
        </div>

        <section class="aq-pump-selector__detail" hidden>
            <h3></h3>
            <p></p>
            <div class="aq-pump-selector__chart"></div>
        </section>
    </section>
</div>
