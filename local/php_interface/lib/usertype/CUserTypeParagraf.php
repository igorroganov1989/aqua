<?
namespace lib\usertype;

use Bitrix\Main;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock;

// Loc::loadLanguageFile(__FILE__);

Loc::loadMessages(__FILE__);



/**
  * Реализация свойство «Расписание врача»
  * Class CUserTypeTimesheet
  * @package lib\usertype
  */
class CUserTypeParagraf
{
	/** @deprecated  */
	public const USER_TYPE = Iblock\PropertyTable::USER_TYPE_HTML;

	public const VALUE_TYPE_TEXT = 'TEXT';
	public const VALUE_TYPE_HTML = 'HTML';

    
    /**
      * Метод возвращает массив описания собственного типа свойств
      * @return array
      */
    public static function GetUserTypeDescription()
    {
        ?>
        <?/*?>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script
  src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"
  integrity="sha256-AlTido85uXPlSyyaZNsjJXeCs07eSv3r43kyCVc8ChI="
  crossorigin="anonymous"></script>
  <script>
    $(document).ready(function () {


        
    // тут каждый меняет IDшник свойства под себя
    // $(".darag-block").parent().parent().each(function(){
    //     $(this).append(' <a class="sort_up" style="padding: 5px 2px;" href="#"><b>↑</b></a> <a class="sort_down" style="padding: 5px 2px;" href="#"><b>↓</b></a>');
    // });
     
    // Обработчик нажатия стрелки вверх
    $(".sort_up").click(function(){
        // let current_tr = $(this).closest("tr"); // текущий tr
        // let current_id = $(this).siblings('input.target-input').attr("id"); // текущее значение input
         
        // let up_tr = $(this).closest("tr").prev(); // предыдущий tr
         
        // if(up_tr)
        // {
        //     let up_id = up_tr.find('input.target-input').attr("id"); // предыдущее значение input
 
        //     // меняем их значения
        //     current_tr.find('input.target-input').attr("id", up_id).attr("name", up_id);
        //     up_tr.find('input.target-input').attr("id", current_id).attr("name", current_id);
             
        //     current_tr.insertBefore(up_tr); // меняем местами
        // }
 
        // return false;




        
        // let current_tr = $(this).closest("tr"); // текущий tr

        // let current_intut = $('input.target-input', current_tr);
        // let swap_input_tr = $(this).closest("tr").prev();

        // let current_intutName = current_intut.attr("name");
        
        // // let propContainer = $(this).closest('.darag-block').closest('table');

         
        // // let down_tr = $(this).closest("tr").next(); // предыдущий tr
         
        // if(swap_input_tr)
        // {
        //     let swap_input = $('input.target-input', swap_input_tr); // предыдущее значение input
        //     let swap_inputName = swap_input.attr("name");

        //     swap_input.attr("name", current_intutName);
        //     current_intut.attr("name", swap_inputName);
             
        //     current_tr.insertBefore(swap_input_tr); // меняем местами
        // }
        
        let el = $(this);
        
        return swapInputs(el, 'UP');
 
    });
     
    // Обработчик нажатия клавиши вниз
    $(".sort_down").click(function(){
        let el = $(this);

        return swapInputs(el, 'DOWN');
 
    });

        
        // $('.sortable-ul').sortable({

        // handle: '.handle'
        // });
    });

    function swapInputs(el, direction){

        let current_tr = el.closest("tr"); // текущий tr
        let swap_input_tr;

        let current_intut = $('input.target-input', current_tr);
        let current_textarea = current_intut.siblings('textarea');

        let current_intut_name = current_intut.attr("name");
        let current_intut_id = current_intut.attr("id");

        let current_textarea_name = current_textarea.attr("name");
        let current_textarea_id = current_textarea.attr("id");

        console.log(current_intut_name);
        console.log(current_intut_id);
        console.log(current_textarea_name);
        console.log(current_textarea_id);

        if(direction == 'UP')
            swap_input_tr = current_tr.prev();
        else if(direction == 'DOWN')
            swap_input_tr = current_tr.next();

            

        
        if(swap_input_tr.length){

            
            
            let swap_input = $('input.target-input', swap_input_tr); // предыдущее значение input
            let swap_textarea = swap_input.siblings('textarea');

            let swap_input_name = swap_input.attr("name");
            let swap_input_id = swap_input.attr("id");
            
            let swap_textarea_name = swap_textarea.attr("name");
            let swap_textarea_id = swap_textarea.attr("id");

            // console.log(swap_textarea);
            
            console.log(swap_input_name);
            console.log(swap_input_id);
            console.log(swap_textarea_name);
            console.log(swap_textarea_id);

            swap_input.attr("name", current_intut_name).attr('id', current_intut_id);
            swap_textarea.attr("name", current_textarea_name).attr('id', current_textarea_id);

            current_intut.attr("name", swap_input_name).attr('id', swap_input_id);
            current_textarea.attr("name", swap_textarea_name).attr('id', swap_textarea_id);
            
            
            if(direction == 'UP')
                current_tr.insertBefore(swap_input_tr); // меняем местами
            else if(direction == 'DOWN')
                current_tr.insertAfter(swap_input_tr); // меняем местами
        }


        return false;

    }

</script>

  <?*/?>
        <?

        return array(
            'USER_TYPE_ID' => 'user_paragraf', // уникальный идентификатор типа свойств
            'USER_TYPE' => 'PARAGRAF', // cимвольный код типа свойства
            'CLASS_NAME' => __CLASS__, // название класса который реализует логику типа свойства, чаще всего данный метод и логика свойства располагаются в одном классе, но можно разделить их на разные
            'DESCRIPTION' => 'Параграф', // название типа свойства которое будет отображаться в административной панели
            'PROPERTY_TYPE' => Iblock\PropertyTable::TYPE_STRING, // тип базового свойства, от которого наследуется стандартная логика работа со свойством
			'GetPublicViewHTML' => [__CLASS__, 'GetPublicViewHTML'],
			'GetPublicEditHTML' => [__CLASS__, 'GetPublicEditHTML'],
			'GetAdminListViewHTML' => [__CLASS__, 'GetAdminListViewHTML'],
			'GetPropertyFieldHtml' => [__CLASS__, 'GetPropertyFieldHtml'],
			'ConvertToDB' => [__CLASS__, 'ConvertToDB'],
			'ConvertFromDB' => [__CLASS__, 'ConvertFromDB'],
			'GetLength' => [__CLASS__, 'GetLength'],
			'PrepareSettings' => [__CLASS__, 'PrepareSettings'],
			'GetSettingsHTML' => [__CLASS__, 'GetSettingsHTML'],
			'GetUIFilterProperty' => [__CLASS__, 'GetUIFilterProperty'],
        );
    }
	public static function GetPublicViewHTML($arProperty, $value, $strHTMLControlName)
	{
		if (!is_array($value["VALUE"]))
			$value = static::ConvertFromDB($arProperty, $value);
		$ar = $value['VALUE'] ?? '';
		if (!empty($ar) && is_array($ar))
		{
			if (isset($strHTMLControlName['MODE']) && $strHTMLControlName['MODE'] == 'CSV_EXPORT')
				return '['.$ar["TYPE"].']'.$ar["TEXT"];
			elseif (isset($strHTMLControlName['MODE']) && $strHTMLControlName['MODE'] == 'SIMPLE_TEXT')
				return ($ar["TYPE"] === self::VALUE_TYPE_HTML ? strip_tags($ar["TEXT"]) : $ar["TEXT"]);
			else
				return FormatText($ar["TEXT"], $ar["TYPE"]);
		}

		return '';
	}

