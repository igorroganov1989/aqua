<?
use Bitrix\Main\EventManager;
use Bitrix\Main\Context;
//Константы
require_once dirname(__FILE__) . '/constants.php';
//Автозагрузка классов
require_once dirname(__FILE__) . '/autoload.php';
//Обработка событий
require_once dirname(__FILE__) . '/event_handler.php';

function pr($v="") {
    echo "<pre>";
    print_r($v);
    echo "</pre>";
}

if (PHP_SAPI !== 'cli') {
    \lib\regionality\RegionalityHostHandler::bootstrapEarly();
}
EventManager::getInstance()->addEventHandler('main', 'OnEpilog', static function () {
    global $APPLICATION;
    if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
        return;
    }
    $request = Context::getCurrent()->getRequest();
    // Берем исходный host, а не подмененный
    $host = mb_strtolower((string)($_SERVER['ORIGINAL_HTTP_HOST'] ?? $request->getHttpHost()));
    $path = (string)parse_url($request->getRequestUri(), PHP_URL_PATH);
    if ($path === '') {
        $path = '/';
    }
    // Явно задаем canonical для каждого домена
    if ($host === 'aquaterra.kz' || $host === 'www.aquaterra.kz') {
        $APPLICATION->SetPageProperty('canonical', 'https://aquaterra.kz' . $path);
    } elseif ($host === 'kz.aquaterra.pro') {
        $APPLICATION->SetPageProperty('canonical', 'https://kz.aquaterra.pro' . $path);
    }
});

/*if (PHP_SAPI !== 'cli') {
    // Сохраняем реальный host до любых подмен
    if (!isset($_SERVER['ORIGINAL_HTTP_HOST'])) {
        $_SERVER['ORIGINAL_HTTP_HOST'] = (string)($_SERVER['HTTP_HOST'] ?? '');
    }
    $forcedHost = 'aquaterra.kz';
    if (!empty($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'kz.aquaterra.pro') {
        $_SERVER['HTTP_HOST'] = $forcedHost;
        $_SERVER['SERVER_NAME'] = $forcedHost;
        $_SERVER['REQUEST_SCHEME'] = 'https';
        $_SERVER['HTTPS'] = 'on';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
    }
}*/
EventManager::getInstance()->addEventHandler('main', 'OnEpilog', static function () {
    global $APPLICATION;
    if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
        return;
    }
    $request = Context::getCurrent()->getRequest();
    // Берем исходный host, а не подмененный
    $host = mb_strtolower((string)($_SERVER['ORIGINAL_HTTP_HOST'] ?? $request->getHttpHost()));
    $path = (string)parse_url($request->getRequestUri(), PHP_URL_PATH);
    if ($path === '') {
        $path = '/';
    }
    // Явно задаем canonical для каждого домена
    if ($host === 'aquaterra.kz' || $host === 'www.aquaterra.kz') {
        $APPLICATION->SetPageProperty('canonical', 'https://aquaterra.kz' . $path);
    } elseif ($host === 'kz.aquaterra.pro') {
        $APPLICATION->SetPageProperty('canonical', 'https://kz.aquaterra.pro' . $path);
    }
});

// for old users

AddEventHandler("main", "OnBeforeUserLogin", "__beforeUserLogin");
function __beforeUserLogin($arParams)
{

    global $DB;

    $login = $DB->ForSQL($arParams["LOGIN"]);
    $password = $arParams["PASSWORD"];
    $from_old = "FROM old_user where LOGIN='$login';";

    // Ищем пользователя с таким логином в "old_user"
    $rsOLDUser = $DB->Query("SELECT * $from_old");
    if(!($arOLDUser = $rsOLDUser->GetNext()))
        return true;

    // Ищем пользователя с таким логином в базе Битрикса
    $rsBXUser = CUser::GetByLogin($login);
    if(!($arBXUser = $rsBXUser->GetNext()))
        return true;


    // Проверяем правильность присланного пароля
    // алгоритмом старой системы
    if(!cscart_password_verify($password, $arOLDUser['HASH'], $arOLDUser['SALT']))
        return true;

    // Обновляем пароль пользователя в базе Битрикса
    $USER = new CUser;
    $bUbdate = $USER->Update($arBXUser["ID"], array("PASSWORD" => $password));
    unset($USER);
    if(!$bUbdate)
        return true;

    // А затем удаляем пользователя из "old_user"
    $DB->Query("DELETE $from_old");

    return true;
}

