<?php
/**
 * Note storage (private custom post type).
 *
 * @package Admin_Notes_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Data layer for notes.
 */
class ADNOTES_Notes {

	const POST_TYPE  = 'adnotes_note';
	const PIN_KEY    = '_adnotes_pinned';
	const MAX_LENGTH = 2000;

	/**
	 * Capability needed to see and manage notes.
	 *
	 * @return string
	 */
	public static function capability() {
		/**
		 * Filters the capability required to use admin notes.
		 *
		 * @param string $capability Capability.
		 */
		return (string) apply_filters( 'adnotes_capability', 'manage_options' );
	}

	/**
	 * Register the non-public post type.
	 *
	 * @return void
	 */
	public static function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array( 'name' => __( 'Admin Notes', 'admin-notes-widget' ) ),
				'public'              => false,
				'show_ui'             => false,
				'show_in_rest'        => false,
				'rewrite'             => false,
				'query_var'           => false,
				'can_export'          => false,
				'exclude_from_search' => true,
				'supports'            => array( 'editor', 'author' ),
			)
		);
	}

	/**
	 * Add a note.
	 *
	 * @param string $text    Plain text.
	 * @param int    $user_id Author.
	 * @return int|WP_Error
	 */
	public static function add( $text, $user_id ) {
		$text = mb_substr( sanitize_textarea_field( $text ), 0, self::MAX_LENGTH );
		if ( '' === trim( $text ) ) {
			return new WP_Error( 'adnotes_empty', __( 'A note cannot be empty.', 'admin-notes-widget' ) );
		}
		return wp_insert_post(
			wp_slash(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_content' => $text,
					'post_author'  => (int) $user_id,
				)
			),
			true
		);
	}

	/**
	 * Whether an ID is a note.
	 *
	 * @param int $id Post ID.
	 * @return bool
	 */
	public static function is_note( $id ) {
		return self::POST_TYPE === get_post_type( $id );
	}

	/**
	 * Delete a note.
	 *
	 * @param int $id Note ID.
	 * @return bool
	 */
	public static function delete( $id ) {
		return self::is_note( $id ) && (bool) wp_delete_post( $id, true );
	}

	/**
	 * Toggle the pinned state.
	 *
	 * @param int $id Note ID.
	 * @return void
	 */
	public static function toggle_pin( $id ) {
		if ( ! self::is_note( $id ) ) {
			return;
		}
		if ( get_post_meta( $id, self::PIN_KEY, true ) ) {
			delete_post_meta( $id, self::PIN_KEY );
		} else {
			update_post_meta( $id, self::PIN_KEY, 1 );
		}
	}

	/**
	 * Notes to display: pinned first, then newest.
	 *
	 * @param int $limit Maximum notes.
	 * @return WP_Post[]
	 */
	public static function get_notes( $limit = 20 ) {
		$base = array(
			'post_type'              => self::POST_TYPE,
			'post_status'            => 'publish',
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		);

		$pinned = get_posts(
			array_merge(
				$base,
				array(
					'posts_per_page' => $limit,
					'meta_key'       => self::PIN_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Small, admin-only set.
				)
			)
		);
		$rest   = array();
		if ( count( $pinned ) < $limit ) {
			$rest = get_posts(
				array_merge(
					$base,
					array(
						'posts_per_page' => $limit - count( $pinned ),
						'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, admin-only set.
							array(
								'key'     => self::PIN_KEY,
								'compare' => 'NOT EXISTS',
							),
						),
					)
				)
			);
		}
		return array_merge( $pinned, $rest );
	}

	/**
	 * Total number of notes.
	 *
	 * @return int
	 */
	public static function total() {
		$counts = wp_count_posts( self::POST_TYPE );
		return isset( $counts->publish ) ? (int) $counts->publish : 0;
	}
}
