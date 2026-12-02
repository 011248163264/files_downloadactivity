<!-- SPDX-FileCopyrightText: 2026 files_downloadactivity contributors -->
<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
# Installation and upgrade

Unsigned release candidate; test first. Nextcloud 30–35 are targets. Back up the database, configuration, and app directory consistently before changing files. Verify SHA256SUMS against the accompanying release. The archive contains the directory `files_downloadactivity/`.

## Requirements

- Nextcloud 30–35 (target compatibility, not fully verified).
- A PHP version supported by your Nextcloud installation.
- Administrative access to the Nextcloud server.
- The Nextcloud Activity app enabled.

## Manual installation (ZIP or TAR.GZ)

1. Download the installation package and SHA256SUMS from the [GitHub Releases page](https://github.com/011248163264/files_downloadactivity/releases). If no release has been published yet, obtain the package from the maintainer. Use the installation archive, not GitHub's automatically generated source archive.
2. Verify the archive checksum (`sha256sum <archive>` and compare it with SHA256SUMS), then extract the archive locally.
3. Upload the extracted `files_downloadactivity` directory using SFTP, SCP or your server file manager into your configured Nextcloud `apps/` or `custom_apps/` directory. For an update, first disable the app and move the old directory outside all configured app paths as described below.
4. Check that `files_downloadactivity/appinfo/info.xml` exists directly inside the uploaded app directory. Avoid an extra nested directory.
5. Set ownership and permissions according to your server configuration. The web server must be able to read the app files.
6. Enable the app from the Nextcloud Apps administration interface, or run `sudo -u www-data php occ app:enable files_downloadactivity` from the Nextcloud installation directory (adjust the user and PHP binary if necessary).

> [!IMPORTANT]
> Create a backup before installation or upgrade. This release candidate is unsigned. Do not bypass compatibility checks or force activation.

## NextCloudPi / standard Linux

Example as root, assuming /var/www/nextcloud/apps is the configured app directory and www-data is the server user. Upload the tarball to /tmp first. Do not overwrite an existing directory in place. If upgrading, disable the app and move its old directory outside every configured app path. Use a unique backup directory. For a production system schedule a maintenance window and prevent concurrent requests using your normal procedure.

```sh
cd /var/www/nextcloud
sudo -u www-data php occ app:disable files_downloadactivity # only if already enabled
# Only if the old directory exists:
mv apps/files_downloadactivity "$(mktemp -d /root/files-downloadactivity-backup.XXXXXX)/"
# Extract the verified archive:
tar -xzf /tmp/files_downloadactivity-2.0.0-rc.3.tar.gz -C apps/
chown -R www-data:www-data apps/files_downloadactivity
sudo -u www-data php occ app:enable files_downloadactivity
sudo -u www-data php occ upgrade
sudo -u www-data php occ app:list | grep files_downloadactivity
```

For a clean install skip disabling and moving the old app. Stop if any command fails; do not force activation. Adjust paths and PHP binary to match the server. No database migrations are introduced by this app release. Check personal settings → Activity → Sharing and repeat the download tests in docs/TESTING.md (source archive). No separate configuration page exists.

## NextCloudPi shortcut

Once the app files are in the correct directory, NextCloudPi users can also run:

```sh
sudo ncc app:enable files_downloadactivity
sudo ncc app:list
```

## Configuration

No separate configuration page is provided. Users can manage download activity notifications under **Personal settings → Activity → Sharing**. Enable activity stream and/or email notifications as desired, where available.

Test by sharing a file with another user, downloading it as that user, and checking the owner's activity stream. See [docs/TESTING.md](docs/TESTING.md) for additional tests.

## Rollback

Disable the new app. Restore a consistent database/configuration backup and old app files, using the normal server recovery procedure. Do not attempt to downgrade an installed app simply by replacing files. Do not use app:remove to upgrade. Check logs and activity settings afterwards.
