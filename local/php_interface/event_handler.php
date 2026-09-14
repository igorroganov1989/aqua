<?
use Bitrix\Main\EventManager;
use lib\regionality\RegionalityHostHandler;

require_once __DIR__ . '/lib/regionality/RegionalityHostHandler.php';
EventManager::getInstance()->addEventHandlerCompatible('iblock', 'OnIBlockPropertyBuildList', 'lib\usertype\CUserTypeParagraf::GetUserTypeDescription');

EventManager::getInstance()->addEventHandler('main', 'OnBeforeProlog', ['lib\regionality\RegionalityHostHandler', 'onBeforeProlog']);

// Legacy AddEventHandler не всегда корректно резолвит namespaced-класс — используем closure.
AddEventHandler('aspro.max', 'OnAsproRegionalityGetCurrentRegion', static function ($arTheme, $arRegions, &$arRegion) {
    RegionalityHostHandler::onGetCurrentRegion($arTheme, $arRegions, $arRegion);
});


?>