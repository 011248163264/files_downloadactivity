<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesDownloadActivity\Activity;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\Files\File;
use OCP\Preview\BeforePreviewFetchedEvent;

/** @implements IEventListener<BeforePreviewFetchedEvent> */
class PreviewListener implements IEventListener {
	public function __construct(
		private Listener $listener,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof BeforePreviewFetchedEvent) {
			return;
		}
		if ($event->getWidth() <= 250 && $event->getHeight() <= 250) {
			return;
		}
		$file = $event->getNode();
		if (!$file instanceof File) {
			return;
		}
		$path = self::relativeFilePath($file->getPath());
		if ($path !== null) {
			$this->listener->readFile($path);
		}
	}

	public static function relativeFilePath(string $path): ?string {
		$parts = explode('/', $path, 4);
		if (count($parts) !== 4 || $parts[0] !== '' || $parts[1] === '' || $parts[2] !== 'files' || $parts[3] === '') {
			return null;
		}
		return $parts[3];
	}
}