	public static function GetAdminListViewHTML($arProperty, $value, $strHTMLControlName)
	{
		if(!is_array($value["VALUE"]))
			$value = static::ConvertFromDB($arProperty, $value);
		$ar = $value["VALUE"];
		if($ar)
			return htmlspecialcharsEx($ar["TYPE"].":".$ar["TEXT"]);
		else
			return "&nbsp;";
	}

	public static function GetPublicEditHTML($arProperty, $value, $strHTMLControlName)
	{
		if (!Loader::includeModule("fileman"))
			return Loc::getMessage("IBLOCK_PROP_PARAGRAF_NOFILEMAN_ERROR");

		if (!is_array($value["VALUE"]))
			$value = static::ConvertFromDB($arProperty, $value);

		if (isset($strHTMLControlName["MODE"]) && $strHTMLControlName["MODE"]=="SIMPLE")
		{
			return '<input type="hidden" name="'.$strHTMLControlName["VALUE"].'[TYPE]" value="html">'
				.'<textarea cols="60" rows="10" name="'.$strHTMLControlName["VALUE"].'[TEXT]" style="width:100%">'.htmlspecialcharsEx($value["VALUE"]["TEXT"]).'</textarea>';
		}

		$id = preg_replace("/[^a-z0-9]/i", '', $strHTMLControlName['VALUE']);

		ob_start();
		echo '<input type="hidden" name="'.$strHTMLControlName["VALUE"].'[TYPE]" value="html">';
		$LHE = new CHTMLEditor;
		$LHE->Show(array(
			'name' => $strHTMLControlName["VALUE"].'[TEXT]',
			'id' => $id,
			'inputName' => $strHTMLControlName["VALUE"].'[TEXT]',
			'content' => $value['VALUE']['TEXT'] ?? '',
			'width' => '100%',
			'minBodyWidth' => 350,
			'normalBodyWidth' => 555,
			'height' => '200',
			'bAllowPhp' => false,
			'limitPhpAccess' => false,
			'autoResize' => true,
			'autoResizeOffset' => 40,
			'useFileDialogs' => false,
			'saveOnBlur' => true,
			'showTaskbars' => false,
			'showNodeNavi' => false,
			'askBeforeUnloadPage' => true,
			'bbCode' => false,
			'actionUrl' => '/bitrix/tools/html_editor_action.php',
			'siteId' => SITE_ID,
			'setFocusAfterShow' => false,
			'controlsMap' => array(
				array('id' => 'Bold', 'compact' => true, 'sort' => 80),
				array('id' => 'Italic', 'compact' => true, 'sort' => 90),
				array('id' => 'Underline', 'compact' => true, 'sort' => 100),
				array('id' => 'Strikeout', 'compact' => true, 'sort' => 110),
				array('id' => 'RemoveFormat', 'compact' => true, 'sort' => 120),
				array('id' => 'Color', 'compact' => true, 'sort' => 130),
				array('id' => 'FontSelector', 'compact' => false, 'sort' => 135),
				array('id' => 'FontSize', 'compact' => false, 'sort' => 140),
				array('separator' => true, 'compact' => false, 'sort' => 145),
				array('id' => 'OrderedList', 'compact' => true, 'sort' => 150),
				array('id' => 'UnorderedList', 'compact' => true, 'sort' => 160),
				array('id' => 'AlignList', 'compact' => false, 'sort' => 190),
				array('separator' => true, 'compact' => false, 'sort' => 200),
				array('id' => 'InsertLink', 'compact' => true, 'sort' => 210),
				array('id' => 'InsertImage', 'compact' => false, 'sort' => 220),
				array('id' => 'InsertVideo', 'compact' => true, 'sort' => 230),
				array('id' => 'InsertTable', 'compact' => false, 'sort' => 250),
				array('separator' => true, 'compact' => false, 'sort' => 290),
				array('id' => 'Fullscreen', 'compact' => false, 'sort' => 310),
				array('id' => 'More', 'compact' => true, 'sort' => 400)
			),
		));
		$s = ob_get_contents();
		ob_end_clean();
		return  $s;
	}

