<!--
  - SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Validation and maintenance: 2.0.0-rc.3

This is an unofficial test release. Compatibility targets are Nextcloud 30, 31, 32, 33, 34 and 35. Actual installation and download behavior on all six versions must be validated before declaring the release stable. Use a disposable instance with the Activity and Files Sharing apps enabled. Do not interpret the activity as a proof of a completed transfer: the original design also records reads and large previews.

## Local checks performed during preparation

- All supplied and changed PHP files parsed successfully using PHP 8.4.24.
- Standalone preview checks (`php tests/smoke.php`) passed (17 cases), using minimal test doubles.
- App metadata XML and archive layout checked; no live Nextcloud instance, Composer/PHPUnit or signing credentials available.
- Real PHPUnit tests, static analysis, code-style checks, official schema validation and all server versions remain unverified locally.

## Reported server test

RC.1: user reported installation and initial download checks working on NextCloudPi, Nextcloud 34.0.6, PHP CLI 8.5.13. No detailed per-scenario report was supplied. RC.3 changes runtime filtering and needs new installation/upgrade testing.

## CI and manual acceptance tests

GitHub Actions is configured for stable30–35 on PHP 8.3, extra PHP 8.5 jobs for stable34/35. These jobs have not been run here. The PHPUnit tests cover preview filtering and activity publication with mock dependencies, as well as existing container tests. They do not replace end-to-end testing. Existing OCP static analysis and lint workflows are retained; dependency updates may be necessary before they pass. The release workflow builds unsigned artifacts only; official app-store publishing requires a maintainer identity, certificate and tokens. Verify the intended fork repository exists before publishing.

For each major version, test the latest patch level and a supported PHP version; also run NC35 on PHP 8.4 and 8.5 where available. Record exact versions and results. Use the same test data, owner `alice`, recipient `bob`, and a separate group.

| Scenario | Expected behavior |
| --- | --- |
| Install clean or update from 1.18.1 | App enables without `--force`, existing activity history and settings remain |
| Download Alice's shared file as Bob via browser | Alice sees an activity with Bob and the original file path |
| Bob renames the incoming share before downloading | Activity still uses Alice's original path |
| Alice has not logged in since server start | Owner path is still resolved (validates removal of internal mount initialization) |
| Shared folder / group share | Correct local owner and path; test both ZIP and single-file downloads |
| Download with WebDAV, desktop sync, Android/iOS | Correct client label for known agents; generic clients retain browser fallback |
| Small preview at 250x250 | No activity from the preview listener |
| Large preview | Known preview routes suppressed even for large previews; other routes may still record reads |
| Own file or .part file | No shared-download activity |
| Public link / remote share | No duplicate logging by this app; core sharing behavior unchanged |
| File removed, missing owner or invalid path | No download failure caused by the app |
| Concurrent downloads, repeated reads, large previews | Inspect duplicates and performance; deduplication within one listener instance only; cross-request duplicates remain |
| Activity disabled in personal settings | Honor existing Nextcloud Activity settings |
| Existing activities after upgrade | Old records still render correctly; links open the right files |

## API decisions

- Keep `OCP\Util::connectHook('OC_Filesystem', 'read', ...)` in one place. It is deprecated but still exists in the stable35 source, and WebDAV reads use the legacy View. Direct-download events are not assumed to be equivalent to all reads. Investigate future replacement when full read coverage is available.
- Preview listener uses `IRegistrationContext::registerEventListener` with `BeforePreviewFetchedEvent` (available before NC30).
- Owner resolution uses `IRootFolder::getUserFolder` and `getById` instead of directly calling `OC\Files\Filesystem::initMountPoints`. The stable30 and stable35 source uses lazy user folders and the root node API supports lazy mount initialization; validate cold-owner and external-storage paths in practice.
- `UnknownActivityException` exists since NC30 and is used by the provider for unknown events.
- Existing remote/public-share behavior is intentionally unchanged. This app is intended for local authenticated sharing, not comprehensive access auditing.
- No database migrations or new dependencies. Existing app id, type, subject keys, license and translations preserved.

When adding support for a new Nextcloud release, consult its critical changes, run the real server matrix and manual checklist, then confirm the max-version after validation (experimental targets must be documented). The explicit test matrix must be extended as well. Prefer public OCP APIs and keep legacy hook handling isolated. Do not globally disable integrity checking or bypass version checks.

## Deployment notes

The test archive is unsigned. Use a test installation and back up the existing app directory, database and configuration. Store the old directory **outside** all Nextcloud app paths. Extract the archive into a configured writable app directory with the exact folder name `files_downloadactivity`, apply your normal ownership/permission policy, run `occ upgrade` if required and `occ app:enable files_downloadactivity`. Check the Nextcloud log and activity stream. Do not treat a successful `app:enable` as proof that download events work. If rolling back an upgraded system, restore a consistent database/configuration backup and old app files rather than attempting an unsupported application downgrade. Do not delete the app via `occ app:remove` merely to upgrade it.
