# SPDX-FileCopyrightText: 2017 Nextcloud GmbH and Nextcloud contributors
# SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
# SPDX-License-Identifier: AGPL-3.0-or-later
.PHONY: all appstore clean test release
all: appstore
appstore:
	python3 scripts/build.py
release: test appstore
test:
	php tests/smoke.php
	find lib tests -name '*.php' -print0 | xargs -0 -n1 php -l
clean:
	rm -rf build/artifacts
