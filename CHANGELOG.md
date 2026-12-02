<!--
  - SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Changelog

## 2.0.0-rc.3 (2026-12-02)

- Target Nextcloud 30–35 only; remove development master CI job.
- Identify 011248163264 as fork maintainer; preserve original authors and copyright.
- Suppress known preview endpoint reads (#122, mitigation; live tests pending).
- Deduplicate successful publications per listener instance, actor, owner and file ID (#47, partial; separate HTTP requests are not deduplicated).
- Document all nine upstream open issues and acceptance tests.

## 2.0.0-rc.2 (2026-12-02, unofficial release candidate)

- Preserve the RC.1 runtime code and translations, reported working on Nextcloud 34.0.6 / PHP 8.5.13.
- Declare experimental Nextcloud 36 compatibility and add a development-branch CI job; no claim of verified 36 support.
- Add PHP 8.5 server test jobs for Nextcloud 34 and 35.
- Add copyright and upstream attribution, installation/rollback guidance, contribution and release checklists.
- Replace upstream-only release automation with unsigned fork build artifacts. No automatic app-store publication.
- Keep existing personal activity settings; no Team Folders integration or schema changes.

## 2.0.0-rc.1 (unofficial compatibility preview)

- Extend declared compatibility from Nextcloud 30–31 to 30–35, pending server validation.
- Register preview handling using a dedicated typed event listener; validate node type and relative path.
- Keep the legacy read hook to avoid losing WebDAV/sync coverage; validate its payload before processing.
- Resolve the owner through public filesystem APIs rather than directly initializing mounts with a private API.
- Handle missing owners and permission/path failures gracefully; use standard exception context in logging.
- Reject unknown activity events using the public exception introduced in NC30.
- Add preview and publication regression tests, an explicit server matrix, and a maintainer test plan.
- Preserve app ID, activity keys, translations, existing license and settings. No schema changes.
- Use ordinary hosted GitHub runners and disable automatic dependency approval outside upstream.
