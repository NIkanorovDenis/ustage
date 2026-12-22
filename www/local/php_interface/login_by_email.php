<?php

declare(strict_types=1);

use Bitrix\Main\Application;
use Bitrix\Main\Security\Password;

AddEventHandler('main', 'OnBeforeUserLogin', 'ustageResolveLoginByEmail');

/**
 * Allows customers to use either their Bitrix login or email address.
 *
 * An email can belong to several legacy accounts. In that case the submitted
 * password is checked only to select the matching login; CUser::Login still
 * performs the actual authentication, CAPTCHA and account-policy checks.
 */
function ustageResolveLoginByEmail(array &$authFields): void
{
    $identifier = trim((string) ($authFields['LOGIN'] ?? ''));
    if ($identifier === '' || strpos($identifier, '@') === false) {
        return;
    }

    $connection = Application::getConnection();
    $helper = $connection->getSqlHelper();
    $escapedIdentifier = $helper->forSql($identifier);

    // Preserve native behaviour when an account really uses an email-shaped login.
    $exactLoginExists = (int) $connection->queryScalar(
        "SELECT COUNT(*) FROM b_user WHERE LOGIN = '{$escapedIdentifier}' "
        . "AND (EXTERNAL_AUTH_ID IS NULL OR EXTERNAL_AUTH_ID = '')"
    );
    if ($exactLoginExists > 0) {
        return;
    }

    $result = $connection->query(
        "SELECT ID, LOGIN, PASSWORD FROM b_user WHERE EMAIL = '{$escapedIdentifier}' "
        . "AND ACTIVE = 'Y' AND BLOCKED <> 'Y' "
        . "AND (EXTERNAL_AUTH_ID IS NULL OR EXTERNAL_AUTH_ID = '') "
        . 'ORDER BY ID ASC'
    );

    $candidates = [];
    while ($user = $result->fetch()) {
        $candidates[] = $user;
    }

    if (count($candidates) === 1) {
        $authFields['LOGIN'] = (string) $candidates[0]['LOGIN'];
        return;
    }

    if (count($candidates) < 2 || ($authFields['PASSWORD_ORIGINAL'] ?? 'Y') !== 'Y') {
        return;
    }

    $password = (string) ($authFields['PASSWORD'] ?? '');
    $matchedLogin = null;
    foreach ($candidates as $candidate) {
        if (!Password::equals((string) $candidate['PASSWORD'], $password, true)) {
            continue;
        }

        // Do not choose arbitrarily if duplicate accounts share the same password.
        if ($matchedLogin !== null) {
            return;
        }
        $matchedLogin = (string) $candidate['LOGIN'];
    }

    if ($matchedLogin !== null) {
        $authFields['LOGIN'] = $matchedLogin;
    }
}