	public static function GetPropertyFieldHtml($arProperty, $value, $strHTMLControlName)
	{
		if (!is_array($arProperty))
		{
			$arProperty = [];
		}
		$arProperty['WITH_DESCRIPTION'] = ($arProperty['WITH_DESCRIPTION'] ?? 'N') === 'Y' ? 'Y' : 'N';

		if (!is_array($strHTMLControlName))
		{
			$strHTMLControlName = [];
		}

		$strHTMLControlName['VALUE'] ??= '';
		$strHTMLControlName['DESCRIPTION'] ??= '';
		$strHTMLControlName["IMAGE"] = str_replace('DESCRIPTION', 'IMAGE', $strHTMLControlName['DESCRIPTION']);

		if (!is_string($strHTMLControlName['DESCRIPTION']))
		{
			$strHTMLControlName['DESCRIPTION'] = '';
			// $strHTMLControlName['DESCRIPTION'] = [
			// 	"TYTLE" => "",
			// 	"IMAGES" => "",
			// ];
		}

		$strHTMLControlName["VALUE"] = htmlspecialcharsEx($strHTMLControlName["VALUE"]);
		if (!is_array($value["VALUE"]))
		{
			$value = static::ConvertFromDB($arProperty, $value);
		}
		$ar = $value["VALUE"] ?? self::getEmptyValue();

		if (mb_strtolower($ar["TYPE"]) != "text")
			$ar["TYPE"] = "html";
		else
			$ar["TYPE"] = "text";

		$settings = static::PrepareSettings($arProperty);

		ob_start();
		?>
        <div class="darag-block sortable-ul" style="margin: 0 0 20px; position: relative;">
            <?/*?>
            <div style="position: absolute; top: 0; right: 0;">

                <a class="sort_up" style="padding: 5px 2px;" href="#"><b>↑</b></a>
                <a class="sort_down" style="padding: 5px 2px;" href="#"><b>↓</b></a>
                <a class="darag-block-del" style="padding: 5px 2px; color: red;" href="#"><b>X</b></a>

            </div>
            <?*/?>
            
        
            <table width="100%">
            
            <?if (
                $arProperty['WITH_DESCRIPTION'] === 'Y'
                && $strHTMLControlName['DESCRIPTION'] !== ''
            ):
            ?>
            <tr>
                <td colspan="2">
                    <div title="<?echo Loc::getMessage("IBLOCK_PROP_PARAGRAF_DESCRIPTION_TITLE")?>" style="margin-bottom: 5px;"><b><?echo Loc::getMessage("IBLOCK_PROP_PARAGRAF_DESCRIPTION_LABEL")?></b></div>
                    <input type="text" name="<?=$strHTMLControlName["DESCRIPTION"]?>" value="<?=$value["DESCRIPTION"]?>" size="18" style="width: 100%;">
                </td>
            </tr>
            <?endif;?>

			
            <tr>
                <td colspan="2">
                    <div title="Картинка" style="margin-bottom: 5px;"><b>Картинка</b></div>

					<?//var_dump($value["VALUE"]["IMAGE"]);?>


					<?
					if($strHTMLControlName["MODE"]=="FORM_FILL" && Loader::IncludeModule('fileman'))
					{
						echo \CFileInput::Show($strHTMLControlName["IMAGE"], $value["VALUE"]["IMAGE"],
							array(
								"PATH" => "Y",
								"IMAGE" => "N",
								"MAX_SIZE" => array(
									"W" => \COption::GetOptionString("iblock", "detail_image_size"),
									"H" => \COption::GetOptionString("iblock", "detail_image_size"),
								),
							), array(
								'upload' => false,
								'medialib' => true,
								'file_dialog' => true,
								'cloud' => true,
								'del' => true,
								'description' => false, //$arProperty["WITH_DESCRIPTION"]=="Y"? array(
									// "VALUE" => $value["DESCRIPTION"],
									// "NAME" => $strHTMLControlName["DESCRIPTION"],
								// ): false,
							)
						);
					}
					?>
                </td>
            </tr>
                
            <?if (
                isset($strHTMLControlName['MODE'])
                && $strHTMLControlName['MODE'] === 'FORM_FILL'
                && Main\Config\Option::get('iblock', 'use_htmledit') === "Y"
                && Loader::includeModule('fileman')
            ):
            ?>
            
            <tr>
                <td colspan="2">
                    <div style="margin-top: 10px;"><b><?echo Loc::getMessage("IBLOCK_PROP_PARAGRAF_CONTENT_TITLE")?></b></div>
                </td>
            </tr>
            
            <tr>
                <td colspan="2" align="center">
                <input type="hidden" class="target-input" name="<?=$strHTMLControlName["VALUE"]?>" value="">
                    <?
                    $text_name = preg_replace("/([^a-z0-9])/is", "_", $strHTMLControlName["VALUE"]."[TEXT]");
                    $text_type = preg_replace("/([^a-z0-9])/is", "_", $strHTMLControlName["VALUE"]."[TYPE]");
                    \CFileMan::AddHTMLEditorFrame(
                        $text_name,
                        htmlspecialcharsBx($ar["TEXT"]),
                        $text_type,
                        mb_strtolower($ar["TYPE"]),
                        $settings['height'],
                        "N",
                        0,
                        "",
                        ""
                    );
                    ?>
                </td>
            </tr>
            <?else:?>
            <tr>
                <td align="right"><?echo Loc::getMessage("IBLOCK_DESC_TYPE")?></td>
                <td align="left">
                    <input type="radio" name="<?=$strHTMLControlName["VALUE"]?>[TYPE]" id="<?=$strHTMLControlName["VALUE"]?>[TYPE][TEXT]" value="text" <?if($ar["TYPE"]!="html")echo " checked"?>>
                    <label for="<?=$strHTMLControlName["VALUE"]?>[TYPE][TEXT]"><?echo Loc::getMessage("IBLOCK_DESC_TYPE_TEXT")?></label> /
                    <input type="radio" name="<?=$strHTMLControlName["VALUE"]?>[TYPE]" id="<?=$strHTMLControlName["VALUE"]?>[TYPE][HTML]" value="html"<?if($ar["TYPE"]=="html")echo " checked"?>>
                    <label for="<?=$strHTMLControlName["VALUE"]?>[TYPE][HTML]"><?echo Loc::getMessage("IBLOCK_DESC_TYPE_HTML")?></label>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center"><textarea cols="60" rows="10" name="<?=$strHTMLControlName["VALUE"]?>[TEXT]" style="width:100%"><?=htmlspecialcharsEx($ar["TEXT"])?></textarea></td>
            </tr>
            <?endif;?>
            
            </table>
        
        </div>
		<?
		$return = ob_get_contents();
		ob_end_clean();

		return  $return;
	}

