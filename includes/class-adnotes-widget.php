<?php
/**
 * Dashboard widget and its form handlers.
 *
 * @package Admin_Notes_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Widget UI.
 */
class ADNOTES_Widget {

	const WIDGET_ID = 'adnotes_notes_widget';
	const LIMIT     = 20;

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_dashboard_setup', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_post_adnotes_add', array( $this, 'handle_add' ) );
		add_action( 'admin_post_adnotes_delete', array( $this, 'handle_delete' ) );
		add_action( 'admin_post_adnotes_pin', array( $this, 'handle_pin' ) );
	}

	/**
	 * Add the widget for permitted users.
	 *
	 * @return void
	 */
	public function register() {
		if ( current_user_can( ADNOTES_Notes::capability() ) ) {
			wp_add_dashboard_widget( self::WIDGET_ID, __( 'Admin Notes', 'admin-notes-widget' ), array( $this, 'render' ) );
		}
	}

	/**
	 * Assets on the dashboard only.
	 *
	 * @param string $hook Admin hook.
	 * @return void
	 */
	public function assets( $hook ) {
		if ( 'index.php' !== $hook || ! current_user_can( ADNOTES_Notes::capability() ) ) {
			return;
		}
		wp_enqueue_style( 'adnotes-widget', ADNOTES_URL . 'assets/css/widget.css', array(), ADNOTES_VERSION );
		wp_enqueue_script( 'adnotes-widget', ADNOTES_URL . 'assets/js/widget.js', array(), ADNOTES_VERSION, true );
	}

	/**
	 * Guard shared by all handlers.
	 *
	 * @param string $nonce_action Nonce action.
	 * @return void
	 */
	private function authorize( $nonce_action ) {
		check_admin_referer( $nonce_action );
		if ( ! current_user_can( ADNOTES_Notes::capability() ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'admin-notes-widget' ), 403 );
		}
	}

	/**
	 * Redirect back to the dashboard.
	 *
	 * @param string $flag Result flag.
	 * @return void
	 */
	private function back( $flag ) {
		wp_safe_redirect( add_query_arg( 'adnotes', $flag, admin_url( 'index.php' ) ) . '#' . self::WIDGET_ID );
		exit;
	}

	/**
	 * Add a note.
	 *
	 * @return void
	 */
	public function handle_add() {
		$this->authorize( 'adnotes_add' );
		$text   = isset( $_POST['adnotes_text'] ) ? wp_unslash( $_POST['adnotes_text'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.NonceVerification.Missing -- Nonce verified in authorize(); sanitized in ADNOTES_Notes::add().
		$result = ADNOTES_Notes::add( $text, get_current_user_id() );
		$this->back( is_wp_error( $result ) ? 'empty' : 'added' );
	}

	/**
	 * Delete a note.
	 *
	 * @return void
	 */
	public function handle_delete() {
		$id = isset( $_GET['note'] ) ? absint( $_GET['note'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce is verified in authorize() right after.
		$this->authorize( 'adnotes_delete_' . $id );
		ADNOTES_Notes::delete( $id );
		$this->back( 'deleted' );
	}

	/**
	 * Pin or unpin a note.
	 *
	 * @return void
	 */
	public function handle_pin() {
		$id = isset( $_GET['note'] ) ? absint( $_GET['note'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce is verified in authorize() right after.
		$this->authorize( 'adnotes_pin_' . $id );
		ADNOTES_Notes::toggle_pin( $id );
		$this->back( 'pinned' );
	}

	/**
	 * Row action link.
	 *
	 * @param string $action Handler action.
	 * @param int    $id     Note ID.
	 * @return string
	 */
	private function action_url( $action, $id ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action' => $action,
					'note'   => $id,
				),
				admin_url( 'admin-post.php' )
			),
			$action . '_' . $id
		); // phpcs:ignore WordPress.Arrays.MultipleStatementAlignment
	}

	/**
	 * Widget body.
	 *
	 * @return void
	 */
	public function render() {
		// Display-only flag after redirect.
		$flag  = isset( $_GET['adnotes'] ) ? sanitize_key( wp_unslash( $_GET['adnotes'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$notes = ADNOTES_Notes::get_notes( self::LIMIT );
		$total = ADNOTES_Notes::total();
		$msgs  = array(
			'added'   => __( 'Note added.', 'admin-notes-widget' ),
			'deleted' => __( 'Note deleted.', 'admin-notes-widget' ),
			'empty'   => __( 'Write something first.', 'admin-notes-widget' ),
		);
		?>
		<?php if ( isset( $msgs[ $flag ] ) ) : ?>
			<p class="adnotes-flash" role="status"><?php echo esc_html( $msgs[ $flag ] ); ?></p>
		<?php endif; ?>

		<form class="adnotes-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="adnotes_add">
			<?php wp_nonce_field( 'adnotes_add' ); ?>
			<label class="screen-reader-text" for="adnotes-text"><?php esc_html_e( 'New note', 'admin-notes-widget' ); ?></label>
			<textarea id="adnotes-text" name="adnotes_text" rows="3" maxlength="<?php echo esc_attr( (string) ADNOTES_Notes::MAX_LENGTH ); ?>" placeholder="<?php esc_attr_e( 'Leave a note for the team…', 'admin-notes-widget' ); ?>"></textarea>
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Add note', 'admin-notes-widget' ); ?></button>
		</form>

		<?php if ( ! $notes ) : ?>
			<p class="adnotes-empty"><?php esc_html_e( 'No notes yet. Notes are visible to all administrators.', 'admin-notes-widget' ); ?></p>
		<?php else : ?>
			<ul class="adnotes-list">
				<?php
				foreach ( $notes as $note ) :
					$pinned = (bool) get_post_meta( $note->ID, ADNOTES_Notes::PIN_KEY, true );
					$author = get_the_author_meta( 'display_name', $note->post_author );
					?>
					<li class="adnotes-note<?php echo $pinned ? ' is-pinned' : ''; ?>">
						<div class="adnotes-body">
						<?php
						echo wp_kses(
							make_clickable( nl2br( esc_html( $note->post_content ) ) ),
							array(
								'a'  => array(
									'href' => true,
									'rel'  => true,
								),
								'br' => array(),
							)
						); // phpcs:ignore WordPress.Arrays.MultipleStatementAlignment 
						?>
												</div>
						<div class="adnotes-meta">
							<span>
								<?php if ( $pinned ) : ?>
									<span class="dashicons dashicons-sticky" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Pinned.', 'admin-notes-widget' ); ?></span>
								<?php endif; ?>
								<?php
								echo esc_html(
									sprintf(
										/* translators: 1: author name, 2: time difference such as "2 hours". */
										__( '%1$s · %2$s ago', 'admin-notes-widget' ),
										'' !== $author ? $author : __( 'Unknown', 'admin-notes-widget' ),
										human_time_diff( get_post_time( 'U', true, $note ), time() )
									)
								);
								?>
							</span>
							<span class="adnotes-actions">
								<a href="<?php echo esc_url( $this->action_url( 'adnotes_pin', $note->ID ) ); ?>"><?php echo $pinned ? esc_html__( 'Unpin', 'admin-notes-widget' ) : esc_html__( 'Pin', 'admin-notes-widget' ); ?></a>
								<a class="adnotes-delete" href="<?php echo esc_url( $this->action_url( 'adnotes_delete', $note->ID ) ); ?>" data-confirm="<?php esc_attr_e( 'Delete this note?', 'admin-notes-widget' ); ?>"><?php esc_html_e( 'Delete', 'admin-notes-widget' ); ?></a>
							</span>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $total > count( $notes ) ) : ?>
				<p class="adnotes-more">
					<?php
					echo esc_html(
						sprintf(
							/* translators: 1: notes shown, 2: total notes. */
							__( 'Showing the latest %1$d of %2$d notes.', 'admin-notes-widget' ),
							count( $notes ),
							$total
						)
					);
					?>
				</p>
			<?php endif; ?>
		<?php endif; ?>
		<?php
	}
}