function cscart_password_verify($password, $password_hash, $salt)
{
    $password_info = password_get_info($password_hash);

    if (empty($password_info['algo'])) {
        if (cscart_generate_salted_password($password, $salt) !== $password_hash) {
            return false;
        }

        return true;
    }

    return password_verify($password, $password_hash);
}

function cscart_generate_salted_password($password, $salt)
{
    $_pass = '';

    if (empty($salt)) {
        $_pass = md5($password);
    } else {
        $_pass = md5(md5($password) . md5($salt));
    }

    return $_pass;
}

// end old users




AddEventHandler('aspro.max', 'OnAsproItemShowItemPrices', 'funcOnAsproItemShowItemPrices');


function funcOnAsproItemShowItemPrices($arParams, $arPrices, $strMeasure, $price_id, $bShort, &$html)
{

    if(preg_match('/<span class="price_value">0<\/span>/im', $html)){
        $html = '<div class="price_matrix_wrapper "><div class="price font-bold font_mxs"><span class="values_wrapper"><span class="price_value">По запросу</span></span></div></div>';
    }
    // pr($arPrices);

    // $html = preg_replace('/>\s*\n\s*</', '><', $html);
    // $html = preg_replace('/<div class="price_matrix_wrapper ">/', PHP_EOL.'$0', $html);
    // $html = preg_replace('/^(.*)от 0(.*)$/im', '', $html);
}







// AddEventHandler('catalog', 'OnBeforeCatalogImport1C', 'beforeCatalogImport1C');
AddEventHandler('catalog', 'OnSuccessCatalogImport1C', 'successCatalogImport1C');

function beforeCatalogImport1C($arParams, $ABS_FILE_NAME)
{

    // AddMessage2Log("before import event run");
    // AddMessage2Log($ABS_FILE_NAME);

    // $newPuth = str_replace('upload/1c_catalog', 'temp', $ABS_FILE_NAME);

    // if(copy($ABS_FILE_NAME, $newPuth)){

    //     AddMessage2Log("file ".$ABS_FILE_NAME.' copy yes!');
    // }
    // else{
    //     AddMessage2Log("file ".$ABS_FILE_NAME.' dont copy');
    // }

    // AddMessage2Log("before import event run");
    // AddMessage2Log($ABS_FILE_NAME);
    // AddMessage2Log($arParams);

}
function successCatalogImport1C($arParams, $ABS_FILE_NAME)
{



    // AddMessage2Log("before import event run");
    // AddMessage2Log($ABS_FILE_NAME);

    // $newPuth = str_replace('upload/1c_catalog', 'temp', $ABS_FILE_NAME);

    // if(copy($ABS_FILE_NAME, $newPuth)){

    //     AddMessage2Log("file ".$ABS_FILE_NAME.' copy yes!');
    // }
    // else{
    //     AddMessage2Log("file ".$ABS_FILE_NAME.' dont copy');
    // }

    AddMessage2Log("success import event run");
    // AddMessage2Log($ABS_FILE_NAME);
    // AddMessage2Log($arParams);

    // $newPuth = str_replace('upload/1c_catalog', 'temp', $ABS_FILE_NAME);

    // if(copy($ABS_FILE_NAME, $newPuth)){

    //     AddMessage2Log("file ".$ABS_FILE_NAME.' copy yes!');
    // }
    // else{
    //     AddMessage2Log("file ".$ABS_FILE_NAME.' dont copy');
    // }

    // Loader::includeModule('iblock');

    // $disableSectionsList = [
    //     "832",
    //     "1165"
    // ];


    // if(preg_match('/offers\.xml$/', $ABS_FILE_NAME)){
    //     // AddMessage2Log("run add manipulation");
    //     // setDefaultPropsElements();


    // }


    PasIblocElementTools::updateProductsListParams();

    PasIblocElementTools::deleteNullPrices();

}


