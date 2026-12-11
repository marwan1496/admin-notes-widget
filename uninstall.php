<?php
/**
 * Removes all notes on uninstall.
 *
 * @package Admin_Notes_Widget
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete notes for the current site.
 *
 * @return void
 */
function adnotes_uninstall_site() {
	$ids = get_posts(
		array(
			'post_type'      => 'adnotes_note',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids' ) ) as $adnotes_site_id ) {
		switch_to_blog( $adnotes_site_id );
		adnotes_uninstall_site();
		restore_current_blog();
	}
} else {
	adnotes_uninstall_site();
}
