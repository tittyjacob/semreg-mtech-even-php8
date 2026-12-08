# M.Tech Semester Registration — PHP 8.2

This is a PHP 8.2-compatible, redesigned copy of the M.Tech even-semester registration app. The original folder is unchanged.

## Requirements

- PHP 8.2 or newer with `mysqli` enabled
- MySQL or MariaDB and the existing M.Tech `semreg` database
- FPDF is bundled under `semreg/`; the PDF uses a JPEG logo and does not require GD

## Setup

1. Review the connection settings in `semreg/config.inc.php` and keep the file private.
2. Enable the PHP `mysqli` extension for the web server.
3. Preserve the existing `registration` table and data. `semreg-schema.sql` contains only the registration table definition for a fresh install.
4. Serve this folder as the web root. The registration, confirmation, and print pages retain their existing routes and form field names.

PHP 8 uses the shared `semreg/db_compat.php` mysqli helpers instead of the removed `mysql_*` extension.
