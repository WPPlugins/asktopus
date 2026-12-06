<?php
/**
 * Plugin Name:       Asktopus – AI Chatbot
 * Plugin URI:        https://asktopus.com/
 * Description:       Adds your Asktopus AI assistant to your WordPress site. It answers visitors' questions from your own pages, documents and products.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.2
 * Author:            Uneven Bits ApS
 * Author URI:        https://unevenbits.dk/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       asktopus
 *
 * @package Asktopus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASKTOPUS_VERSION', '1.0.0' );
define( 'ASKTOPUS_OPTION', 'asktopus_site_id' );
define( 'ASKTOPUS_CDN', 'https://cdn.asktopus.com/v1/' );

/**
 * The site ID from what was typed or pasted: the ID itself, or the whole
 * embed code from the Asktopus dashboard. Empty when there is none in it.
 *
 * @param mixed $value What the settings form sent.
 * @return string
 */
function asktopus_sanitize_site_id( $value ) {
	$value = is_string( $value ) ? trim( wp_unslash( $value ) ) : '';
	if ( preg_match( '#cdn\.asktopus\.com/v1/([A-Za-z0-9_-]{8,64})\.js#', $value, $match ) ) {
		return $match[1];
	}
	if ( preg_match( '/^[A-Za-z0-9_-]{8,64}$/', $value ) ) {
		return $value;
	}
	if ( '' !== $value ) {
		add_settings_error(
			ASKTOPUS_OPTION,
			'asktopus_invalid',
			__( 'That is not an Asktopus site ID. Open your site in the Asktopus dashboard, copy the code under Embed code and paste it here.', 'asktopus' )
		);
		return (string) get_option( ASKTOPUS_OPTION, '' );
	}
	return '';
}

/**
 * Registers the one setting.
 */
function asktopus_register_setting() {
	register_setting(
		'asktopus',
		ASKTOPUS_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'asktopus_sanitize_site_id',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'asktopus_register_setting' );

/**
 * Adds Settings → Asktopus.
 */
function asktopus_add_settings_page() {
	add_options_page(
		__( 'Asktopus', 'asktopus' ),
		__( 'Asktopus', 'asktopus' ),
		'manage_options',
		'asktopus',
		'asktopus_render_settings_page'
	);
}
add_action( 'admin_menu', 'asktopus_add_settings_page' );

/**
 * The settings page.
 */
function asktopus_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$site_id = (string) get_option( ASKTOPUS_OPTION, '' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Asktopus', 'asktopus' ); ?></h1>
		<?php if ( '' === $site_id ) : ?>
			<p>
				<?php echo esc_html__( 'Asktopus is an AI assistant that answers your visitors\' questions from your own website. You need an Asktopus account to use it.', 'asktopus' ); ?>
				<a href="https://app.asktopus.com/register" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Create a free account', 'asktopus' ); ?></a>
			</p>
		<?php else : ?>
			<p><?php echo esc_html__( 'The chat is on your site. Change its look, texts and knowledge in the Asktopus dashboard.', 'asktopus' ); ?>
				<a href="https://app.asktopus.com/" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Open the dashboard', 'asktopus' ); ?></a>
			</p>
		<?php endif; ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'asktopus' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="asktopus_site_id"><?php echo esc_html__( 'Site ID or embed code', 'asktopus' ); ?></label></th>
					<td>
						<input name="<?php echo esc_attr( ASKTOPUS_OPTION ); ?>" id="asktopus_site_id" type="text" class="regular-text code" value="<?php echo esc_attr( $site_id ); ?>" autocomplete="off" spellcheck="false" />
						<p class="description"><?php echo esc_html__( 'In the Asktopus dashboard, open your site and copy the code under Embed code. Paste it, or just the site ID, here. Leave it empty to take the chat off your site.', 'asktopus' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Loads the chat on the public site.
 */
function asktopus_enqueue_widget() {
	$site_id = (string) get_option( ASKTOPUS_OPTION, '' );
	if ( '' === $site_id || is_admin() ) {
		return;
	}
	// No version in the address: the file is the site's own chat, kept current by Asktopus.
	wp_enqueue_script( 'asktopus-widget', ASKTOPUS_CDN . rawurlencode( $site_id ) . '.js', array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'wp_enqueue_scripts', 'asktopus_enqueue_widget' );

/**
 * Loads the chat without holding the page back.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script's handle.
 * @return string
 */
function asktopus_async_widget( $tag, $handle ) {
	if ( 'asktopus-widget' !== $handle || false !== strpos( $tag, ' async' ) ) {
		return $tag;
	}
	return str_replace( ' src=', ' async src=', $tag );
}
add_filter( 'script_loader_tag', 'asktopus_async_widget', 10, 2 );

/**
 * A Settings link on the Plugins page.
 *
 * @param string[] $links The plugin's action links.
 * @return string[]
 */
function asktopus_action_links( $links ) {
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'options-general.php?page=asktopus' ) ) . '">' . esc_html__( 'Settings', 'asktopus' ) . '</a>'
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'asktopus_action_links' );