function customCatalogImportStep($arParams, $ABS_FILE_NAME)
{



    // AddMessage2Log("import event start");
    // AddMessage2Log($arParams);
    // AddMessage2Log($ABS_FILE_NAME);

}



AddEventHandler("iblock", "OnBeforeIBlockSectionUpdate", "MyOnBeforeIBlockSectionUpdate");
function MyOnBeforeIBlockSectionUpdate(&$arFields){

    PasIblocElementTools::OnBeforeIBlockSectionUpdate($arFields);
}


// регистрируем обработчик
AddEventHandler("search", "BeforeIndex", "BeforeIndexHandler");
 // создаем обработчик события "BeforeIndex"
function BeforeIndexHandler($arFields)
{
   if(!CModule::IncludeModule("iblock")) // подключаем модуль
      return $arFields;
   if($arFields["MODULE_ID"] == "iblock")
   {
      if(in_array($arFields["PARAM2"], array("221"))){
//         $articulProp = "CML2_ARTICLE";

        if(in_array($arFields["PARAM2"], array("221")))
          $articulProp = "CML2_ARTICLE";

        $db_props = CIBlockElement::GetProperty(                        // Запросим свойства индексируемого элемента
                                      $arFields["PARAM2"],         // BLOCK_ID индексируемого свойства
                                      $arFields["ITEM_ID"],          // ID индексируемого свойства
                                      array("sort" => "asc"),       // Сортировка (можно упустить)
                                      Array("CODE"=>$articulProp)); // CODE свойства (в данном случае артикул)

        if($ar_props = $db_props->Fetch()){
          if(!empty($ar_props["VALUE"])){

            if(in_array($arFields["PARAM2"], array("221")))
              $arFields["TITLE"] .= " (Артикул: ".$ar_props["VALUE"].")";   // Добавим свойство в конец заголовка индексируемого элемента

          }
        }


//         AddMessage2Log("IBLOCK_ID = ".$arFields["PARAM2"]."; ".$arFields["TITLE"]);
      }


   }
   return $arFields; // вернём изменения
}




class PasIblocElementTools
{
    // private const IBLOCK_ID = 221;
    private const IBLOCK_ID = 226;

    public static function updateTovarDetailText(){

    }

    public static function updateProductsListParams(){


        // echo "updateProductsListParams run<br>";

        CModule::IncludeModule("iblock");

        $arSelect = Array(
            "ID",
            "NAME",
            "PROPERTY_DLINA_MM",
            "PROPERTY_SHIRINA_MM",
            "PROPERTY_VYSOTA_MM",
            "PROPERTY_OPISANIE_DLYA_SAYTA_RUS",
            "PROPERTY_FILES",
            "PROPERTY_DESCRIPTION_HASH"
        );
        $arFilter = Array(
            "IBLOCK_ID" => self::IBLOCK_ID,
            "ACTIVE" => "Y"
        );
        $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
        while($element = $res->Fetch())
        {



            $arLoadProductArray = [];
            $tmpFileData = [];
            $descriptionHash = "";



            if(!empty($element["PROPERTY_FILES_VALUE"])){


                if(is_array($element["PROPERTY_FILES_VALUE"])){
                    foreach($element["PROPERTY_FILES_VALUE"] as $fileId){
                        $arrFile = CFile::GetFileArray($fileId);


                        // AddMessage2Log($arrFile);

                        if(($arrFile["CONTENT_TYPE"] == "text/plain" || $arrFile["CONTENT_TYPE"] == "text/html") && ($arrFile["DESCRIPTION"] == "description" || $arrFile["ORIGINAL_NAME"] == "description.html")){
                            $tmpFileData = $arrFile;
                            break;
                        }

                    }
                }
                else{
                    $arrFile = CFile::GetFileArray($element["PROPERTY_FILES_VALUE"]);
                    // AddMessage2Log($arrFile);

                    if(($arrFile["CONTENT_TYPE"] == "text/plain" || $arrFile["CONTENT_TYPE"] == "text/html") && ($arrFile["DESCRIPTION"] == "description" || $arrFile["ORIGINAL_NAME"] == "description.html")){
                        $tmpFileData = $arrFile;
                    }
                }




            }

            if(count($tmpFileData) && (empty($element["PROPERTY_DESCRIPTION_HASH_VALUE"]) || $element["PROPERTY_DESCRIPTION_HASH_VALUE"] != $tmpFileData["EXTERNAL_ID"])){

                $arLoadProductArray = Array(
                    "DETAIL_TEXT"    => file_get_contents($_SERVER['DOCUMENT_ROOT'].$tmpFileData["SRC"]),
                    "DETAIL_TEXT_TYPE" => "html",
                    // "PROPERTY_VALUES" => [
                    //     "DESCRIPTION_HASH" => $tmpFileData["EXTERNAL_ID"],
                    // ],
                );
                $descriptionHash = $tmpFileData["EXTERNAL_ID"];

            }
            elseif(!empty($element["PROPERTY_DESCRIPTION_HASH_VALUE"]) && !count($tmpFileData)){

                $arLoadProductArray = Array(
                    "DETAIL_TEXT"    => "",
                    "DETAIL_TEXT_TYPE" => "html",
                    // "PROPERTY_VALUES" => [
                    //     "DESCRIPTION_HASH" => "",
                    // ],
                );
            }




            if(count($arLoadProductArray)){
                // AddMessage2Log($arLoadProductArray);

                $el = new CIBlockElement;
                $resUpd = $el->Update($element["ID"], $arLoadProductArray);

                CIBlockElement::SetPropertyValuesEx($element["ID"], false, array("DESCRIPTION_HASH" => $descriptionHash));


            }







            // if(!empty($element["PROPERTY_OPISANIE_DLYA_SAYTA_RUS_VALUE"])){
            //     $el = new CIBlockElement;

            //     $arLoadProductArray = Array(
            //         "DETAIL_TEXT"    => $element["PROPERTY_OPISANIE_DLYA_SAYTA_RUS_VALUE"]["TEXT"],
            //         "DETAIL_TEXT_TYPE" => "html",
            //     );

            //     $resUpd = $el->Update($element["ID"], $arLoadProductArray);
            // }

            self::updateProductParams($element["ID"], $element);

        }


    }



