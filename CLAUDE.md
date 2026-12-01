# Drupal Wayback

A runnable showcase of every major Drupal release (1 → 12, plus Drupal CMS 1 and 2),
each in its own DDEV project with demo content. See README.md for user-facing setup.

## Guiding principle

Run each version as it was — **do not re-engineer** old releases. For legacy
(non-Composer) versions, only make the minimal fixes needed for them to work on the
PHP version DDEV provides (e.g. silencing PHP warnings in Drupal 1–3). Composer-managed
versions are kept on the latest release *within their own major version*.

## Layout

| Dir | Version | PHP | DB | Managed by |
|---|---|---|---|---|
| drupal-01..03 | 1.x / 2.x / 3.x | 5.6 | MySQL 5.7 | raw tarball; SQL import (`database/*.sql`) |
| drupal-04..06 | 4.7 / 5 / 6 (branch heads, `-dev`) | 5.6 | MySQL 5.7 | raw tarball |
| drupal-07 | 7.103 (final) | 8.2 | MySQL 5.7 | raw tarball + Drush (`ddev drush-install`) |
| drupal-08 | 8.9.20 (final, EOL) | 7.4 | MariaDB 10.11 | Composer — locked, never `update` |
| drupal-09 | 9.5.11 (final, EOL) | 8.1 | MariaDB 10.11 | Composer — locked, never `update` |
| drupal-10 | 10.6.x | 8.3 | MariaDB 10.11 | Composer |
| drupal-11 | 11.4.x | 8.3 | MariaDB 10.11 | Composer |
| drupal-12 | 12.0.0-rc (pre-release) | 8.5 | MariaDB 10.11 | Composer (`@rc`, Drush `^14.0@dev`) |
| drupal-cms-01 | Drupal CMS 1 (core 11.4.x) | 8.4 | MariaDB 11.8 | Composer (nginx) |
| drupal-cms-02 | Drupal CMS 2 (core 11.4.x) | 8.4 | MariaDB 11.8 | Composer (nginx) |

- Each project: `.ddev/commands/host/build.sh` (`ddev build`) does a fresh install
  and loads demo content from `database/` (`data.php` via `drush php-script`, or SQL
  for 1–3). Most versions ship a custom `showcase_teasers` module.
- `images/` holds shared demo images; `showcase-images/` per legacy project.
- Login everywhere: `admin` / `Passw0rd`.
- `vendor/`, `web/core`, contrib are gitignored — only `composer.json`/`composer.lock`
  are committed. CMS projects commit some scaffold files (`web/.htaccess`, etc.);
  scaffold changes after a core update are expected and should be committed.

## Drupal 12

D12 Standard ships no content types, no Olivero/Claro (front end uses
`default_admin`), no `text_with_summary`, and a front page of `/admin/welcome`.
`drupal-12/recipes/showcase_content` adds a Basic page type (`field_body` +
`field_summary` for teasers), enables the `promoted_content` view and sets the
front page to `/node`. Don't add contrib (e.g. Olivero 2.x) to restyle it.
When 12.0.0 / Drush 14 are stable, tighten the constraints (see README).

## Legacy compatibility approach

Prefer fixing the *environment* to match the era over editing the code:
- D1/D2 `.ddev/php/legacy-error-reporting.ini` restores PHP 4's default
  `E_ALL & ~E_NOTICE` (+ hides E_DEPRECATED/E_STRICT). D3–D7 have their own
  error handlers that already filter notices.
- D3 `.ddev/mysql/legacy-sql-mode.cnf` turns off MySQL strict mode (MySQL 3.23
  had none); otherwise `access_init()` cannot create the default roles.

Only real warnings/fatals get code fixes, kept to one-line guards in the
original style (e.g. `$x = array();`, `is_array()` checks, `addslashes()` not
`mysqli_real_escape_string()`). D1–D3 use a mysqli-based `includes/database.inc`;
any raw `mysql_*` call must go through `db_query()` and friends instead.
D5 `module_invoke[_all]` makes the args array references so by-ref `hook_user`
implementations work on PHP 5.3+.

D1–D3 emulate register_globals once, with `extract($_GET)` then `extract($_POST)`
at the very top of `includes/common.inc` (every entry script includes it at file
scope), so the app's own globals (`$theme`, `$user`, config) always win over
request parameters, as they did originally. Don't add per-script `extract()`.

D1 is a snapshot taken mid-rename of the stories column `content` → `abstrakt`:
the schema uses `abstrakt`, so SQL must too (PHP variable names can stay).
D4/D5 allocate IDs via `db_next_id()`, so demo data that hard-codes nids/vids/uids
must also seed matching `sequences` rows.

Demo content, not core, carries the presentation: teaser images use an inline
`float:left` style; D1/D2 allow `<IMG><P>` in `$allowed_html` (site .conf);
D4/D5/D6 demo nodes are stored as Full HTML,
and each body starts with its teaser (`<div style="overflow:hidden">` + small
floated image + intro) ended by `<!--break-->`, because these versions rebuild
the teaser from the body on save. Don't patch core `theme.inc` or
the bundled themes for layout.

D1–D3 full story pages print the abstract (`abstrakt`) *then* the body, by
design. So the demo body must not repeat the abstract or its image: the body
continues where the abstract stops and carries no image of its own.

## Updating

`./update-drupal [all|<dir>]` from the repo root runs `composer update -W` inside
DDEV for 10, 11, 12, CMS 1, CMS 2 and `composer install` for 8/9. It stays within
existing constraints — no major-version bumps of core or contrib (that would be
re-engineering). Check with `ddev composer outdated --direct --minor-only`.

Legacy versions (1–7) are at their final/branch-head releases; nothing to update.

## Verifying a change

`ddev build` in the project dir, then check the homepage returns 200 and
`ddev drush watchdog:show --severity=Error` is clean. `build.sh` calls
`ddev auth ssh`, which is interactive — skip it when running non-interactively.
The first `ddev start` of a project may need a hosts-file entry (WSL: elevation prompt).
