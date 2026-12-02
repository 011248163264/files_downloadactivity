<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesDownloadActivity\Activity;

final class ReadPolicy {
	public static function isPreviewRoute(string $path): bool {
		return preg_match('~^/(?:index\.php/)?(?:core/preview(?:/|$)|apps/files/api/v1/thumbnail(?:/|$))~D', $path) === 1;
	}
}
