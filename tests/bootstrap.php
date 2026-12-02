<?php

/**
 * SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

if (!defined('PHPUNIT_RUN')) {
	define('PHPUNIT_RUN', 1);
}

require_once __DIR__ . '/../../../lib/base.php';

// Modern Nextcloud test autoloader with legacy fallback.
$testAutoload = \OC::$SERVERROOT . '/tests/autoload.php';

if (is_file($testAutoload)) {
	require_once $testAutoload;
} else {
	\OC::$loader->addValidRoot(\OC::$SERVERROOT . '/tests');
}

// Load the app under test.
\OCP\Server::get(\OCP\App\IAppManager::class)
	->loadApp('files_downloadactivity');

\OC_Hook::clear();
