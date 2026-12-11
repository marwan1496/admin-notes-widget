=== Admin Notes Widget ===
Contributors: mshokry
Tags: dashboard, notes, admin, widget, team
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A dashboard widget where administrators leave shared notes for each other.

== Description ==

Leave short notes for your team right on the WordPress dashboard.

**Features**

* Dashboard widget visible only to administrators
* Add, pin and delete notes
* Pinned notes stay on top; each note shows its author and age
* Links in notes become clickable
* Notes are stored privately, never exposed on the front end or the REST API
* Lightweight, loads assets only on the dashboard

= Hooks =

* `adnotes_capability` (filter) — capability required to use notes.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate it through the **Plugins** screen.
3. Open the **Dashboard** and find the Admin Notes widget (enable it under Screen Options if hidden).

== Frequently Asked Questions ==

= Who can see the notes? =

Users with the manage_options capability (administrators). Use the `adnotes_capability` filter to change this.

= Can notes contain HTML? =

No. Notes are plain text; links are made clickable automatically.

= What happens to notes when I uninstall? =

All notes are deleted when the plugin is deleted from the Plugins screen.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
