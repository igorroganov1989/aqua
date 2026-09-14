<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (empty($arResult["arMap"]) || !is_array($arResult["arMap"]))
    return;

$arRootNode = [];
foreach ($arResult["arMap"] as $index => $arItem) {
    if ($arItem["LEVEL"] == 0) {
        $arRootNode[] = $index;
    }
}

$allNum = count($arRootNode);
$colNum = ceil($allNum / max(1, (int)$arParams["COL_NUM"]));
?>

<table class="map-columns main">
  <tbody>
    <tr class="row wrap-map">
      <td class="col-md-6 col-sm-4 col-xs-6 mobile-column">
        <ul class="map-level-0">

        <?php
        $counter = 0;
        $column = 1;

        foreach ($arResult["arMap"] as $index => $arItem):
            $arItem["FULL_PATH"] = htmlspecialcharsbx($arItem["FULL_PATH"]);
            $arItem["NAME"] = htmlspecialcharsbx($arItem["NAME"]);
            $arItem["DESCRIPTION"] = htmlspecialcharsbx($arItem["DESCRIPTION"]);

            // пропускаем уровень выше 1
            if ($arItem["LEVEL"] > 1)
                continue;

            // перенос в новую колонку
            if ($counter >= $colNum && $arItem["LEVEL"] == 0) {
                $allNum -= $counter;
                $colNum = ceil($allNum / max(1, ($arParams["COL_NUM"] - $column)));
                $counter = 0;
                $column++;
                ?>
                </ul></td><td class="col-md-6 col-sm-4 col-xs-6 mobile-column"><ul class="map-level-0">
                <?php
            }

            // LEVEL 0
            if ($arItem["LEVEL"] == 0):
                // проверяем, есть ли у него дочерние LEVEL 1
                $hasChildren = false;
                if (isset($arResult["arMap"][$index + 1]) && $arResult["arMap"][$index + 1]["LEVEL"] == 1) {
                    $hasChildren = true;
                }
                ?>
                <li class="item item-level-0">
                    <div class="map-columns__link-wrapper">
                        <a class="dark_link title-block font_18" href="<?= $arItem["FULL_PATH"] ?>"><?= $arItem["NAME"] ?></a>
                    </div>

                    <?php if ($hasChildren): ?>
                        <ul class="map-columns__dropdown map-level-1">
                            <?php
                            // выводим дочерние элементы (LEVEL 1)
                            $childIndex = $index + 1;
                            while (isset($arResult["arMap"][$childIndex]) && $arResult["arMap"][$childIndex]["LEVEL"] == 1):
                                $child = $arResult["arMap"][$childIndex];
                                ?>
                                <li class="item item-level-1">
                                    <div class="map-columns__link-wrapper">
                                        <a class="dark_link" href="<?= htmlspecialcharsbx($child["FULL_PATH"]) ?>"><?= htmlspecialcharsbx($child["NAME"]) ?></a>
                                    </div>
                                </li>
                                <?php
                                $childIndex++;
                            endwhile;
                            ?>
                        </ul>
                    <?php endif; ?>
                </li>
                <?php
                $counter++;
            endif;
        endforeach;
        ?>

        </ul>
      </td>
    </tr>
  </tbody>
</table>