	public static function ConvertToDB($arProperty, $value)
	{
		global $DB;

		$return = false;

		if (!is_array($value))
		{
			$value = static::getValueFromString($value, true);
		}
		elseif (isset($value['VALUE']) && !is_array($value['VALUE']))
		{
			$value['VALUE'] = static::getValueFromString($value['VALUE'], false);
		}
		$defaultValue = isset($value['DEFAULT_VALUE']) && $value['DEFAULT_VALUE'] === true;

		if(
			is_array($value)
			&& array_key_exists('VALUE', $value)
		)
		{
			if (
				isset($value['VALUE']['TEXT'])
				&& !is_scalar($value['VALUE']['TEXT'])
			)
			{
				$value['VALUE']['TEXT'] =
					is_object($value['VALUE']['TEXT']) && method_exists($value['VALUE']['TEXT'], '__toString')
						? (string)$value['VALUE']['TEXT']
						: ''
				;
			}
			$value['VALUE']['TEXT'] ??= '';
			$value['VALUE']['TEXT'] = trim($value['VALUE']['TEXT']);
			if (Loader::includeModule('bitrix24'))
			{
				$sanitizer = new \CBXSanitizer();
				$sanitizer->setLevel(\CBXSanitizer::SECURE_LEVEL_LOW);
				$sanitizer->ApplyDoubleEncode(false);
				$value['VALUE']['TEXT'] = $sanitizer->SanitizeHtml($value['VALUE']['TEXT']);
			}
			$len = mb_strlen($value['VALUE']['TEXT']);
			if ($len > 0 || $defaultValue)
			{
				if ($DB->type === 'MYSQL')
				{
					$limit = 63200;
				}
				else
				{
					$limit = 1950;
				}

				if ($len > $limit)
				{
					$value['VALUE']['TEXT'] = mb_substr($value['VALUE']['TEXT'], 0, $limit);
				}

				$val = static::CheckArray($value['VALUE'], $defaultValue);
				if (is_array($val))
				{


					if (isset($value['IMAGE']) && is_string($value['IMAGE']))
					{
						$value['IMAGE'] = trim($value['IMAGE']);
						if ($value['IMAGE'] !== '')
						{
							$val['IMAGE'] = $value['IMAGE'];
						}
					}

					$return = array(
						'VALUE' => serialize($val),
					);
					if (isset($value['DESCRIPTION']) && is_string($value['DESCRIPTION']))
					{
						$value['DESCRIPTION'] = trim($value['DESCRIPTION']);
						if ($value['DESCRIPTION'] !== '')
						{
							$return['DESCRIPTION'] = $value['DESCRIPTION'];
						}
					}
					
				}
			}
		}

		return $return;
	}