    public static function updateProductParams($id, $el=false){

        $arFields = [];

        // AddMessage2Log($id);

        // $ar_res = CCatalogProduct::GetByID($id);

        if(!$el){

            $arFilter = Array(
                // "IBLOCK_ID" => $ar_res["IBLOCK_ID"],
                "ID"=>$id,
            );
            $select = [
                "ID",
                "PROPERTY_DLINA_MM",
                "PROPERTY_SHIRINA_MM",
                "PROPERTY_VYSOTA_MM",
                "PROPERTY_VES_KG"
            ];

            $res = CIBlockElement::GetList(Array("ID"=>"DESC"), $arFilter, $select);
            $ar_fields = $res->GetNext();
        }
        else{
            $ar_fields = $el;
        }



        if($ar_fields)
        {
            // AddMessage2Log($ar_fields);


            // if($ar_fields["PROPERTY_VES_G_VALUE"]){
            //     $arFields["WEIGHT"] = $ar_fields["PROPERTY_VES_G_VALUE"];
            // }
            // elseif($ar_fields["PROPERTY_PLOTNOST_G_VALUE"] && $ar_fields["PROPERTY_SHIRINA_RULONA_SM_VALUE"]){

            //     $arFields["WEIGHT"] = ( $ar_fields["PROPERTY_PLOTNOST_G_VALUE"] / 1000 ) * ( $ar_fields["PROPERTY_SHIRINA_RULONA_SM_VALUE"] / 100 );
            // }


            // AddMessage2Log($ar_fields);


            // if($ar_fields["PROPERTY_VES_KG_VALUE"])
            //     $arFields["WEIGHT"] = intval((float)$ar_fields["PROPERTY_VES_KG_VALUE"] * 1000);

            if($ar_fields["PROPERTY_DLINA_MM_VALUE"])
                $arFields["LENGTH"] = (int)$ar_fields["PROPERTY_DLINA_MM_VALUE"];

            if($ar_fields["PROPERTY_SHIRINA_MM_VALUE"])
                $arFields["WIDTH"] = (int)$ar_fields["PROPERTY_SHIRINA_MM_VALUE"];

            if($ar_fields["PROPERTY_VYSOTA_MM_VALUE"])
                $arFields["HEIGHT"] = (int)$ar_fields["PROPERTY_VYSOTA_MM_VALUE"];

        }



        if(count($arFields))
            CCatalogProduct::Update($id, $arFields);


        // обновление свойства Вес в кг.
        $ar_res = CCatalogProduct::GetByID($id);

        if($ar_res["WEIGHT"] > 0)
            $weight = $ar_res["WEIGHT"] / 1000;
        else
            $weight = NULL;

        CIBlockElement::SetPropertyValuesEx($id, false, array("VES_KG" => $weight));

    }

