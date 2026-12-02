<!-- SPDX-FileCopyrightText: 2026 files_downloadactivity contributors -->
<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
# Installation and upgrade

Unsigned release candidate; test first. Nextcloud 30–35 are targets. Back up the database, configuration, and app directory consistently before changing files. Verify SHA256SUMS against the accompanying release. The archive contains the directory `files_downloadactivity/`.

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

## Rollback

Disable the new app. Restore a consistent database/configuration backup and old app files, using the normal server recovery procedure. Do not attempt to downgrade an installed app simply by replacing files. Do not use app:remove to upgrade. Check logs and activity settings afterwards.
