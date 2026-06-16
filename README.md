# Nawasena CI4 Website

A CodeIgniter 4 web application for the Nawasena project.

## Features

- Built with CodeIgniter 4
- MVC architecture
- Database integration
- Clean and maintainable project structure

## Requirements

- PHP 8.0 or newer
- Composer
- MySQL or compatible database
- XAMPP or similar local development environment

## Installation

1. Clone or copy the project into your web root.
2. Run `composer install` in the project folder.
3. Copy `env` to `.env` and update database settings.
4. Configure `app/Config/App.php` if needed.
5. Start the web server and access the site in your browser.

## Configuration

- Update database settings in `.env`:

```env
database.default.hostname = localhost
database.default.database = your_database
database.default.username = root
database.default.password =
```

- Set `app.baseURL` in `app/Config/App.php` or `.env`.

## Usage

- Open the project in your browser using the configured base URL.
- Use the built-in controllers and views to navigate the site.

## Project Structure

- `app/Controllers` - application controllers
- `app/Models` - database models
- `app/Views` - view templates
- `app/Config` - application configuration
- `public` - web root with entry point

## Notes

- Use `php spark serve` for local development if you are not using XAMPP.
- Keep `.env` private and do not commit it to version control.
