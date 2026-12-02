<?php
/**
 * Plugin Name:       Retro Stream Player for Live365
 * Description:       Plays a Live365 station with retro player faces: jukebox, turntable, 8-track car dash, cassette deck and vintage radio. Use the [retro_player] shortcode.
 * Version:           1.3.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            12 Step Recovery Radio
 * License:           GPL-2.0-or-later
 * Text Domain:       srr-retro-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SRR_RP_VERSION', '1.3.0' );
define( 'SRR_RP_URL', plugin_dir_url( __FILE__ ) );
define( 'SRR_RP_DIR', plugin_dir_path( __FILE__ ) );

/** Available faces: slug => label. */
function srr_rp_themes() {
	return array(
		'radio'     => __( 'Vintage radio', 'srr-retro-player' ),
		'jukebox'   => __( 'Jukebox', 'srr-retro-player' ),
		'turntable' => __( 'Record player', 'srr-retro-player' ),
		'eighttrack'=> __( '8-track in the car', 'srr-retro-player' ),
		'cassette'  => __( 'Cassette deck', 'srr-retro-player' ),
		'reeltoreel'=> __( 'Reel-to-reel', 'srr-retro-player' ),
	);
}

function srr_rp_options() {
	$o = wp_parse_args(
		get_option( 'srr_rp_options', array() ),
		array(
			'station'  => 'a48211',
			'name'     => '12 Step Recovery Radio',
			'theme'    => 'radio',
			'switcher' => '1',
		)
	);
	if ( '' === $o['station'] ) {
		$o['station'] = 'a48211';
	}
	return $o;
}

/* ---------- Settings page ---------- */

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'Retro Stream Player', 'srr-retro-player' ),
		__( 'Retro Stream Player', 'srr-retro-player' ),
		'manage_options',
		'srr-retro-player',
		'srr_rp_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'srr_rp', 'srr_rp_options', array( 'sanitize_callback' => 'srr_rp_sanitize' ) );
} );

function srr_rp_sanitize( $in ) {
	$themes = srr_rp_themes();
	return array(
		'station'  => preg_replace( '/[^a-z0-9]/i', '', $in['station'] ?? '' ) ?: 'a48211',
		'name'     => sanitize_text_field( $in['name'] ?? '' ),
		'theme'    => isset( $themes[ $in['theme'] ?? '' ] ) ? $in['theme'] : 'radio',
		'switcher' => empty( $in['switcher'] ) ? '0' : '1',
	);
}

function srr_rp_settings_page() {
	$o = srr_rp_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Retro Stream Player', 'srr-retro-player' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'srr_rp' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="srr-station"><?php esc_html_e( 'Live365 station ID', 'srr-retro-player' ); ?></label></th>
					<td><input id="srr-station" name="srr_rp_options[station]" value="<?php echo esc_attr( $o['station'] ); ?>" class="regular-text">
					<p class="description"><?php esc_html_e( 'The code in your Live365 link, for example a48211.', 'srr-retro-player' ); ?></p></td></tr>
				<tr><th scope="row"><label for="srr-name"><?php esc_html_e( 'Station name', 'srr-retro-player' ); ?></label></th>
					<td><input id="srr-name" name="srr_rp_options[name]" value="<?php echo esc_attr( $o['name'] ); ?>" class="regular-text"></td></tr>
				<tr><th scope="row"><label for="srr-theme"><?php esc_html_e( 'Default face', 'srr-retro-player' ); ?></label></th>
					<td><select id="srr-theme" name="srr_rp_options[theme]">
						<?php foreach ( srr_rp_themes() as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $o['theme'], $slug ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Face picker', 'srr-retro-player' ); ?></th>
					<td><label><input type="checkbox" name="srr_rp_options[switcher]" value="1" <?php checked( $o['switcher'], '1' ); ?>> <?php esc_html_e( 'Let listeners switch faces', 'srr-retro-player' ); ?></label></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Shortcode', 'srr-retro-player' ); ?></h2>
		<p><code>[retro_player]</code> &nbsp; <code>[retro_player theme="jukebox"]</code> &nbsp; <code>[retro_player theme="cassette" switcher="no"]</code></p>
		<p><?php esc_html_e( 'Faces:', 'srr-retro-player' ); ?> <code><?php echo esc_html( implode( '</code> <code>', array_keys( srr_rp_themes() ) ) ); ?></code></p>
	</div>
	<?php
}

/* ---------- Now-playing proxy (cached, avoids cross-site limits) ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'srr-retro/v1', '/now/(?P<station>[a-zA-Z0-9]+)', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => 'srr_rp_now_playing',
	) );
} );

function srr_rp_now_playing( WP_REST_Request $req ) {
	$station = preg_replace( '/[^a-z0-9]/i', '', $req['station'] );
	$key     = 'srr_rp_now_' . $station;
	$cached  = get_transient( $key );
	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}
	$res = wp_remote_get( 'https://api.live365.com/station/' . rawurlencode( $station ), array( 'timeout' => 6 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return new WP_Error( 'srr_unavailable', 'Now playing is unavailable.', array( 'status' => 502 ) );
	}
	$j     = json_decode( wp_remote_retrieve_body( $res ), true );
	$clean = function ( $t ) {
		return array(
			'title'  => isset( $t['title'] ) ? wp_strip_all_tags( $t['title'] ) : '',
			'artist' => isset( $t['artist'] ) ? wp_strip_all_tags( $t['artist'] ) : '',
			'art'    => isset( $t['art'] ) ? esc_url_raw( $t['art'] ) : '',
		);
	};
	$out = array(
		'name'    => isset( $j['name'] ) ? wp_strip_all_tags( $j['name'] ) : '',
		'current' => $clean( $j['current-track'] ?? array() ),
		'recent'  => array_slice( array_map( $clean, $j['last-played'] ?? array() ), 0, 5 ),
	);
	set_transient( $key, $out, 15 );
	return rest_ensure_response( $out );
}

/* ---------- Front end ---------- */

add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'srr-retro-player', SRR_RP_URL . 'assets/player.css', array(), SRR_RP_VERSION );
	wp_register_script( 'srr-retro-player', SRR_RP_URL . 'assets/player.js', array(), SRR_RP_VERSION, true );
} );

