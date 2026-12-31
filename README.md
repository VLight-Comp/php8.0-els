<div align="center">
    <a href="https://php.net">
        <img
            alt="PHP"
            src="https://www.php.net/images/logos/new-php-logo.svg"
            width="150">
    </a>
</div>

# PHP 8.0 Extended Lifecycle Support (ELS)

This tree is **PHP 8.0.31 with Extended Lifecycle Support**, built by
**VLight-Comp**. Upstream PHP 8.0 reached end of life after 8.0.30, so this
branch keeps it secure by backporting official security fixes from the
supported PHP branches ([github.com/php/php-src](https://github.com/php/php-src)).

PHP is a popular general-purpose scripting language that is especially suited to
web development. PHP is distributed under the [PHP License v3.01](LICENSE).

| | |
|---|---|
| Base version | PHP 8.0.31 (end of life upstream) |
| Current release | **8.0.31-els005** (19 Dec 2026) |
| Version string | `PHP 8.0.31-els005`, Zend Engine `v4.0.31-els005` |
| Build provider | `VLight-Comp` (shown by `php -i`) |
| Platform | Linux arm64 (aarch64) |
| Thread safety | NTS (non-thread-safe) |

ELS releases fix security bugs only. They add no new features and keep PHP 8.0
behaviour, so code that runs on 8.0.30 keeps running unchanged.

## Release history

Every release contains all fixes from the releases before it. Full entries are
in [NEWS](NEWS).

| Release | Date | Security fixes added |
|---|---|---|
| 8.0.31-els005 | 19 Dec 2026 | CVE-2026-128988, CVE-2026-150185, CVE-2026-151070, CVE-2026-150691 |
| 8.0.31-els004 | 18 Dec 2026 | CVE-2026-151113, CVE-2026-150630; Apache module (`mod_php.so`) now built |
| 8.0.31-els003 | 12 Dec 2026 | CVE-2024-5458 |
| 8.0.31-els002 | 10 Dec 2026 | CVE-2024-1874, CVE-2024-5585, CVE-2026-129289, CVE-2026-129496 |
| 8.0.31-els001 | Dec 2026 | CVE-2026-115560; CVE-2026-109618 and CVE-2026-109619 (from the base commit) |

## Security fixes

| CVE | Advisory | Area | Issue | Release |
|---|---|---|---|---|
| CVE-2026-109618, CVE-2026-109619 | GHSA-w8hw-w9fx-j79w, GHSA-6wmf-4rv5-p3rp | Core | State corruption after a fatal error ("bailout"); 8.0 uses the minimal upstream mitigation | els001 |
| CVE-2026-115560 | GHSA-658j-r8rw-q6mx | Session | Session serializer mismatch can lead to remote code execution | els001 |
| CVE-2024-1874 | GHSA-pc52-254m-w9w7 | Standard | Command injection via array-ish `proc_open()` command (Windows only) | els002 |
| CVE-2024-5585 | GHSA-9fcc-425m-g385 | Standard | Bypass of CVE-2024-1874 (Windows only) | els002 |
| CVE-2026-129289 | GHSA-qc49-hpvq-g2w6 | FPM | Request smuggling through an unread HTTP request body | els002 |
| CVE-2026-129496 | GHSA-gr4f-wgx5-jpfv | Date | Timezone cache use-after-free can lead to remote code execution | els002 |
| CVE-2024-5458 | GHSA-w8qr-v226-r27w | Filter | `FILTER_VALIDATE_URL` bypass | els003 |
| CVE-2026-151113 | GHSA-6mvj-rw88-vq2q | Apache module | Use-after-free during internal redirects | els004 |
| CVE-2026-150630 | GHSA-q3c8-9r63-7m6r | Apache module | Memory corruption after an included script is aborted | els004 |
| CVE-2026-128988 | GHSA-8w5p-3fr7-83xp | Standard | Shell escaping bypass with legacy charsets can lead to command injection | els005 |
| CVE-2026-150185 | GHSA-m3cg-vcm6-v2vc | Standard | Stale multibyte state in shell escaping can hang ZTS builds | els005 |
| CVE-2026-151070 | GHSA-2pc2-jj6q-5rph | MySQLnd | `gb18030` string escaping bypass can lead to SQL injection | els005 |
| CVE-2026-150691 | GHSA-72xx-jh52-448m | OPcache | JIT memory corruption after a process is killed mid-compile | els005 |

Notes:

- **Windows-only fixes** (CVE-2024-1874, CVE-2024-5585 and the Windows parts of
  CVE-2026-128988) are included in the source but cannot be built or tested on
  the arm64 Linux builds.
- **CVE-2026-150691** is in the source for x86 builds. PHP 8.0 has no arm64
  JIT, so the arm64 builds report `JIT => Not Available` and are not affected.
- **Session upload progress** is switched off on this branch by the bailout
  mitigation, so `session.upload_progress.*` has no effect.

## Using an ELS build

Each release installs into its own folder, and `php8els` points at the newest:

    /root/php-8.0.31-elsNNN-linux-arm64/
    ├── bin/php, bin/php-cgi, bin/phpdbg, bin/phpize, bin/php-config
    ├── sbin/php-fpm
    ├── lib/apache2/mod_php.so        (els004 and later)
    └── etc/php.ini, etc/conf.d/, etc/php-fpm.conf

Check which release is active:

    php8els -v
    php8els -m

OPcache is enabled through `etc/conf.d/10-opcache.ini`. `php.ini` is the stock
`php.ini-production`.

To use the Apache module, load it in an Apache configuration that uses the
prefork MPM. `make install` does not register it in the system Apache:

    LoadModule php_module /root/php-8.0.31-els005-linux-arm64/lib/apache2/mod_php.so

Bundled extensions in the ELS builds include bcmath, bz2, calendar, curl, exif,
ftp, gd, gettext, gmp, intl, mbstring, mysqli, OPcache, openssl, pcntl,
pdo_mysql, pdo_sqlite, readline, shmop, soap, sockets, sodium, sqlite3, sysv*,
zip and zlib. Extensions not listed (for example oci8, pgsql, ldap) are not
built.

## Building an ELS release

### With the `build` helper

`/usr/local/bin/build` runs the full release build:

    build 6            # bump the source to 8.0.31-els006 and build it
    build              # rebuild the current version
    build 5 --force    # replace an existing install of the same version

It bumps the version in `configure.ac`, `main/php_version.h` and `Zend/zend.h`,
then runs `buildconf`, `configure`, `make clean` and `make`, installs into
`/root/php-8.0.31-elsNNN-linux-arm64`, writes the config files, checks
`php -v` and `php-fpm -t`, points `php8els` at the new build and dates the
matching NEWS heading. Without `--force` it refuses to overwrite an existing
install. A full build takes about 45 minutes. Logs go to
`/root/.cache/php-els-build/<version>/`.

### By hand

You need autoconf, bison and re2c, plus the development packages of the
libraries you enable. Change the version files first if you are making a new
release (see [Release process](#release-process)), then:

    ./buildconf --force
    PHP_BUILD_PROVIDER="VLight-Comp" ./configure \
        --prefix=/root/php-8.0.31-elsNNN-linux-arm64 \
        --with-config-file-path=/root/php-8.0.31-elsNNN-linux-arm64/etc \
        --with-config-file-scan-dir=/root/php-8.0.31-elsNNN-linux-arm64/etc/conf.d \
        --enable-fpm --enable-opcache ...
    make clean
    make -j"$(nproc)"
    make install INSTALL_IT=:

Always run `make clean` after changing the version: the Makefile does not track
header dependencies, so an incremental build keeps the old version string. Use
the prefix's own `bin/phpize` when building extensions against an ELS release.

## Testing

Run a test file or directory with the tree build:

    TEST_PHP_EXECUTABLE=sapi/cli/php sapi/cli/php run-tests.php ext/session/tests

Or against an installed release:

    P=/root/php-8.0.31-els005-linux-arm64
    TEST_PHP_EXECUTABLE=$P/bin/php $P/bin/php run-tests.php -n ext/filter/tests

Useful environment variables:

| Variable | Use |
|---|---|
| `TEST_PHP_CGI_EXECUTABLE` | CGI binary for CGI and `--POST--` tests |
| `TEST_FPM_EXECUTABLE`, `TEST_FPM_RUN_AS_ROOT=1` | FPM tests |
| `TEST_APACHE_MODULE` | Apache module tests (`sapi/apache2handler/tests`, must not run as root) |
| `MYSQL_TEST_*`, `PDO_MYSQL_TEST_*` | mysqli and PDO MySQL tests |

Each backported fix ships with its upstream regression tests (for example
`ext/*/tests/ghsa-*.phpt`). A fix is accepted only when those tests fail on the
previous release and pass on the patched build, and the surrounding test suite
shows no new failures.

## Release process

1. Find the fix upstream: look the CVE up in `NEWS` of the supported branches
   (PHP-8.2 and later) to get the GHSA id, then the commit.
2. Backport the commit, adapting it to 8.0 APIs (`zend_bool`,
   `/* fall-through */` comments, no `zend_atomic.h`, PHP 8.0 return types in
   expected test output).
3. Test before and after as described in [Testing](#testing).
4. Add an entry under the `?? ??? ????, PHP 8.0.31-elsNNN` heading in [NEWS](NEWS).
5. Build with `build NNN` and check the installed release.

## Upstream documentation

- The PHP manual is at [php.net/docs](https://php.net/docs). The PHP 8.0
  sections apply to ELS releases.
- [Contributing to PHP](/CONTRIBUTING.md), [PHP coding standards](/CODING_STANDARDS.md)
  and the [PHP release process](/docs/release-process.md) describe the
  upstream project.
- Upstream security advisories:
  [github.com/php/php-src/security/advisories](https://github.com/php/php-src/security/advisories).

## Credits

The security fixes are written by the upstream PHP developers named in
[NEWS](NEWS) and backported here. For the list of people who've put work into
PHP, see the [PHP credits page](https://php.net/credits.php).
