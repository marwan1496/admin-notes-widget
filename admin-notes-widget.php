<?php
/**
 * Plugin Name:       Admin Notes Widget
 * Plugin URI:        https://github.com/marwan1496/admin-notes-widget
 * Description:       A dashboard widget where administrators leave shared notes for each other.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Marwan Shokry
 * Author URI:        https://github.com/marwan1496
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       admin-notes-widget
 *
 * @package Admin_Notes_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ADNOTES_VERSION', '1.0.0' );
define( 'ADNOTES_FILE', __FILE__ );
define( 'ADNOTES_DIR', plugin_dir_path( __FILE__ ) );
define( 'ADNOTES_URL', plugin_dir_url( __FILE__ ) );

require_once ADNOTES_DIR . 'includes/class-adnotes-notes.php';
require_once ADNOTES_DIR . 'includes/class-adnotes-widget.php';

add_action( 'init', array( 'ADNOTES_Notes', 'register_post_type' ) );
if ( is_admin() ) {
	add_action( 'plugins_loaded', array( new ADNOTES_Widget(), 'init' ) );
}
