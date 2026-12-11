<?
ob_start(static function ($html) {
    $is404Response = (defined('ERROR_404') && ERROR_404 === 'Y')
        || http_response_code() === 404;

    if (!$is404Response) {
        return $html;
    }

    return preg_replace(
        '#<!-- ustage-breadcrumb-start -->.*?<!-- ustage-breadcrumb-end -->#s',
        '',
        $html
    );
});

include_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("Ошибка 404. Страница не найдена.");
?>
        <div class="">Извините, но такой страницы не существует, либо произошла страшная, трагическая ошибка.<br>
            Вы можете <a href="/">Перейти на главную</a>, <a href="<?=SITE_DIR?>catalog/">Перейти в каталог</a> или
            <a href="javascript:history.go(-1)">Вернуться назад</a>, на страницу с которой вы пришли.</div>
	<div class="clear"></div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
