# Gemini - WordPress Development Guide

This guide provides instructions for developing and contributing to this WordPress project.

## Getting Started

### Prerequisites

*   Docker and Docker Compose
*   Node.js and npm
*   Composer

### Environment Setup

1.  Clone the repository.
2.  Navigate to the project root.
3.  Run `docker-compose up -d` to start the WordPress environment.
4.  Access the WordPress site at `http://localhost:8080`.

## Plugin Development

1.  Create a new directory for your plugin in `wp-content/plugins/`.
2.  Create a main PHP file for your plugin (e.g., `my-plugin.php`).
3.  Add the required plugin header to the main PHP file.
4.  Activate the plugin in the WordPress admin panel.

## Theme Development

1.  Create a new directory for your theme in `wp-content/themes/`.
2.  Create the required theme files (`style.css`, `index.php`, `functions.php`).
3.  Add the required theme header to `style.css`.
4.  Activate the theme in the WordPress admin panel.

## Running Tests

This project uses PHPUnit for testing.

1.  Set up the test environment: `bin/install-wp-tests.sh <db-name> <db-user> <db-pass> [db-host]`
2.  Run the tests: `npm test` or `vendor/bin/phpunit`.

## Coding Standards

This project follows the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/).

*   Use `composer run lint` to check for coding standards violations.
*   Use `composer run lint:fix` to automatically fix violations.

## Debugging

To enable debugging, edit `wp-config.php`:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
```

This will log errors to `wp-content/debug.log` without displaying them on the screen.
