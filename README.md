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
| Current release | **8.0.31-els01** (31 Dec 2026) |
| Version string | `PHP 8.0.31-els01`, Zend Engine `v4.0.31-els01` |
| Update cycle | At least one month between updates |
| Build provider | `VLight-Comp` (shown by `php -i`) |
| Platform | Linux arm64 (aarch64) |
| Thread safety | NTS (non-thread-safe) |

ELS releases fix security bugs only. They add no new features and keep PHP 8.0
behaviour, so code that runs on 8.0.30 keeps running unchanged.

## Release cycle

> **Announcement (31 Dec 2026):** starting with 8.0.31-els01, PHP 8.0 ELS
> moves to a fixed release cycle with **at least one month between updates**.
> Fixes are collected and shipped together in one release per cycle, so the
> next update will be released no earlier than **31 Jan 2027**.

Releases are numbered `8.0.31-elsNN`, starting again at `els01`. Later
releases (`els02`, `els03`, ...) compare higher with `version_compare()`, and
every release compares higher than 8.0.30.

The superseded interim builds (`els001` to `els006`) compare *higher* than
`els01` with `version_compare()`, because `005` is read as the number 5. Do not
use `version_compare()` to tell these interim builds apart from the new
releases; remove the interim builds instead.

## Release history

Every release contains all fixes from the releases before it. Full entries are
in [NEWS](NEWS).

| Release | Date | Notes |
|---|---|---|
| 8.0.31-els01 | 31 Dec 2026 | Merges the interim builds 8.0.31-els001 to els006 (10–31 Dec 2026) into one release and adds 53 security fixes, 67 CVEs in total |

The interim els001–els006 builds are superseded and no longer maintained.

## Security fixes

67 CVEs are fixed. Each entry, with its advisory, is in [NEWS](NEWS).

| Area | Count | CVEs |
|---|---|---|
| Apache module | 2 | CVE-2026-150630, CVE-2026-151113 |
| CGI | 3 | CVE-2024-8925, CVE-2024-8927, CVE-2026-129538 |
| Core | 3 | CVE-2024-8928, CVE-2026-109618, CVE-2026-109619 |
| Date | 1 | CVE-2026-129496 |
| Filter | 1 | CVE-2024-5458 |
| FPM | 7 | CVE-2024-9026, CVE-2026-129289, CVE-2026-129291, CVE-2026-129292, CVE-2026-150387, CVE-2026-6735, CVE-2026-91768 |
| GD | 1 | CVE-2026-9672 |
| LibXML | 1 | CVE-2025-1219 |
| mbstring | 1 | CVE-2026-7259 |
| mysqlnd | 4 | CVE-2024-8929, CVE-2025-1218, CVE-2026-151070, CVE-2026-151083 |
| OPcache | 2 | CVE-2026-150690, CVE-2026-150691 |
| OpenSSL | 3 | CVE-2026-14355, CVE-2026-91767, CVE-2026-91769 |
| Phar | 3 | CVE-2026-128090, CVE-2026-6103, CVE-2026-7260 |
| Session | 4 | CVE-2026-115560, CVE-2026-126714, CVE-2026-129481, CVE-2026-150728 |
| SOAP | 10 | CVE-2025-14181, CVE-2025-6491, CVE-2026-129506, CVE-2026-151055, CVE-2026-151056, CVE-2026-15353, CVE-2026-6722, CVE-2026-7261, CVE-2026-7262, CVE-2026-91765 |
| Standard | 15 | CVE-2024-1874, CVE-2024-2756, CVE-2024-3096, CVE-2024-5585, CVE-2025-1220, CVE-2025-14178, CVE-2026-127960, CVE-2026-128064, CVE-2026-128988, CVE-2026-150185, CVE-2026-7258, CVE-2026-7568, CVE-2026-91766, CVE-2026-92842, CVE-2026-93682 |
| Streams | 6 | CVE-2024-11233, CVE-2024-11234, CVE-2025-1217, CVE-2025-1734, CVE-2025-1736, CVE-2025-1861 |

Checked but not applied, because the vulnerable code is not in PHP 8.0:

- **CVE-2025-14180** (PDO): 8.0's quoter returns an error code that every caller
  checks.
- **CVE-2025-14177** (`getimagesize()`): the leaking chunk reader does not exist
  in 8.0.
- **CVE-2026-150739** (Date): 8.0's timelib does not extrapolate past the last
  timezone transition.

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

    /root/php-8.0.31-elsNN-linux-arm64/
    ├── bin/php, bin/php-cgi, bin/phpdbg, bin/phpize, bin/php-config
    ├── sbin/php-fpm
    ├── lib/apache2/mod_php.so
    └── etc/php.ini, etc/conf.d/, etc/php-fpm.conf

Check which release is active:

    php8els -v
    php8els -m

OPcache is enabled through `etc/conf.d/10-opcache.ini`. `php.ini` is the stock
`php.ini-production`.

To use the Apache module, load it in an Apache configuration that uses the
prefork MPM. `make install` does not register it in the system Apache:

    LoadModule php_module /root/php-8.0.31-els01-linux-arm64/lib/apache2/mod_php.so

Bundled extensions in the ELS builds include bcmath, bz2, calendar, curl, exif,
ftp, gd, gettext, gmp, intl, mbstring, mysqli, OPcache, openssl, pcntl,
pdo_mysql, pdo_sqlite, readline, shmop, soap, sockets, sodium, sqlite3, sysv*,
zip and zlib. Extensions not listed (for example oci8, pgsql, ldap) are not
built.

## Building an ELS release

### With the `build` helper

`/usr/local/bin/build` runs the full release build:

    build 02            # bump the source to 8.0.31-els02 and build it
    build               # rebuild the current version
    build 01 --force    # replace an existing install of the same version

It bumps the version in `configure.ac`, `main/php_version.h` and `Zend/zend.h`,
then runs `buildconf`, `configure`, `make clean` and `make`, installs into
`/root/php-8.0.31-elsNN-linux-arm64`, writes the config files, checks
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
        --prefix=/root/php-8.0.31-elsNN-linux-arm64 \
        --with-config-file-path=/root/php-8.0.31-elsNN-linux-arm64/etc \
        --with-config-file-scan-dir=/root/php-8.0.31-elsNN-linux-arm64/etc/conf.d \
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

    P=/root/php-8.0.31-els01-linux-arm64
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
4. Add an entry under the `?? ??? ????, PHP 8.0.31-elsNN` heading in [NEWS](NEWS).
5. Build with `build NN` (the next release number) and check the installed
   release. Keep at least one month between releases (see
   [Release cycle](#release-cycle)).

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
