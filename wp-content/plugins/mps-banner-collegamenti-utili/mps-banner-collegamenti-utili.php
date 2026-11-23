<?php
/**
 * Plugin Name: MPS Banner Collegamenti utili
 * Description: Sostituisce il testo "Pubblicità e Informazione" del banner home con "Collegamenti utili".
 * Version: 1.0.0
 * Author: MyPortalSchool
 * Text Domain: mps-banner-collegamenti-utili
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue script frontend.
 */
function mps_banner_collegamenti_utili_enqueue_scripts() {
	if ( is_admin() ) {
		return;
	}

	$handle = 'mps-banner-collegamenti-utili';
	$path   = plugin_dir_path( __FILE__ ) . 'assets/js/banner-collegamenti-utili.js';
	$src    = plugin_dir_url( __FILE__ ) . 'assets/js/banner-collegamenti-utili.js';
	$ver    = file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0';

	wp_enqueue_script( $handle, $src, array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'mps_banner_collegamenti_utili_enqueue_scripts' );
