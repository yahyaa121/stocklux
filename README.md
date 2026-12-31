# StockLux — Inventory and Sales Management

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white) ![MVC](https://img.shields.io/badge/Architecture-MVC-334155?style=flat-square)

A PHP object-oriented application for inventory and sales management, organized around the Model–View–Controller pattern.

## Features

- Product and category management, stock monitoring and low-stock alerts.
- Sales and order handling, including a cashier interface.
- Dashboard and user administration.
- Session-based authentication, PDO-backed database access and parameterized queries in the data layer.

## Architecture

| Directory | Responsibility |
|---|---|
| `app/Controllers/` | Request handling and business flows |
| `app/Models/` | Data access and query logic |
| `app/Views/` | French-language application interface |
| `config/` | Database connection |
| `router.php` | Route dispatch and session access checks |

## Local setup

Requires PHP 8.1+ with PDO MySQL and a MySQL-compatible database. The database connection reads these environment variables: `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`. Configure them in your local web server or development process; never commit real credentials.

The original database dump is not included in the available source, so a compatible database schema is required before the application can run end to end. Do not deploy this academic project as a production service without reviewing the authentication, authorization and session handling.

For local development only, start a PHP server from the repository root:

```sh
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/` after configuring the database.

## License

The original project code is licensed under the [MIT License](LICENSE). Third-party materials retain their respective licenses and rights.
