<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * Standalone regression checks using minimal test doubles, not a server test.
 * Run only in a separate CLI process, never inside Nextcloud.
 */

namespace OCP\EventDispatcher {
	class Event {
	}
	interface IEventListener {
		public function handle(Event $event): void;
	}
}

namespace OCP\Files {
	interface File {
		public function getPath(): string;
	}
}

namespace OCP\Preview {
	class BeforePreviewFetchedEvent extends \OCP\EventDispatcher\Event {
		public function __construct(
			private object $node,
			private int $width,
			private int $height,
		) {
		}
		public function getNode(): object {
			return $this->node;
		}
		public function getWidth(): int {
			return $this->width;
		}
		public function getHeight(): int {
			return $this->height;
		}
	}
}

namespace OCA\FilesDownloadActivity\Activity {
	class Listener {
		public array $paths = [];
		public function readFile(string $path): void {
			$this->paths[] = $path;
		}
	}
}

namespace {
	use OCA\FilesDownloadActivity\Activity\Listener;
	use OCA\FilesDownloadActivity\Activity\PreviewListener;
	use OCP\EventDispatcher\Event;
	use OCP\Files\File;
	use OCP\Preview\BeforePreviewFetchedEvent;

	require __DIR__ . '/../lib/Activity/PreviewListener.php';
	$count = 0;
	foreach ([
		['/alice/files/image.jpg', 250, 250, []],
		['/alice/files/image.jpg', 251, 250, ['image.jpg']],
		['/alice/files/docs/image.jpg', 250, 251, ['docs/image.jpg']],
		['/alice/files/Grüße.jpg', 512, 512, ['Grüße.jpg']],
		['/alice/files_trashbin/image.jpg', 512, 512, []],
		['/alice/files/', 512, 512, []],
		['/alice/files', 512, 512, []],
		['//files/image.jpg', 512, 512, []],
		['alice/files/image.jpg', 512, 512, []],
	] as [$path, $width, $height, $expected]) {
		$listener = new Listener();
		$file = new class($path) implements File {
			public function __construct(
				private string $path,
			) {
			}
			public function getPath(): string {
				return $this->path;
			}
		};
		(new PreviewListener($listener))->handle(new BeforePreviewFetchedEvent($file, $width, $height));
		if ($listener->paths !== $expected) {
			throw new \RuntimeException('Preview regression for ' . $path);
		}
		$count++;
	}
	$listener = new Listener();
	$preview = new PreviewListener($listener);
	$preview->handle(new Event());
	$preview->handle(new BeforePreviewFetchedEvent(new \stdClass(), 512, 512));
	if ($listener->paths !== []) {
		throw new \RuntimeException('Unexpected event was logged');
	}
	$count += 2;
	require __DIR__ . '/../lib/Activity/ReadPolicy.php';
	foreach ([
		'/core/preview' => true,
		'/index.php/core/preview' => true,
		'/apps/files/api/v1/thumbnail/100/100/foo' => true,
		'/core/previewExtra' => false,
		'/remote.php/dav/files/bob/core/preview' => false,
		'/apps/files/ajax/download.php' => false,
	] as $route => $expected) {
		if (\OCA\FilesDownloadActivity\Activity\ReadPolicy::isPreviewRoute($route) !== $expected) {
			throw new \RuntimeException('Route regression: ' . $route);
		}
		$count++;
	}
	echo "$count standalone checks passed.\n";
}
