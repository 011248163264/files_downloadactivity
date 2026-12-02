# SPDX-FileCopyrightText: 2026 files_downloadactivity contributors
# SPDX-License-Identifier: AGPL-3.0-or-later
"""Build unsigned, reproducible runtime and corresponding-source archives."""
from pathlib import Path
import gzip, hashlib, io, tarfile, zipfile
import xml.etree.ElementTree as ET

root = Path(__file__).resolve().parents[1]
meta = ET.parse(root / 'appinfo/info.xml').getroot()
app, version = meta.findtext('id'), meta.findtext('version')
out = root / 'build/artifacts'
out.mkdir(parents=True, exist_ok=True)
base = f'{app}-{version}'
excluded = {'.git', 'build', 'vendor', '__pycache__', '.php-cs-fixer.cache'}
source = sorted(p for p in root.rglob('*') if p.is_file() and not p.is_symlink() and not (set(p.relative_to(root).parts) & excluded))
runtime_dirs = {'appinfo','lib','l10n','img','LICENSES'}
runtime_files = {'LICENSE','AUTHORS.md','COPYRIGHT.md','CHANGELOG.md','README.md','INSTALL.md','REUSE.toml'}
runtime = [p for p in source if p.relative_to(root).parts[0] in runtime_dirs | runtime_files and 'no-php' not in p.relative_to(root).parts]
def write_zip(path, files, prefix):
    with zipfile.ZipFile(path, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as z:
        for p in files:
            info = zipfile.ZipInfo(prefix + p.relative_to(root).as_posix(), (2026,12,2,0,0,0))
            info.external_attr = 0o100644 << 16
            info.compress_type = zipfile.ZIP_DEFLATED
            z.writestr(info, p.read_bytes(), compresslevel=9)
paths = [out / (base + '.zip'), out / (base + '.tar.gz'), out / (base + '-source.zip')]
write_zip(paths[0], runtime, app + '/')
with paths[1].open('wb') as f, gzip.GzipFile(filename='', fileobj=f, mode='wb', mtime=0) as gz, tarfile.open(fileobj=gz, mode='w') as t:
    for p in runtime:
        data = p.read_bytes()
        info = tarfile.TarInfo(app + '/' + p.relative_to(root).as_posix())
        info.size, info.mode = len(data), 0o644
        t.addfile(info, io.BytesIO(data))
write_zip(paths[2], source, '')
(out / 'SHA256SUMS').write_text(''.join(f'{hashlib.sha256(p.read_bytes()).hexdigest()}  {p.name}\n' for p in paths))
for p in paths:
    print(p)
