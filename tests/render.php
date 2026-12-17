<?php
/** Local browser fixture using plugin markup and minimal WordPress doubles. */
if ( PHP_SAPI !== 'cli-server' && PHP_SAPI !== 'cli' ) exit;
require __DIR__ . '/bootstrap.php';
$test_options = array( 'count' => 40, 'wind' => 0, 'couplet_style' => 'style_3', 'bottom_style' => 'bottom_1', 'enable_firework' => 1, 'enable_audio_tet' => 1 );
$mode = isset( $_GET['mode'] ) ? $_GET['mode'] : 'admin';
$effect = isset( $_GET['effect'] ) ? $_GET['effect'] : 'snow';
$test_options['effect'] = $effect;
$test_options['wind'] = isset( $_GET['wind'] ) && '1' === $_GET['wind'] ? 1 : 0;
?><!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Binlate regression fixture</title><body>
<?php if ( 'admin' === $mode ) : ?>
<?php binlate_effect_admin_page(); ?><script src="/assets/admin.js"></script>
<?php else : ?>
<h1>Effect interaction fixture</h1><button id="interaction">Click target</button><input aria-label="Typing target">
<script>document.getElementById('interaction').onclick = function () { this.textContent = 'Clicked'; };</script>
<?php binlate_render_footer_effects(); binlate_enqueue_effect_assets(); ?>
<link rel="stylesheet" href="/assets/snow.css">
<?php if ( 'snow2' === $effect ) : ?><script src="/tests/jquery.js"></script><?php endif; ?>
<?php foreach ( $test_configs as $name => $data ) : ?>
<script>var <?php echo $name; ?> = <?php echo json_encode( $data, JSON_HEX_TAG ); ?>;</script>
<?php endforeach; ?>
<?php foreach ( $test_scripts as $args ) : ?>
<script src="<?php echo esc_attr( $args[0] ); ?>"></script>
<?php endforeach; ?>
<?php endif; ?></body></html>
