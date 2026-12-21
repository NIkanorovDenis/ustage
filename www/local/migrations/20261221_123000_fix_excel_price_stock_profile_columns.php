<?php

declare(strict_types=1);

use Bitrix\Main\DB\Connection;

return static function (Connection $connection): void {
    $profileTableExists = (int) $connection->queryScalar(
        "SELECT COUNT(*) FROM information_schema.tables "
        . "WHERE table_schema = DATABASE() AND table_name = 'b_kdaimportexcel_profile'"
    );
    if ($profileTableExists === 0) {
        echo "KDA ImportExcel profile table is absent; nothing to update.\n";
        return;
    }

    $connection->queryExecute(
        'CREATE TABLE IF NOT EXISTS ustage_kda_profile_backup ('
        . 'profile_id INT NOT NULL PRIMARY KEY,'
        . 'profile_name VARCHAR(255) NOT NULL,'
        . 'params MEDIUMTEXT NOT NULL,'
        . 'backed_up_at DATETIME NOT NULL,'
        . 'reason VARCHAR(255) NOT NULL'
        . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $helper = $connection->getSqlHelper();
    $profiles = [
        12 => 'Цены Товары',
        19 => 'Выгрузка остатков',
    ];
    $oldMapping = [
        'ICAT_STORE5_AMOUNT',
        'ICAT_PRICE1_PRICE',
        'IP_PROP1553',
        '',
        '',
        '',
    ];
    $newMapping = [
        'IP_PROP1553',
        '',
        '',
        '',
        'ICAT_PRICE1_PRICE',
        'ICAT_STORE5_AMOUNT',
    ];

    foreach ($profiles as $profileId => $expectedName) {
        $profile = $connection->query(
            'SELECT ID, NAME, PARAMS FROM b_kdaimportexcel_profile WHERE ID = ' . $profileId
        )->fetch();
        if (!$profile) {
            echo "KDA profile {$profileId} is absent; skipped.\n";
            continue;
        }
        if ((string) $profile['NAME'] !== $expectedName) {
            throw new RuntimeException(
                "KDA profile {$profileId} has unexpected name: {$profile['NAME']}"
            );
        }

        $encoded = (string) $profile['PARAMS'];
        $serialized = base64_decode(ltrim($encoded, '='), true);
        $params = $serialized === false
            ? false
            : @unserialize($serialized, ['allowed_classes' => false]);
        if (!is_array($params) || !isset($params['SETTINGS']['FIELDS_LIST'])) {
            throw new RuntimeException("Cannot decode KDA profile {$profileId} settings.");
        }

        $fieldLists = $params['SETTINGS']['FIELDS_LIST'];
        if (!is_array($fieldLists) || count($fieldLists) !== 1 || !is_array($fieldLists[0])) {
            throw new RuntimeException("KDA profile {$profileId} has unexpected sheet settings.");
        }
        if ($fieldLists[0] === $newMapping) {
            echo "KDA profile {$profileId} already uses the current column mapping.\n";
            continue;
        }
        if ($fieldLists[0] !== $oldMapping) {
            echo "KDA profile {$profileId} uses another column mapping; safely skipped.\n";
            continue;
        }

        $backupExists = (int) $connection->queryScalar(
            'SELECT COUNT(*) FROM ustage_kda_profile_backup WHERE profile_id = ' . $profileId
        );
        if ($backupExists === 0) {
            $connection->queryExecute(
                'INSERT INTO ustage_kda_profile_backup '
                . '(profile_id, profile_name, params, backed_up_at, reason) VALUES ('
                . $profileId . ", '" . $helper->forSql($expectedName) . "', '"
                . $helper->forSql($encoded) . "', NOW(), '"
                . $helper->forSql('Columns changed to A=article, E=price, F=stock') . "')"
            );
        }

        $params['SETTINGS']['FIELDS_LIST'][0] = $newMapping;
        $updated = '=' . base64_encode(serialize($params));
        $connection->queryExecute(
            "UPDATE b_kdaimportexcel_profile SET PARAMS = '"
            . $helper->forSql($updated) . "' WHERE ID = " . $profileId
        );

        echo "KDA profile {$profileId} ({$expectedName}) column mapping updated.\n";
    }
};
