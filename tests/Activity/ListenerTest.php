<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesDownloadActivity\Tests\Activity;

use OCA\FilesDownloadActivity\Activity\Listener;
use OCA\FilesDownloadActivity\Activity\Provider;
use OCA\FilesDownloadActivity\CurrentUser;
use OCP\Activity\IEvent;
use OCP\Activity\IManager;
use OCP\Files\File;
use OCP\Files\Folder;
use OCP\Files\IRootFolder;
use OCP\Files\Storage\IStorage;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\IUser;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class ListenerTest extends TestCase {
	private function createListener(IRootFolder $root, IManager $manager, ?string $uid): Listener {
		$currentUser = $this->createMock(CurrentUser::class);
		$currentUser->method('getUID')->willReturn($uid);
		$currentUser->method('getUserIdentifier')->willReturn($uid ?? '');
		$request = $this->createMock(IRequest::class);
		$request->method('isUserAgent')->willReturn(false);
		$request->method('getPathInfo')->willReturn('/remote.php/dav/files/bob/photo.jpg');
		$url = $this->createMock(IURLGenerator::class);
		$url->method('linkToRouteAbsolute')->willReturn('https://example.invalid/index.php/apps/files');
		return new Listener($request, $manager, $url, $root, $currentUser, $this->createMock(LoggerInterface::class));
	}

	/** @dataProvider ignoredReads */
	public function testIgnoredReadDoesNotResolveNode(string $path, ?string $uid): void {
		$root = $this->createMock(IRootFolder::class);
		$root->expects(self::never())->method('getUserFolder');
		$manager = $this->createMock(IManager::class);
		$manager->expects(self::never())->method('publish');
		$this->createListener($root, $manager, $uid)->readFile($path);
	}

	public static function ignoredReads(): array {
		return [['/photo.jpg.part', 'bob'], ['/photo.jpg', null]];
	}

	public function testOwnFileDoesNotPublish(): void {
		$owner = $this->createMock(IUser::class);
		$owner->method('getUID')->willReturn('bob');
		$file = $this->createMock(File::class);
		$file->method('getOwner')->willReturn($owner);
		$file->method('getId')->willReturn(42);
		$folder = $this->createMock(Folder::class);
		$folder->method('get')->willReturn($file);
		$root = $this->createMock(IRootFolder::class);
		$root->expects(self::once())->method('getUserFolder')->with('bob')->willReturn($folder);
		$manager = $this->createMock(IManager::class);
		$manager->expects(self::never())->method('publish');
		$this->createListener($root, $manager, 'bob')->readFile('/photo.jpg');
	}

	public function testSharedFileUsesOriginalOwnersPath(): void {
		$owner = $this->createMock(IUser::class);
		$owner->method('getUID')->willReturn('alice');
		$storage = $this->createMock(IStorage::class);
		$storage->method('instanceOfStorage')->willReturn(false);
		$shared = $this->createMock(File::class);
		$shared->method('getOwner')->willReturn($owner);
		$shared->method('getStorage')->willReturn($storage);
		$shared->method('getId')->willReturn(42);
		$original = $this->createMock(File::class);
		$original->method('getPath')->willReturn('/alice/files/docs/photo.jpg');
		$original->method('getId')->willReturn(42);
		$recipientFolder = $this->createMock(Folder::class);
		$recipientFolder->expects(self::exactly(2))->method('get')->with('/renamed.jpg')->willReturn($shared);
		$ownerFolder = $this->createMock(Folder::class);
		$ownerFolder->method('getPath')->willReturn('/alice/files');
		$ownerFolder->expects(self::exactly(2))->method('getById')->with(42)->willReturn([$original]);
		$root = $this->createMock(IRootFolder::class);
		$root->method('getUserFolder')->willReturnMap([['bob', $recipientFolder], ['alice', $ownerFolder]]);
		$event = $this->createMock(IEvent::class);
		foreach (['setTimestamp', 'setLink'] as $method) {
			$event->method($method)->willReturnSelf();
		}
		$event->expects(self::once())->method('setApp')->with('files_downloadactivity')->willReturnSelf();
		$event->expects(self::once())->method('setType')->with('file_downloaded')->willReturnSelf();
		$event->expects(self::once())->method('setAffectedUser')->with('alice')->willReturnSelf();
		$event->expects(self::once())->method('setAuthor')->with('bob')->willReturnSelf();
		$event->expects(self::once())->method('setSubject')->with(Provider::SUBJECT_SHARED_FILE_DOWNLOADED, [[42 => '/docs/photo.jpg'], 'bob', 'web'])->willReturnSelf();
		$event->expects(self::once())->method('setObject')->with('files', 42, '/docs/photo.jpg')->willReturnSelf();
		$manager = $this->createMock(IManager::class);
		$manager->method('generateEvent')->willReturn($event);
		$manager->expects(self::once())->method('publish')->with($event);
		$listener = $this->createListener($root, $manager, 'bob');
		$listener->readFile('/renamed.jpg');
		$listener->readFile('/renamed.jpg');
	}
}
