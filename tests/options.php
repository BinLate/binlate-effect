<?php
require __DIR__ . '/bootstrap.php';
function expect_equal( $actual, $expected, $message ) {
	if ( is_array( $actual ) && is_array( $expected ) ) { ksort( $actual ); ksort( $expected ); }
	if ( $actual !== $expected ) throw new RuntimeException( $message . ': ' . var_export( $actual, true ) );
}
$test_options = array( 'enabled' => 1, 'count' => 180, 'effect' => 'snow3', 'wind' => 1, 'couplet_style' => 'style_4', 'bottom_style' => 'bottom_2' );
$saved = binlate_effect_get_options();
$disabled = binlate_sanitize_effect_options( array( 'enabled' => '0' ) );
expect_equal( $disabled['enabled'], 0, 'Master turns off' );
foreach ( $saved as $key => $value ) {
	if ( 'enabled' !== $key ) expect_equal( $disabled[ $key ], $value, 'Disabled groups preserve ' . $key );
}
expect_equal( binlate_sanitize_effect_options( array( 'wind' => '0' ) )['wind'], 0, 'Explicit unchecked wind saves' );
expect_equal( binlate_sanitize_effect_options( array( 'count' => '999' ) )['count'], 200, 'Count upper bound' );
expect_equal( binlate_sanitize_effect_options( array( 'count' => '1' ) )['count'], 20, 'Count lower bound' );
expect_equal( binlate_sanitize_effect_options( array( 'effect' => '<script>alert(1)</script>' ) )['effect'], 'snow3', 'Invalid enum retains saved value' );
expect_equal( binlate_sanitize_effect_options( array( 'count' => array( 999 ), 'wind' => array( 1 ) ) ), $saved, 'Nested values retain saved configuration' );
$test_options = array( 'effect' => array( 'snow3' ), 'count' => array( 200 ), 'enabled' => array( 0 ), 'wind' => 'bogus', 'unknown' => 'discard' );
expect_equal( binlate_effect_get_options(), binlate_effect_default_options(), 'Malformed stored options are normalized without persistence' );
expect_equal( binlate_sanitize_effect_options( null ), binlate_effect_default_options(), 'Malformed top-level input' );
expect_equal( $test_options['count'], array( 200 ), 'Reading must not repair database data' );
foreach ( binlate_effect_allowed_effects() as $effect ) {
	$test_options = array( 'effect' => $effect, 'wind' => 0 );
	$test_scripts = $test_configs = array();
	binlate_enqueue_effect_assets();
	$config = 'snow2' === $effect ? 'BINLATE_SNOW2' : ( 'snow3' === $effect ? 'BINLATE_SNOW3' : 'ANN_EFFECT' );
	expect_equal( $test_configs[ $config ]['wind'], '0', 'WordPress serializes off as string for ' . $effect );
	foreach ( $test_scripts as $args ) expect_equal( is_file( dirname( __DIR__ ) . $args[0] ), true, 'Enqueued asset exists' );
}
$test_options = array( 'enabled' => 0, 'enable_firework' => 1, 'enable_audio_tet' => 1 );
$test_scripts = array();
binlate_enqueue_effect_assets();
expect_equal( $test_scripts, array(), 'Master off enqueues nothing' );
ob_start(); binlate_render_footer_effects(); $markup = ob_get_clean();
expect_equal( $markup, '', 'Master off renders nothing' );
$test_can_manage = false;
ob_start(); binlate_effect_admin_page(); $markup = ob_get_clean();
expect_equal( $markup, '', 'Unauthorized settings page renders nothing' );
echo "PASS: options, enqueue, master switch and capability regressions\n";
