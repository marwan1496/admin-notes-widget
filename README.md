<p align="center"><img src=".wordpress-org/banner-1544x500.png" alt="Admin Notes Widget"></p>

# Admin Notes Widget

[![WordPress](https://img.shields.io/badge/WordPress-6.2%2B-21759b?logo=wordpress&logoColor=white)](https://wordpress.org) [![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](https://www.php.net) [![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE) [![CI](https://github.com/marwan1496/admin-notes-widget/actions/workflows/ci.yml/badge.svg)](https://github.com/marwan1496/admin-notes-widget/actions/workflows/ci.yml)

A dashboard widget where administrators leave shared notes for each other.

Leave short notes for your team right on the WordPress dashboard.

## Features

* Dashboard widget visible only to administrators
* Add, pin and delete notes
* Pinned notes stay on top; each note shows its author and age
* Links in notes become clickable
* Notes are stored privately, never exposed on the front end or the REST API
* Lightweight, loads assets only on the dashboard

## Hooks

* `adnotes_capability` (filter) — capability required to use notes.

## Requirements

* WordPress 6.2 or newer
* PHP 7.4 or newer

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate it through the **Plugins** screen.
3. Open the **Dashboard** and find the Admin Notes widget (enable it under Screen Options if hidden).

## FAQ

**Who can see the notes?**  

Users with the manage_options capability (administrators). Use the `adnotes_capability` filter to change this.

**Can notes contain HTML?**  

No. Notes are plain text; links are made clickable automatically.

**What happens to notes when I uninstall?**  

All notes are deleted when the plugin is deleted from the Plugins screen.

## Development

```bash
composer install
composer lint   # WordPress Coding Standards (phpcs)
composer fix    # auto-fix what can be fixed
```

The plugin follows the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/). User-facing strings are translatable with the `admin-notes-widget` text domain.

```
admin-notes-widget/
|-- admin-notes-widget.php      # plugin header and bootstrap
|-- includes/       # classes
|-- assets/         # admin CSS/JS
|-- uninstall.php   # removes plugin data
`-- readme.txt      # WordPress.org listing
```

## Release

Bump the version in the plugin header, `readme.txt` (Stable tag and changelog) and the version constant, then push a tag such as `1.0.0`. The workflow in `.github/workflows/deploy-wporg.yml` publishes to WordPress.org when the `SVN_USERNAME` and `SVN_PASSWORD` repository secrets are set. Listing images live in `.wordpress-org/`.

## License

GPL-2.0-or-later. Copyright Marwan Shokry ([@marwan1496](https://github.com/marwan1496)).
