<?php

declare(strict_types=1);

use Bitrix\Main\DB\Connection;
use Bitrix\Main\Loader;

return static function (Connection $connection): void {
    if (!Loader::includeModule('iblock')) {
        throw new RuntimeException('Cannot load iblock module.');
    }

    $iblockId = 32;
    $parentSectionId = 2107;
    $parent = CIBlockSection::GetList(
        [],
        ['IBLOCK_ID' => $iblockId, 'ID' => $parentSectionId],
        false,
        ['ID', 'NAME', 'ACTIVE']
    )->Fetch();
    if (!$parent || $parent['NAME'] !== 'Генераторы спецэффектов') {
        throw new RuntimeException('Expected parent section 2107 was not found.');
    }

    $sectionApi = new CIBlockSection();
    foreach ([3147 => 'Имитация пламени', 3155 => 'Система сброса занавеса'] as $sectionId => $name) {
        $section = CIBlockSection::GetList(
            [],
            ['IBLOCK_ID' => $iblockId, 'ID' => $sectionId],
            false,
            ['ID', 'NAME', 'ACTIVE']
        )->Fetch();
        if (!$section || $section['NAME'] !== $name) {
            throw new RuntimeException("Expected section {$sectionId} ({$name}) was not found.");
        }
        if ($section['ACTIVE'] !== 'Y' && !$sectionApi->Update($sectionId, ['ACTIVE' => 'Y'])) {
            throw new RuntimeException("Cannot activate section {$sectionId}: " . $sectionApi->LAST_ERROR);
        }
    }

    $fireSection = CIBlockSection::GetList(
        [],
        [
            'IBLOCK_ID' => $iblockId,
            'SECTION_ID' => $parentSectionId,
            '=CODE' => 'generatory-ognya',
        ],
        false,
        ['ID', 'NAME', 'ACTIVE']
    )->Fetch();
    if ($fireSection) {
        $fireSectionId = (int) $fireSection['ID'];
        if (!$sectionApi->Update($fireSectionId, [
            'ACTIVE' => 'Y',
            'NAME' => 'Генераторы огня',
            'IBLOCK_SECTION_ID' => $parentSectionId,
            'UF_SHOW_IN' => 1,
            'UF_META_H1' => 'Генераторы огня',
        ])) {
            throw new RuntimeException('Cannot update fire generators section: ' . $sectionApi->LAST_ERROR);
        }
    } else {
        $fireSectionId = (int) $sectionApi->Add([
            'IBLOCK_ID' => $iblockId,
            'IBLOCK_SECTION_ID' => $parentSectionId,
            'ACTIVE' => 'Y',
            'SORT' => 500,
            'NAME' => 'Генераторы огня',
            'CODE' => 'generatory-ognya',
            'UF_SHOW_IN' => 1,
            'UF_META_H1' => 'Генераторы огня',
        ]);
        if ($fireSectionId <= 0) {
            throw new RuntimeException('Cannot create fire generators section: ' . $sectionApi->LAST_ERROR);
        }
    }

    $invaskProductId = 26678;
    $product = CIBlockElement::GetList(
        [],
        ['IBLOCK_ID' => $iblockId, 'ID' => $invaskProductId],
        false,
        false,
        ['ID', 'NAME', 'PROPERTY_CML2_ARTICLE', 'PROPERTY_UPLOADED_FROM_PAGE']
    )->Fetch();
    if (
        !$product
        || (string) $product['PROPERTY_CML2_ARTICLE_VALUE'] !== '8058'
        || strpos((string) $product['PROPERTY_UPLOADED_FROM_PAGE_VALUE'], 'invask.ru/product/8058') === false
    ) {
        throw new RuntimeException('Invask product 26678 does not match the expected source product 8058.');
    }
    CIBlockElement::SetPropertyValuesEx($invaskProductId, $iblockId, ['PRICE_FROZEN' => false]);

    if (defined('BX_COMP_MANAGED_CACHE')) {
        $GLOBALS['CACHE_MANAGER']->ClearByTag('iblock_id_' . $iblockId);
    }

    echo "Catalog sections ready; fire generators section: {$fireSectionId}.\n";
    echo "Invask product 26678 price is no longer frozen.\n";
};
