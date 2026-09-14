<?
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

Loader::registerAutoLoadClasses(
	NULL,
	array(
        'lib\usertype\CUserTypeParagraf' => APP_CLASS_FOLDER . 'usertype/CUserTypeParagraf.php',
        'lib\seo\ProductJsonLd' => APP_CLASS_FOLDER . 'seo/ProductJsonLd.php',
        'lib\regionality\RegionalityHostHandler' => APP_CLASS_FOLDER . 'regionality/RegionalityHostHandler.php',

    )
);
?>