	public static function ConvertFromDB($arProperty, $value)
	{

		// pr($value);
		
		$return = false;
		if (!is_array($value['VALUE']))
		{
			$value['VALUE'] = (string)$value['VALUE'];
			if ($value['VALUE'] !== '')
			{
				if (CheckSerializedData($value["VALUE"]))
				{
					$return = [
						'VALUE' => unserialize($value['VALUE'], ['allowed_classes' => false]),
					];
					if ($return['VALUE'] === false)
					{
						$return = [
							'VALUE' => [
								'TEXT' => $value['VALUE'],
								'TYPE' => self::VALUE_TYPE_TEXT,
							]
						];
					}
				}
				else
				{
					$return = [
						'VALUE' => [
							'TEXT' => $value['VALUE'],
							'TYPE' => self::VALUE_TYPE_TEXT,
						]
					];
				}
			}
			
			if (isset($value['DESCRIPTION']))
			{
				$value['DESCRIPTION'] = (string)$value['DESCRIPTION'];
				if ($value['DESCRIPTION'] !== '')
				{
					if (!is_array($return))
					{
						$return = [
							"VALUE" => null,
						];
					}
					$return["DESCRIPTION"] = trim($value["DESCRIPTION"]);
					// $return["DESCRIPTION"]["TYTLE"] = trim($value["DESCRIPTION"]);
				}
			}

			$return["IMAGE"] = "";
			if (isset($return["VALUE"]['IMAGE']))
			{
				$value['IMAGE'] = (string)$return["VALUE"]['IMAGE'];
				if ($value['IMAGE'] !== '')
				{
					$return["IMAGE"] = trim($value["IMAGE"]);
					// $return["DESCRIPTION"]["IMAGE"] = trim($value["IMAGE"]);
				}
			}
		}

		// pr($return["IMAGE"]);

		return $return;
	}

