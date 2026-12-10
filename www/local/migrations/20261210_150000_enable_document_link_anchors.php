<?php

declare(strict_types=1);

use Bitrix\Main\DB\Connection;
use Bitrix\Main\Loader;

return static function (Connection $connection): void {
    if (!Loader::includeModule('iblock')) {
        throw new RuntimeException('Cannot load iblock module.');
    }

    $iblockId = 32;
    $propertyId = 2180;
    $property = CIBlockProperty::GetList(
        [],
        ['IBLOCK_ID' => $iblockId, 'ID' => $propertyId]
    )->Fetch();

    if (
        !$property
        || $property['CODE'] !== 'DOCS'
        || $property['PROPERTY_TYPE'] !== 'F'
        || $property['MULTIPLE'] !== 'Y'
    ) {
        throw new RuntimeException('Expected multiple file property DOCS (2180) was not found.');
    }

    $propertyApi = new CIBlockProperty();
    if (!$propertyApi->Update($propertyId, [
        'WITH_DESCRIPTION' => 'Y',
        'HINT' => 'В поле «Описание» укажите текст ссылки во вкладке «Документы», например «Спецификация».',
    ])) {
        throw new RuntimeException('Cannot enable document anchors: ' . $propertyApi->LAST_ERROR);
    }

    if (defined('BX_COMP_MANAGED_CACHE')) {
        $GLOBALS['CACHE_MANAGER']->ClearByTag('iblock_id_' . $iblockId);
    }

    echo "Document descriptions are enabled and used as link anchors.\n";
};