add_shortcode( 'retro_player', 'srr_rp_shortcode' );

function srr_rp_shortcode( $atts ) {
	$o    = srr_rp_options();
	$atts = shortcode_atts(
		array(
			'theme'    => $o['theme'],
			'station'  => $o['station'],
			'name'     => $o['name'],
			'switcher' => '1' === $o['switcher'] ? 'yes' : 'no',
		),
		$atts,
		'retro_player'
	);
	$themes  = srr_rp_themes();
	$theme   = isset( $themes[ $atts['theme'] ] ) ? $atts['theme'] : 'radio';
	$station = preg_replace( '/[^a-z0-9]/i', '', $atts['station'] );

	wp_enqueue_style( 'srr-retro-player' );
	wp_enqueue_script( 'srr-retro-player' );

	ob_start();
	?>
	<div class="srr-rp" data-theme="<?php echo esc_attr( $theme ); ?>"
		data-stream="<?php echo esc_url( 'https://streaming.live365.com/' . $station ); ?>"
		data-now="<?php echo esc_url( rest_url( 'srr-retro/v1/now/' . $station ) ); ?>">
		<div class="srr-face"><?php echo srr_rp_face( $theme, $atts['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php if ( 'yes' === $atts['switcher'] ) : ?>
			<div class="srr-picker" role="group" aria-label="<?php esc_attr_e( 'Player style', 'srr-retro-player' ); ?>">
				<?php foreach ( $themes as $slug => $label ) : ?>
					<button type="button" data-pick="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo $slug === $theme ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $themes as $slug => $label ) : ?>
				<template data-face="<?php echo esc_attr( $slug ); ?>"><?php echo srr_rp_face( $slug, $atts['name'] ); // phpcs:ignore ?></template>
			<?php endforeach; ?>
		<?php endif; ?>
		<audio preload="none"></audio>
	</div>
	<?php
	return ob_get_clean();
}

/** Returns one face's markup. Every face shares the same hooks used by player.js. */
function srr_rp_face( $theme, $name ) {
	$file = SRR_RP_DIR . 'faces/' . $theme . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$station_name = esc_html( $name );
	$play  = '<button type="button" class="srr-play" aria-label="' . esc_attr__( 'Play', 'srr-retro-player' ) . '"><span class="srr-ico" aria-hidden="true"></span></button>';
	$vol   = '<input type="range" class="srr-vol" min="0" max="1" step="0.05" value="0.8" aria-label="' . esc_attr__( 'Volume', 'srr-retro-player' ) . '">';
	$track = '<span class="srr-title">' . esc_html__( 'Press play', 'srr-retro-player' ) . '</span><span class="srr-artist">' . $station_name . '</span>';
	$art   = '<img class="srr-art" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" width="300" height="300">';
	ob_start();
	include $file;
	return ob_get_clean();
}
