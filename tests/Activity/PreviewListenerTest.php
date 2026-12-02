<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesDownloadActivity\Tests\Activity;

use OCA\FilesDownloadActivity\Activity\Listener;
use OCA\FilesDownloadActivity\Activity\PreviewListener;
use OCP\EventDispatcher\Event;
use OCP\Files\File;
use OCP\IPreview;
use OCP\Preview\BeforePreviewFetchedEvent;
use PHPUnit\Framework\TestCase;

class PreviewListenerTest extends TestCase {
	/** @dataProvider previewCases */
	public function testPreview(string $path, int $width, int $height, ?string $expected): void {
		$listener = $this->createMock(Listener::class);
		if ($expected === null) {
			$listener->expects(self::never())->method('readFile');
		} else {
			$listener->expects(self::once())->method('readFile')->with($expected);
		}
		$file = $this->createMock(File::class);
		$file->method('getPath')->willReturn($path);
		(new PreviewListener($listener))->handle(new BeforePreviewFetchedEvent($file, $width, $height, false, IPreview::MODE_FILL));
	}

	public static function previewCases(): array {
		return [
			['/alice/files/photo.jpg', 250, 250, null],
			['/alice/files/photo.jpg', 251, 250, 'photo.jpg'],
			['/alice/files/folder/photo.jpg', 250, 251, 'folder/photo.jpg'],
			['/alice/files_trashbin/photo.jpg', 512, 512, null],
			['/alice/files/', 512, 512, null],
			['/alice/files', 512, 512, null],
			['//files/photo.jpg', 512, 512, null],
		];
	}

	public function testUnrelatedEventIsIgnored(): void {
		$listener = $this->createMock(Listener::class);
		$listener->expects(self::never())->method('readFile');
		(new PreviewListener($listener))->handle(new Event());
	}
}