    public static function OnBeforeIBlockSectionUpdate(&$arFields){
        if($_GET['type'] == 'catalog' && $_GET['mode'] == 'import' && strstr($_GET['filename'], 'import') &&$arFields["IBLOCK_ID"] == self::IBLOCK_ID){
             // unset($arFields["NAME"]);
             unset($arFields["CODE"]);
             // unset($arFields["IBLOCK_SECTION_ID"]);
        }
    }

    public static function deleteNullPrices(){
        $db_res = CPrice::GetList(
            array(),
            array(
                "PRICE" => "0",
            )
        );
        while ($ar_res = $db_res->Fetch())
        {
            CPrice::Delete($ar_res["ID"]);
        }
    }
}






function getYouTubeEmbedLink($link=false, $autoplay=false){
    if(!$link)
        return false;

    if(preg_match('/^https:\/\/youtu\.be\//i', $link)){
        $link = preg_replace('/^https\:\/\/youtu\.be\/([\w-]+)?\?(.+)/i', 'https://www.youtube.com/embed/$1?showinfo=0&playlist=$1&rel=0&showinfo=0', $link);
    }
    elseif(preg_match('/^https:\/\/www\.youtube\.com\/watch\?v\=/i', $link)){
        $link = preg_replace('/^https:\/\/www\.youtube\.com\/watch\?v\=([\w-]+)(.+)?/i', 'https://www.youtube.com/embed/$1?showinfo=0&playlist=$1&rel=0&showinfo=0$2', $link);
    }
    elseif(preg_match('/youtube\.com\/shorts/i', $link)){
        $link = preg_replace('/shorts\/([\w-]+)(.*)/i', 'embed/$1?showinfo=0&playlist=$1&rel=0&showinfo=0', $link);
    }

    if($autoplay){
        $link .= '&autoplay=1&loop=1';
    }

    return $link;
}

function getVkVideoEmbedLink($link=false, $autoplay=false){
    if(!$link)
        return false;

    if(preg_match('/^https:\/\/vk.com\/video(\d+)_(\d+)/i', $link)){
        $link = preg_replace('/^https:\/\/vk.com\/video(\d+)_(\d+)/i', 'https://vk.com/video_ext.php?oid=$1&id=$2&hd=2', $link);
    }

    if($autoplay){
        $link .= '&autoplay=1';
    }

    return $link;
}

function getRutubeVideoEmbedLink($link=false, $autoplay=false){
    if(!$link)
        return false;

	if(preg_match('/^https:\/\/rutube\.ru\/video\//i', $link)){
		// $link = preg_replace('/^https:\/\/rutube\.ru\/video\/(\w+)?\/(.+)/i', 'https://rutube.ru/play/embed/$1', $link);
        $link = preg_replace('/^https:\/\/rutube\.ru\/video\/([\w]+)/i', 'https://rutube.ru/play/embed/$1', $link);
	}
    if($autoplay){
        $link .= '?autoplay=1&loop=1';
    }

    return $link;
}

function getVideoLinkType($link=false){
    if(!$link)
        return false;


    if(
        preg_match('/^https:\/\/youtu\.be\//i', $link)
        || preg_match('/^https:\/\/www\.youtube\.com\/watch\?v\=/i', $link)
        || preg_match('/youtube\.com\/shorts/i', $link)
    ){
        return 'YT';
    }
    elseif(preg_match('/^https:\/\/rutube\.ru\/video\//i', $link)){
        return 'RT';
    }
    elseif(preg_match('/^https:\/\/vk.com\/video(\d+)_(\d+)/i', $link)){
        return 'VK';
    }

}

