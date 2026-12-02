<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesDownloadActivity\AppInfo;

use OCA\FilesDownloadActivity\Activity\Listener;
use OCA\FilesDownloadActivity\Activity\PreviewListener;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\Preview\BeforePreviewFetchedEvent;
use OCP\Server;
use OCP\Util;

class Application extends App implements IBootstrap {
	public const APP_ID = 'files_downloadactivity';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	public function register(IRegistrationContext $context): void {
		$context->registerEventListener(BeforePreviewFetchedEvent::class, PreviewListener::class);
	}

	public function boot(IBootContext $context): void {
		// The legacy read hook also covers WebDAV and sync clients.
		Util::connectHook('OC_Filesystem', 'read', $this, 'listenReadFile');
	}

	public function listenReadFile(array $params): void {
		$path = $params['path'] ?? null;
		if (is_string($path) && $path !== '') {
			Server::get(Listener::class)->readFile($path);
		}
	}
}