	/**
	 * Check value.
	 *
	 * @param bool|array $arFields			Current value.
	 * @param bool $defaultValue			Is default value.
	 * @return array|bool
	 */
	public static function CheckArray($arFields = false, $defaultValue = false)
	{
		$defaultValue = ($defaultValue === true);
		if (!is_array($arFields))
		{
			$return = false;
			if (is_string($arFields) && $arFields !== '' && CheckSerializedData($arFields))
			{
				$return = unserialize($arFields, ['allowed_classes' => false]);
			}
		}
		else
		{
			$return = $arFields;
		}

		if ($return)
		{
			if (array_key_exists('TEXT', $return) && ((trim((string)$return['TEXT']) !== '') || $defaultValue))
			{
				$return['TYPE'] = mb_strtoupper($return['TYPE']);
				if (($return['TYPE'] !== self::VALUE_TYPE_TEXT) && ($return['TYPE'] !== self::VALUE_TYPE_HTML))
				{
					$return['TYPE'] = self::VALUE_TYPE_HTML;
				}
			}
			else
			{
				$return = false;
			}
		}

		return $return;
	}

	public static function GetLength($arProperty, $value)
	{
		if (is_array($value) && isset($value['VALUE']['TEXT']))
		{
			return mb_strlen(trim((string)$value['VALUE']['TEXT']));
		}
		else
		{
			return 0;
		}
	}

	public static function PrepareSettings($arProperty)
	{
		$height = 0;
		if (isset($arProperty['USER_TYPE_SETTINGS']['height']))
		{
			$height = (int)$arProperty['USER_TYPE_SETTINGS']['height'];
		}
		if ($height <= 0)
		{
			$height = 200;
		}

		return [
			'height' =>  $height,
		];
	}

	public static function GetSettingsHTML($arProperty, $strHTMLControlName, &$arPropertyFields)
	{
		$arPropertyFields = [
			'HIDE' => [
				'ROW_COUNT',
				'COL_COUNT',
				'MULTIPLE',
			],
		];

		$settings = static::PrepareSettings($arProperty);

		$height = $settings['height'];

		return '
		<tr valign="top">
			<td>'.Loc::getMessage("IBLOCK_PROP_PARAGRAF_SETTING_HEIGHT").':</td>
			<td><input type="text" size="5" name="'.$strHTMLControlName["NAME"].'[height]" value="'.$height.'">px</td>
		</tr>
		';
	}

	/**
	 * @param array $property
	 * @param array $strHTMLControlName
	 * @param array &$fields
	 * @return void
	 */
	public static function GetUIFilterProperty($property, $strHTMLControlName, &$fields)
	{
		$fields['type'] = 'string';
		$fields['operators'] = array(
			'default' => '%'
		);
		$fields['filterable'] = '?';
	}

	protected static function getValueFromString($value, $getFull = false)
	{
		$getFull = ($getFull === true);
		$valueType = self::VALUE_TYPE_HTML;
		$value = (string)$value;
		if ($value !== '')
		{
			$prefix = mb_strtoupper(mb_substr($value, 0, 6));
			$isText = $prefix == '[TEXT]';
			if ($prefix == '[HTML]' || $isText)
			{
				if ($isText)
					$valueType = self::VALUE_TYPE_TEXT;
				$value = mb_substr($value, 6);
			}
		}
		if ($getFull)
		{
			return array(
				'VALUE' => array(
					'TEXT' => $value,
					'TYPE' => $valueType
				)
			);
		}
		else
		{
			return array(
				'TEXT' => $value,
				'TYPE' => $valueType
			);
		}
	}

	private static function getEmptyValue(): array
	{
		return [
			'TEXT' => '',
			'TYPE' => self::VALUE_TYPE_TEXT,
		];
	}
}

?>