function getVideoPlayerByLink($link=false, $autoplay=false, $ratio=false){
    if(!$link)
        return false;

    $videoHtml = '';

    // pr(getVideoLinkType($link));

    switch(getVideoLinkType($link)){
        case 'YT':
            $videoHtml = '<iframe width="100%" height="auto" src="'.getYouTubeEmbedLink($link, $autoplay).'"></iframe>';
            break;
        case 'RT':
            $autoplayStr = $autoplay ? 'autoplay' : '';
            $videoHtml = '<iframe width="100%" height="auto" src="'.getRutubeVideoEmbedLink($link, $autoplay).'" frameBorder="0" allow="clipboard-write; '.$autoplayStr.'" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>';
            break;
        case 'VK':
            $autoplayStr = $autoplay ? '&autoplay=1' : '';
            $videoHtml = '<iframe src="'.getVkVideoEmbedLink($link, $autoplay).'" width="853" height="480" allow="autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;" frameborder="0" allowfullscreen></iframe>';
            break;
        default:
            return false;
    }

    if($ratio){
        if(gettype($ratio) == 'boolean')
            $$ratio = '16x9';
        $videoHtml = '<div class="ratio ratio-'.$$ratio.'">'.$videoHtml.'</div>';
    }

    return $videoHtml;

}


