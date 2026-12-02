<!--
  - SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->

> [!NOTE]
> **Development Status**
>
> This project is a community-maintained fork of the
> original Nextcloud Files Download Activity app.
>
> - **Current version:** 2.0.0-rc.3
> - **Target compatibility:** Nextcloud 30–35
> - **Initial testing (RC.1):** Nextcloud 34.0.6 / PHP 8.5.13
> - **Maintainer:** [011248163264](https://github.com/011248163264)
> - **License:** AGPL-3.0-or-later
>
> This release candidate is currently unsigned and
> has not yet been officially published in the
> Nextcloud App Store.
>
> Latest releses: https://github.com/011248163264/files_downloadactivity/releases
>
> See the [upstream maintenance notice](https://github.com/nextcloud/files_downloadactivity/issues/135).
# Activities for shared file downloads

Original project: [nextcloud/files_downloadactivity](https://github.com/nextcloud/files_downloadactivity). See [COPYRIGHT.md](COPYRIGHT.md) and [AUTHORS.md](AUTHORS.md).

Creates activities for downloads of files that were shared with other users or a group

![Shared file was downloaded by user via the web interface](docs/screenshot.png)

The feature is controllable via the `A local shared file or folder was downloaded` setting on the personal page.


Maintainer: [011248163264](https://github.com/011248163264). Planned repository: https://github.com/011248163264/files_downloadactivity. See [issue review](docs/ISSUES.md).

## Maintenance

- `lib/AppInfo/Application.php`: bootstrap and legacy read-hook adapter.
- `lib/Activity/PreviewListener.php`: typed preview event handling.
- `lib/Activity/Listener.php`: resolve the local owner and publish activity using public APIs.
- `lib/Activity/Provider.php` and `Setting.php`: preserve existing activities, strings and settings.
- `php tests/smoke.php`: run lightweight preview regression checks without dependencies.
- `composer run test:unit`: run PHPUnit in an installed Nextcloud server tree with development dependencies available.
- `.github/workflows/phpunit-sqlite.yml`: server matrix for stable30–35; PHP 8.5 on 34/35.
- `make appstore`: build unsigned ZIP and tarball; use the app id as directory name when installing.

Read [TESTING.md](docs/TESTING.md) before deployment or publishing. The existing Composer lock is the upstream development baseline; refresh development dependencies and verify CI on a maintained fork. No Composer packages are required at runtime.

## Scope and installation

This app handles local authenticated shared-file reads, not a complete audit trail or proof of completed downloads. Team Folders are outside its scope; public links remain handled by Nextcloud core. No separate settings page is added. See [INSTALL.md](INSTALL.md) and [CONTRIBUTING.md](CONTRIBUTING.md).
