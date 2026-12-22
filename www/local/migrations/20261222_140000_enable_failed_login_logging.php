<?php

declare(strict_types=1);

use Bitrix\Main\Config\Option;
use Bitrix\Main\DB\Connection;

return static function (Connection $connection): void {
    Option::set('main', 'event_log_login_fail', 'Y');
    echo "Failed login event logging is enabled.\n";
};