function startPartnerPriceSync(){
    $filePuth = $_SERVER["DOCUMENT_ROOT"].'/1c/clientssalesdiscounts.csv';

    $arGroups = [];
    $basePartnerGroup = "";

    if(file_exists($filePuth)){

        $result = \Bitrix\Main\GroupTable::getList(array(
            'select'  => array('NAME','ID','STRING_ID','C_SORT'), // выберем название, идентификатор, символьный код, сортировку
            'filter'  => []
        ));
        while ($arGroup = $result->fetch()) {
            if(preg_match('/^PRICE_X(\d)/i', $arGroup["STRING_ID"])){
                $arGroups[$arGroup["STRING_ID"]] = $arGroup["ID"];
            }

            if($arGroup["STRING_ID"] == "PARTNERS"){
                $basePartnerGroup = $arGroup["ID"];
            }
        }

        if (($handle = fopen($filePuth, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                $data = mb_convert_encoding($data, "UTF-8", "windows-1251");
                $arParams = [
                    "FIELDS" => ["ID", "NAME"],
                    "SELECT" => ["UF_INN"],
                ];
                $filter = Array(
                    "UF_INN"=>$data[1]
                );

                if(!empty($basePartnerGroup))
                    $filter["GROUPS_ID"] = $basePartnerGroup;


                $rsUsers = CUser::GetList(($by="id"), ($order="desc"), $filter, $arParams);

                while($res = $rsUsers->GetNext())
                {
                    $data[2] = str_replace('Х', 'X', $data[2]);
                    $curGroups = CUser::GetUserGroup($res["ID"]);
                    foreach($curGroups as $k=>$groupItem){
                        // if($data[2] == "X1")
                        //     continue;

                        if(in_array($groupItem, $arGroups)){
                            unset($curGroups[$k]);
                        }
                    }

                    // $curGroups[] = $arGroups["PRICE_X1"];

                    // if($data[2] != "X1")
                        $curGroups[] = $arGroups["PRICE_".$data[2]];

                    CUser::SetUserGroup($res["ID"], $curGroups);
                }
            }
            fclose($handle);
        }
    }

}

function startPartnerPriceSyncAgent(){
    startPartnerPriceSync();
    return __METHOD__."();";
}

function getClientPartnerStatus($userid=false){
    $resultStr = "Клиент";
    if(!$userid)
        return $resultStr;

    $arGroups = [];
    $allGroups = [];
    $basePartnerGroup = "";

    $baseClientGroup = false;


    $curGroups = CUser::GetUserGroup($userid);


    $result = \Bitrix\Main\GroupTable::getList(array(
        'select'  => array('NAME','ID','STRING_ID','C_SORT'), // выберем название, идентификатор, символьный код, сортировку
        'filter'  => []
    ));
    while ($arGroup = $result->fetch()) {
        if(preg_match('/^PRICE_X(\d)/i', $arGroup["STRING_ID"])){
            $arGroups[$arGroup["STRING_ID"]] = $arGroup["ID"];
        }

        $allGroups[$arGroup["ID"]] = $arGroup;

        if($arGroup["STRING_ID"] == "PARTNERS"){
            $basePartnerGroup = $arGroup["ID"];
        }
        if($arGroup["STRING_ID"] == "CLIENTS"){
            $baseClientGroup = $arGroup["ID"];
        }
    }


    if(in_array($baseClientGroup, $curGroups)){
        $resultStr = "Клиент";
    }
    if(in_array($basePartnerGroup, $curGroups)){
        $resultStr = "Партнер";
    }

    // pr($arGroups);
    // pr($curGroups);

    foreach($arGroups as $code => $id){
        if(in_array($id, $curGroups)){

            $resultStr = $allGroups[$id]["NAME"];
        }
    }






    return $resultStr;

}



\Bitrix\Main\EventManager::getInstance()->addEventHandlerCompatible("iblock", "OnAfterIBlockElementAdd", "blogDataUpdate");
\Bitrix\Main\EventManager::getInstance()->addEventHandlerCompatible("iblock", "OnAfterIBlockElementUpdate", "blogDataUpdate");

// создаем обработчик события "OnBeforeIBlockElementAdd"
function blogDataUpdate(&$arFields)
{
    if($arFields["IBLOCK_ID"] == 52){
        \Bitrix\Main\Loader::includeModule('iblock');

        $postLen = 0;


        $arSelect = Array("ID", "NAME", "CODE", "PREVIEW_TEXT", "DETAIL_TEXT", "PROPERTY_PARAGRAF");
        $arFilter = Array("ID"=>$arFields["ID"]);
        $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
        while($arRes = $res->Fetch()){
            // AddMessage2Log($arRes);

            if($postLen == 0){
                if(isset($arRes["PREVIEW_TEXT"]))
                    $postLen += mb_strlen(HTMLToTxt($arRes["PREVIEW_TEXT"]));

                if(isset($arRes["DETAIL_TEXT"]))
                    $postLen += mb_strlen(HTMLToTxt($arRes["DETAIL_TEXT"]));

            }

            if(isset($arRes["PROPERTY_PARAGRAF_VALUE"]["TEXT"])){
                $postLen += mb_strlen(HTMLToTxt($arRes["PROPERTY_PARAGRAF_VALUE"]["TEXT"]));
            }
        }

        $postSeconds = $postLen / 1500 * 60;

        $readTimeStr = floor(($postSeconds % 3600) / 60) .':'. floor(($postSeconds % 60));

        CIBlockElement::SetPropertyValuesEx($arFields["ID"], false, [
            // "READ_TIME" => $postLen,
            "READ_TIME" => intval($postSeconds), //$readTimeStr,
        ]);

    }
}

AddEventHandler('main', 'OnEpilog', 'CheckSeoHead');

function CheckSeoHead() {
    global $APPLICATION;

    if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
        return;
    }

    // Pagination noindex
    $isPaginationPage = false;

    foreach ($_GET as $key => $value) {
        if (strpos($key, 'PAGEN_') === 0 && (int)$value > 1) {
            $isPaginationPage = true;
            break;
        }
    }

    if ($isPaginationPage) {
        $APPLICATION->SetPageProperty('canonical', '');
        $APPLICATION->SetPageProperty('robots', 'noindex, follow');
        $APPLICATION->AddHeadString('<meta name="robots" content="noindex, follow">', true);
    }

    // Hreflang
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $host = preg_replace('/^www\./', '', strtolower($host));

    if ($host === 'aquaterra.kz') {
        $APPLICATION->AddHeadString('<link rel="alternate" hreflang="ru-kz" href="https://aquaterra.kz/" />', true);
        $APPLICATION->AddHeadString('<link rel="alternate" hreflang="x-default" href="https://aquaterra.pro/" />', true);
    } elseif ($host === 'aquaterra.pro') {
        $APPLICATION->AddHeadString('<link rel="alternate" hreflang="x-default" href="https://aquaterra.pro/" />', true);
        $APPLICATION->AddHeadString('<link rel="alternate" hreflang="ru-kz" href="https://aquaterra.kz/" />', true);
    }
}