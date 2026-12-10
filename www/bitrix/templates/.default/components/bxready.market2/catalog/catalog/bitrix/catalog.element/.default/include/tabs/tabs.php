<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();?>
<?
if($arTabs["DETAIL"]["REVIEWS"]["CAPTION"] != "")
{
    $arTabs["DETAIL"]["REVIEWS"]["CAPTION"] = $arTabs["DETAIL"]["REVIEWS"]["CAPTION"]." (".intval($arResult["PROPERTIES"]["ASKARON_REVIEWS_COUNT"]["VALUE"]).")";
}

$AUDIO = $arResult['PROPERTIES']['PROSLUSHAT']['VALUE'];
$DOCS = $arResult['PROPERTIES']['DOCS']['VALUE'];
$DOCS_DESCRIPTIONS = $arResult['PROPERTIES']['DOCS']['DESCRIPTION'];
if (!is_array($DOCS_DESCRIPTIONS)) {
    $DOCS_DESCRIPTIONS = array();
}

?>
<div class="row">
    <?$firstTab = true;?>
    <div class="col-xs-12 hidden-xs">
        <?$additionalTabClass = ($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs') ? " bxr-detail-tabs-slider" : "";
        $additionalTabClass .= ($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' && $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW_TABS_COLOR'] == 'light') ? " bxr-detail-tabs-slider-light" : ""?>
        <div class="bxr-detail-tabs<?=$additionalTabClass?>">
            <?foreach ($arTabs['TABS'] as $cell=>$val):?>
                <?$tab=$arTabs['DETAIL'][$cell]['PATH'];?>
                <?if (file_exists($tab)):?>
					<div  data-tab="<?=$cell?>" class="bxr-detail-tab-div <?=($firstTab) ? 'active' : ''?>
                         <?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' && $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW_TABS_COLOR'] == 'color')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?>">
                        <?if (strlen($arTabs['DETAIL'][$cell]['GLYPH'])>0):?>
                            <span class="<?=$arTabs['DETAIL'][$cell]['GLYPH']?>"></span>
                        <?endif;?>
                        <?=$arTabs['DETAIL'][$cell]['CAPTION']?>
                    </div>
                <?endif;?>
                <?if ($firstTab) $firstTab = false;?>
            <?endforeach;?>
            <?if($arResult["PROPERTIES"]["SHOW_GLOVES_TAB"]["VALUE_XML_ID"] == "Y"):?>
                <?$cell++?>
                <div data-tab="<?=$cell?>" class="bxr-detail-tab-div <?=($firstTab) ? 'active' : ''?>
                         <?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' && $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW_TABS_COLOR'] == 'color')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?>">
                    <?=GetMessage("BXR_TAB_SIZE");?>
                </div>
            <?endif;?>

            <?if(!empty($AUDIO)):?>
                <?$cell++?>
                <div data-tab="<?=$cell?>" class="bxr-detail-tab-div <?=($firstTab) ? 'active' : ''?>
                         <?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' && $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW_TABS_COLOR'] == 'color')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?>">
                    <?=GetMessage("BXR_TAB_AUDIO");?>
                </div>
            <?endif;?>

            <?if(!empty($DOCS)):?>
                <?$cell++?>
                <div data-tab="<?=$cell?>" class="bxr-detail-tab-div <?=($firstTab) ? 'active' : ''?>
                         <?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' && $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW_TABS_COLOR'] == 'color')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?>">
                   <?=GetMessage("BXR_TAB_DOCS");?>
                </div>
            <?endif;?>

        </div>
    </div>

    <?$firstTab = true;?>
    <div class="col-xs-12<?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs')?" bxr-initial":""?>">
        <?if ($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs') {?><hr class="bxr-detail-tab-hr"><?}?>
        <?foreach ($arTabs['TABS'] as $cell=>$val):
            if (in_array($cell, $arResult["TABS"]["EPILOG"])) continue;
            if ($arResult["TABS"]["ECHO"][$cell])
                echo $arResult["TABS"]["ECHO"][$cell];?>
            <?$tab=$arTabs['DETAIL'][$cell]['PATH'];?>
            <?if (file_exists($tab)):?>
                <div class="bxr-detail-tab<?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs')?" bxr-detail-tab-shadow":""?>" data-tab="<?=$cell?>"<?if($firstTab) echo ' style="display: block"'?>>
                    <div class="bxr-detail-tab-title hidden-sm hidden-md hidden-lg">
                        <?if (strlen($arTabs['DETAIL'][$cell]['GLYPH'])>0):?>
                            <span class="<?=$arTabs['DETAIL'][$cell]['GLYPH']?>"></span>
                        <?endif;?>
                        <?=$arTabs['DETAIL'][$cell]['CAPTION']?>
                    </div>
                    <div class="bxr-detail-tab-content">
                        <?include($tab);?>
                    </div>
                </div>
            <?endif;?>
            <?if ($firstTab) $firstTab = false;?>
        <?endforeach;?>

        <?if($arResult["PROPERTIES"]["SHOW_GLOVES_TAB"]["VALUE_XML_ID"] == "Y"):?>
            <?$cell++?>
            <div class="bxr-detail-tab<?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs')?" bxr-detail-tab-shadow":""?>" data-tab="<?=$cell?>"<?if($firstTab) echo ' style="display: block"'?>>
                <div class="bxr-detail-tab-title hidden-sm hidden-md hidden-lg">
                    <?=GetMessage("BXR_TAB_SIZE");?>
                </div>
                <div class="bxr-detail-tab-content">
                    <?include($_SERVER['DOCUMENT_ROOT']."/include/glove.php");?>
                </div>
            </div>
        <?endif;?>

        <?if(!empty($AUDIO)):?>
            <?$cell++?>
            <div class="bxr-detail-tab<?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs')?" bxr-detail-tab-shadow":""?>" data-tab="<?=$cell?>"<?if($firstTab) echo ' style="display: block"'?>>
                <div class="bxr-detail-tab-title hidden-sm hidden-md hidden-lg">
                   <?=GetMessage("BXR_TAB_AUDIO");?>
                </div>
                <div class="bxr-detail-tab-content">

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">

                            <? foreach ($AUDIO AS $item) {

                                $info = CFile::GetFileArray($item);
                                $path = $info['SRC'];
                                $path_name = $info['ORIGINAL_NAME'];
                                $arr = explode('.', $path_name);
                                $path_name = $arr[0];
                                ?>

                                <div class="main-stats__player">
                                    <div class="wrap_dokDw">
                                        <p><?= $path_name ?></p>
                                    </div>
                                    <div class="audio__container">
                                        <audio controls="">
                                            <source src="<?= $path ?>" type="audio/mpeg">
                                        </audio>

                                        <!--<a href="/upload/iblock/cbe/cbe42ee85cf1fc72e3eb8052827092ec.mp3" class="download" target="_blank" download="female_mezzo_soprano_mk105.mp3">
                                            <img style="width:30px;" loading="lazy" decoding="async" src="/local/templates/oktavatula/img/svg/download.svg" alt="download">
                                        </a>-->
                                    </div>
                                </div>

                            <? } ?>

                        </div>
                    </div>

                </div>
            </div>
        <?endif;?>

        <?if(!empty($DOCS)):?>
            <?$cell++?>
            <div class="bxr-detail-tab<?=($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs')?" bxr-detail-tab-shadow":""?>" data-tab="<?=$cell?>"<?if($firstTab) echo ' style="display: block"'?>>
                <div class="bxr-detail-tab-title hidden-sm hidden-md hidden-lg">
                    <?=GetMessage("BXR_TAB_DOCS");?>
                </div>
                <div class="bxr-detail-tab-content">
                    <div class="row">
                        <? foreach ($DOCS as $i=>$item) {
                            $info = CFile::GetFileArray($item);
                            $anchor = trim((string)($DOCS_DESCRIPTIONS[$i] ?? ''));
                            if ($anchor === '') {
                                $anchor = GetMessage("BXR_TAB_DOC") . ' ' . ($i + 1);
                            }
                            ?>
							<p><a href="<?=htmlspecialcharsbx($info['SRC'])?>" target="_blank" rel="noopener noreferrer"><?=htmlspecialcharsbx($anchor)?></a></p>
                       <? } ?>
                    </div>
                </div>
            </div>
        <?endif;?>

    </div>
</div>
<?if ($arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'tabs' || $arParams['BXR_DETAIL_TABS']['BXR_DETAIL_TAB_VIEW'] == 'links') {?>
    <script>
    $(document).ready(function() {
        var maxLength = parseInt($('.bxr-detail-tabs').outerWidth());
        var curLength = 0; var tabCnt = 0;
        for (i=$('.bxr-detail-tab-div').length-1;i>-1;i--) {
            curLength += (parseInt($($('.bxr-detail-tab-div')[i]).outerWidth()));
            tabCnt++;
            curLength += 10;
            if (curLength >= maxLength) break;
        }
        prevBtn = '<button type="button" class="slick-prev slick-arrow slick-tabs-arrow slick-tabs-arrow-prev <?=($arParams["BXR_DETAIL_TABS"]["BXR_DETAIL_TAB_VIEW"] == 'tabs')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?> fa fa-chevron-left"></button>';
        nextBtn = '<button type="button" class="slick-prev slick-arrow slick-tabs-arrow slick-tabs-arrow-next <?=($arParams["BXR_DETAIL_TABS"]["BXR_DETAIL_TAB_VIEW"] == 'tabs')?" bxr-color bxr-color-dark-hover":" bxr-border-color-hover bxr-font-color-hover"?> fa fa-chevron-right"></button>';
        $('.bxr-detail-tabs').slick({
                dots: false,
                infinite: false,
                speed: 300,
                slidesToShow: tabCnt,
                centerMode: false,
                variableWidth: true,
                prevArrow: prevBtn,
                nextArrow: nextBtn,
//                slide: 'li'
        });
    });
    </script>
<?}?>
