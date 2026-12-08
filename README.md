# PaperHub

Find open-access papers and keep a library of your own.

## Requirements
PHP 8.1+ with pdo_sqlite, simplexml, fileinfo and openssl.

## Run
1. Set `CONTACT_EMAIL` in `src/config.php`.
2. From this folder: `php -S localhost:8000 -t public`
3. Open http://localhost:8000

## Moving from the single-file version
Copy your old `papers.db` and `uploads/` folder into `storage/`. Back them up first.

## Layout
| Path | Contents |
|---|---|
| public/ | Entry point, CSS and JavaScript (the only web-accessible folder) |
| src/ | Settings, database, search sources and actions |
| views/ | Page templates |
| storage/ | Database and uploaded PDFs |

There is no login, so keep it on your own computer.
