<?php
/** Minimal WordPress doubles for isolated plugin regression tests. */
define( 'ABSPATH', __DIR__ . '/' );
$test_options = array();
$test_can_manage = true;
$test_scripts = array();
$test_configs = array();
function plugin_dir_url( $file ) { return '/'; }
function plugin_dir_path( $file ) { return dirname( $file ) . '/'; }
function plugin_basename( $file ) { return basename( $file ); }
function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function get_option( $key, $default = false ) { return $GLOBALS['test_options']; }
function absint( $value ) { return abs( (int) $value ); }
function is_admin() { return false; }
function current_user_can( $cap ) { return $GLOBALS['test_can_manage']; }
function __( $text, $domain = '' ) { return $text; }
function esc_html__( $text, $domain = '' ) { return esc_html( $text ); }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $text ) { return esc_html( $text ); }
function checked( $value, $expected ) { if ( (string) $value === (string) $expected ) echo 'checked="checked"'; }
function selected( $value, $expected ) { if ( (string) $value === (string) $expected ) echo 'selected="selected"'; }
function settings_fields( $group ) {}
function submit_button( ...$args ) { echo '<button type="submit">Save</button>'; }
function wp_enqueue_script( $handle, ...$args ) { $GLOBALS['test_scripts'][ $handle ] = $args; }
function wp_enqueue_style( ...$args ) {}
function wp_localize_script( $handle, $name, $data ) {
	// WordPress WP_Scripts::localize stringifies scalar values.
	foreach ( $data as &$value ) { if ( is_scalar( $value ) ) $value = (string) $value; }
	$GLOBALS['test_configs'][ $name ] = $data;
}
require dirname( __DIR__ ) . '/binlate.effect.php';
