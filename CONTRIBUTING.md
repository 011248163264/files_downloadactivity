<!-- SPDX-FileCopyrightText: 2026 files_downloadactivity contributors -->
<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
# Contributing and releasing

Keep the original app ID, activity subjects, translations and public APIs. Isolate legacy hooks and do not replace them without browser/WebDAV/sync regression tests. Team Folders are a separate project. Run `php tests/smoke.php`, `composer run lint` and the real server PHPUnit matrix. Record exact PHP and Nextcloud versions; use docs/TESTING.md for manual checks.

Release checklist:
1. Confirm upstream API changes and minimum PHP compatibility; update the explicit CI matrix.
2. Run CI and manual tests, including fresh install and upgrade; resolve failures.
3. Update appinfo/info.xml, CHANGELOG.md and documentation. Verify licenses and corresponding source.
4. Use the fork repository under 011248163264; retain original author notices. Verify that the repository and corresponding source are public before release.
5. Run `make appstore`; publish the unsigned archive, source and checksums from the same commit, labelled as prerelease until verified.
6. Obtain legitimate app-store ownership/registration and signing credentials before publishing there. Never commit private keys. Signing and app-store submission are not automatic.
