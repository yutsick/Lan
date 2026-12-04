"""Deploy theme + mu-plugin to the cPanel host over SFTP (no shell on the server).

Only the paths listed in TARGETS are ever touched. A manifest of SHA-1 hashes is kept in the
account's home directory (outside the web root); only changed files are uploaded and only
files that the manifest knows about are removed.

Env: SFTP_HOST, SFTP_USER, SFTP_PASS, SFTP_HOSTKEY (SHA256:... of the server host key),
     SFTP_ROOT (default public_html/wp-content), DRY_RUN=1 to only print the plan.
"""
import base64
import hashlib
import json
import os
import sys
from pathlib import Path

import paramiko

ROOT = Path(__file__).resolve().parent.parent
LOCAL_BASE = ROOT / 'wp-content'
REMOTE_BASE = os.environ.get('SFTP_ROOT', 'public_html/wp-content').strip('/')
MANIFEST = 'lan-deploy-manifest.json'  # relative to the account home

# local path (relative to wp-content) -> excluded names (any depth)
TARGETS = {
    'themes/lan': {'node_modules', 'src', 'tailwind', 'scripts', 'package.json', 'package-lock.json', 'postcss.config.js', '.git'},
    'mu-plugins/lan-core': set(),
    'mu-plugins/lan-core.php': set(),
}
MIN_FILES = 60  # guard against deploying an accidentally empty checkout


def sha1(path):
    h = hashlib.sha1()
    with open(path, 'rb') as f:
        for chunk in iter(lambda: f.read(1 << 20), b''):
            h.update(chunk)
    return h.hexdigest()


def collect():
    files = {}
    for target, excl in TARGETS.items():
        base = LOCAL_BASE / target
        if base.is_file():
            files[target] = base
            continue
        for dirpath, dirnames, filenames in os.walk(base):
            dirnames[:] = [d for d in dirnames if d not in excl]
            for name in filenames:
                if name in excl:
                    continue
                p = Path(dirpath) / name
                files[p.relative_to(LOCAL_BASE).as_posix()] = p
    return files


def connect():
    host = os.environ['SFTP_HOST']
    transport = paramiko.Transport((host, 22))
    transport.start_client(timeout=30)
    key = transport.get_remote_server_key()
    fp = 'SHA256:' + base64.b64encode(hashlib.sha256(key.asbytes()).digest()).decode().rstrip('=')
    if fp != os.environ['SFTP_HOSTKEY']:
        sys.exit('Host key mismatch: got %s' % fp)
    transport.auth_password(os.environ['SFTP_USER'], os.environ['SFTP_PASS'])
    return transport, paramiko.SFTPClient.from_transport(transport)


def mkdirs(sftp, path, cache):
    cur = ''
    for part in path.split('/'):
        cur = part if not cur else cur + '/' + part
        if cur in cache:
            continue
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)
        cache.add(cur)


def main():
    files = collect()
    if len(files) < MIN_FILES:
        sys.exit('Only %d files collected, refusing to deploy' % len(files))
    local = {rel: sha1(p) for rel, p in files.items()}
    dry = os.environ.get('DRY_RUN') == '1'

    transport, sftp = connect()
    try:
        try:
            with sftp.open(MANIFEST) as f:
                old = json.loads(f.read().decode())
        except IOError:
            old = {}

        upload = [r for r, h in local.items() if old.get(r) != h]
        remove = [r for r in old if r not in local]
        print('files: %d, upload: %d, remove: %d' % (len(local), len(upload), len(remove)))
        if dry:
            return

        made = set()
        for i, rel in enumerate(sorted(upload), 1):
            remote = REMOTE_BASE + '/' + rel
            mkdirs(sftp, remote.rsplit('/', 1)[0], made)
            tmp = remote + '.deploy-tmp'
            sftp.put(str(files[rel]), tmp)
            try:
                sftp.posix_rename(tmp, remote)
            except IOError:
                try:
                    sftp.remove(remote)
                except IOError:
                    pass
                sftp.rename(tmp, remote)
            if i % 50 == 0:
                print('uploaded', i)
        for rel in remove:
            try:
                sftp.remove(REMOTE_BASE + '/' + rel)
            except IOError:
                pass

        with sftp.open(MANIFEST + '.tmp', 'wb') as f:
            f.write(json.dumps(local, sort_keys=True).encode())
        try:
            sftp.posix_rename(MANIFEST + '.tmp', MANIFEST)
        except IOError:
            sftp.remove(MANIFEST)
            sftp.rename(MANIFEST + '.tmp', MANIFEST)
        print('done')
    finally:
        sftp.close()
        transport.close()


if __name__ == '__main__':
    main()
