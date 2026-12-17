<?php
/**
 * Plugin Name: Binlate Effects
 * Description: Snow / Rain / Flower falling effects, Tet decorations, Fireworks, and Audio.
 * Author: Bin.Late
 * Version: 2.0.3
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Text Domain: binlate-effect
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BINLATE_EFFECT_VERSION', '2.0.3' );
define( 'BINLATE_EFFECT_URL', plugin_dir_url( __FILE__ ) );
define( 'BINLATE_EFFECT_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Settings link on Plugins page.
 *
 * @param array $links Action links.
 * @return array
 */
function binlate_effect_settings_link( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=binlate-effects' ) ) . '">' . esc_html__( 'Settings', 'binlate-effect' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'binlate_effect_settings_link' );

/**
 * Load translations (W3).
 */
function binlate_effect_load_textdomain() {
	load_plugin_textdomain(
		'binlate-effect',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'binlate_effect_load_textdomain' );

/* =========================
   ALLOWLISTS / HELPERS
========================= */

/**
 * @return string[]
 */
function binlate_effect_allowed_effects() {
	return array( 'snow', 'snow2', 'snow3', 'rain', 'flower' );
}

/**
 * @return string[]
 */
function binlate_effect_allowed_couplet_styles() {
	return array( 'hidden', 'style_1', 'style_2', 'style_3', 'style_4', 'style_5', 'style_6' );
}

/**
 * @return string[]
 */
function binlate_effect_allowed_bottom_styles() {
	return array( 'none', 'bottom_1', 'bottom_2' );
}

/**
 * Clamp particle count (S1/S3).
 *
 * @param mixed $count Raw count.
 * @return int
 */
function binlate_effect_clamp_count( $count ) {
	$count = absint( $count );
	if ( $count < 20 ) {
		$count = 20;
	}
	if ( $count > 200 ) {
		$count = 200;
	}
	return $count;
}

/**
 * Image asset map (internal paths only).
 *
 * @param string $img   Style key.
 * @param string $value Optional sub-key.
 * @return mixed
 */
function binlate_effect_get_images( $img = 'style_1', $value = '' ) {
	$images = array(
		'style_1'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/left-1.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/right-1.png',
			'left_w'  => 191,
			'right_w' => 191,
		),
		'style_2'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/left-2.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/right-2.png',
			'left_w'  => 148,
			'right_w' => 148,
		),
		'style_3'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/left-3.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/right-3.png',
			'left_w'  => 266,
			'right_w' => 181,
		),
		'style_4'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/left-4.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/right-4.png',
			'left_w'  => 148,
			'right_w' => 148,
		),
		'style_5'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/left-5.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/right-5.png',
			'left_w'  => 148,
			'right_w' => 148,
		),
		'style_6'  => array(
			'left'    => BINLATE_EFFECT_URL . 'assets/images/thin-1.png',
			'right'   => BINLATE_EFFECT_URL . 'assets/images/thin-2.png',
			'left_w'  => 145,
			'right_w' => 145,
		),
		'bottom_1' => array(
			'url'  => BINLATE_EFFECT_URL . 'assets/images/bottom-1.png',
			'full' => 0,
			'w'    => 320,
			'left' => 80,
		),
		'bottom_2' => array(
			'url'  => BINLATE_EFFECT_URL . 'assets/images/bottom-2.png',
			'full' => 1,
			'w'    => 1600,
			'left' => 0,
		),
	);

	if ( $value ) {
		return isset( $images[ $img ][ $value ] ) ? $images[ $img ][ $value ] : '';
	}
	return isset( $images[ $img ] ) ? $images[ $img ] : null;
}

/**
 * @return array
 */
function binlate_effect_default_options() {
	return array(
		'enabled'              => 1,
		'enable_falling'       => 1,
		'enable_decorations'   => 1,
		'count'                => 120,
		'effect'               => 'snow',
		'wind'                 => 1,
		'couplet_style'        => 'hidden',
		'bottom_style'         => 'none',
		'enable_firework'      => 0,
		'enable_audio_firework'=> 0,
		'enable_audio_tet'     => 0,
	);
}

/**
 * @return array
 */
function binlate_effect_get_options() {
	return binlate_effect_normalize_options( get_option( 'binlate_effect_options', array() ), binlate_effect_default_options() );
}

/* =========================
   REGISTER SETTINGS
========================= */

/**
 * Register settings.
 */
function binlate_register_effect_settings() {
	register_setting(
		'binlate_effect_group',
		'binlate_effect_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'binlate_sanitize_effect_options',
			'default'           => binlate_effect_default_options(),
		)
	);
}
add_action( 'admin_init', 'binlate_register_effect_settings' );

/**
 * Sanitize options (S1 + C1).
 *
 * Missing keys fall back to the PREVIOUSLY SAVED values, not defaults,
 * so groups hidden/disabled in the admin form keep their configuration.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function binlate_sanitize_effect_options( $input ) {
	return binlate_effect_normalize_options( $input, binlate_effect_get_options() );
}

/**
 * Validate known fields against a normalized fallback without writing options.
 *
 * @param mixed $input Raw options.
 * @param array $base  Valid fallback options.
 * @return array
 */
function binlate_effect_normalize_options( $input, $base ) {
	$input    = is_array( $input ) ? $input : array();
	$output   = array();

	$checkboxes = array(
		'enabled',
		'enable_falling',
		'enable_decorations',
		'wind',
		'enable_firework',
		'enable_audio_firework',
		'enable_audio_tet',
	);
	foreach ( $checkboxes as $cb ) {
		// C1: a checkbox whose field is entirely absent from the POST payload
		// (e.g. a whole options group was disabled client-side) keeps its
		// previously saved state instead of being silently reset to off.
		if ( ! array_key_exists( $cb, $input ) ) {
			$output[ $cb ] = ! empty( $base[ $cb ] ) ? 1 : 0;
			continue;
		}
		$output[ $cb ] = in_array( $input[ $cb ], array( 0, 1, '0', '1', false, true ), true )
			? (int) $input[ $cb ]
			: $base[ $cb ];
	}

	$output['count'] = isset( $input['count'] ) && is_numeric( $input['count'] )
		? binlate_effect_clamp_count( $input['count'] )
		: $base['count'];

	$effect = isset( $input['effect'] ) ? $input['effect'] : $base['effect'];
	$output['effect'] = in_array( $effect, binlate_effect_allowed_effects(), true )
		? $effect
		: $base['effect'];

	$couplet = isset( $input['couplet_style'] ) ? $input['couplet_style'] : $base['couplet_style'];
	$output['couplet_style'] = in_array( $couplet, binlate_effect_allowed_couplet_styles(), true )
		? $couplet
		: $base['couplet_style'];

	$bottom = isset( $input['bottom_style'] ) ? $input['bottom_style'] : $base['bottom_style'];
	$output['bottom_style'] = in_array( $bottom, binlate_effect_allowed_bottom_styles(), true )
		? $bottom
		: $base['bottom_style'];

	return $output;
}

/* =========================
   ADMIN MENU / ASSETS
========================= */

/**
 * Admin menu.
 */
function binlate_effect_admin_menu() {
	add_options_page(
		__( 'Binlate Effects', 'binlate-effect' ),
		__( 'Binlate Effects', 'binlate-effect' ),
		'manage_options',
		'binlate-effects',
		'binlate_effect_admin_page'
	);
}
add_action( 'admin_menu', 'binlate_effect_admin_menu' );

/**
 * Enqueue admin.js on settings page only (F3).
 *
 * @param string $hook Current admin page hook.
 */
function binlate_effect_admin_assets( $hook ) {
	if ( 'settings_page_binlate-effects' !== $hook ) {
		return;
	}
	wp_enqueue_script(
		'binlate-effect-admin',
		BINLATE_EFFECT_URL . 'assets/admin.js',
		array(),
		BINLATE_EFFECT_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'binlate_effect_admin_assets' );

/**
 * Admin settings page.
 */
function binlate_effect_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = binlate_effect_get_options();
	?>
	<div class="wrap">
		<h1 style="color: #2c3e50; font-weight: 700;"><?php echo esc_html__( 'Binlate Effects Settings', 'binlate-effect' ); ?></h1>
		<style>
			.binlate-card { background: #fff; border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; max-width: 800px; margin-top: 20px; font-family: 'Segoe UI', sans-serif; }
			.binlate-card h2 { margin-top: 0; color: #34495e; border-bottom: 2px solid #f1f2f6; padding-bottom: 15px; margin-bottom: 25px; }
			.form-table th { width: 200px; font-weight: 600; color: #576574; }
			.form-table td { padding: 20px 10px; }
			.switch-container { display: flex; align-items: center; gap: 15px; }
			.switch { position: relative; display: inline-block; width: 50px; height: 26px; flex-shrink: 0; }
			.switch input { opacity: 0; width: 0; height: 0; }
			.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
			.slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
			input:checked + .slider { background-color: #1abc9c; }
			input:checked + .slider:before { transform: translateX(24px); }
			.img-select label { display: inline-block; margin: 10px; cursor: pointer; text-align: center; vertical-align: top; }
			.img-select img { border: 3px solid #eee; border-radius: 4px; transition: all 0.2s; max-height: 80px; display: block; margin: 0 auto 5px; }
			.img-select input:checked + img { border-color: #1abc9c; box-shadow: 0 0 10px rgba(26, 188, 156, 0.3); }
			.img-select input { display: none; }
			.img-select span { display: block; font-size: 12px; color: #7f8c8d; }
			.binlate-falling-options.is-disabled { opacity: 0.5; pointer-events: none; }
		</style>

		<div class="binlate-card">
			<form method="post" action="options.php">
				<?php settings_fields( 'binlate_effect_group' ); ?>

				<h2><?php echo esc_html__( 'Công tắc chính', 'binlate-effect' ); ?></h2>
				<table class="form-table">
					<tr>
						<th><?php echo esc_html__( 'Bật plugin', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enabled]" value="0">
									<input type="checkbox" id="binlate-enabled" name="binlate_effect_options[enabled]" value="1" <?php checked( $opts['enabled'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
								<span class="description"><?php echo esc_html__( 'Tắt = không load hiệu ứng / trang trí / pháo hoa / audio.', 'binlate-effect' ); ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Hiệu ứng rơi', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enable_falling]" value="0">
									<input type="checkbox" id="binlate-enable-falling" name="binlate_effect_options[enable_falling]" value="1" <?php checked( $opts['enable_falling'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
							</div>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Trang trí Tết', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enable_decorations]" value="0">
									<input type="checkbox" id="binlate-enable-decorations" name="binlate_effect_options[enable_decorations]" value="1" <?php checked( $opts['enable_decorations'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
							</div>
						</td>
					</tr>
				</table>

				<h2><?php echo esc_html__( 'Hiệu ứng Rơi (Falling Effects)', 'binlate-effect' ); ?></h2>
				<table class="form-table binlate-falling-options" id="binlate-falling-options">
					<tr>
						<th><?php echo esc_html__( 'Số lượng hạt', 'binlate-effect' ); ?></th>
						<td>
							<input type="range" min="20" max="200" step="10" id="binlate-count" name="binlate_effect_options[count]" value="<?php echo esc_attr( $opts['count'] ); ?>">
							<span id="binlate-count-label" style="font-weight: bold; color: #1abc9c; font-size: 18px;"><?php echo esc_html( (string) $opts['count'] ); ?></span>
							<p class="description"><?php echo esc_html__( 'Giới hạn 20–200 để bảo vệ hiệu năng.', 'binlate-effect' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Loại hiệu ứng', 'binlate-effect' ); ?></th>
						<td>
							<select name="binlate_effect_options[effect]" id="binlate-effect">
								<option value="snow" <?php selected( $opts['effect'], 'snow' ); ?>>❄️ Tuyết rơi (Snow 1)</option>
								<option value="snow2" <?php selected( $opts['effect'], 'snow2' ); ?>>❄️ Tuyết rơi (Snow 2)</option>
								<option value="snow3" <?php selected( $opts['effect'], 'snow3' ); ?>>❄️ Tuyết rơi (Snow 3)</option>
								<option value="rain" <?php selected( $opts['effect'], 'rain' ); ?>>💧 Mưa rơi (Rain)</option>
								<option value="flower" <?php selected( $opts['effect'], 'flower' ); ?>>🌸 Hoa rơi (Đào & Mai)</option>
							</select>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Gió theo chuột', 'binlate-effect' ); ?></th>
						<td>
							<label>
								<input type="hidden" name="binlate_effect_options[wind]" value="0">
								<input type="checkbox" id="binlate-wind" name="binlate_effect_options[wind]" value="1" <?php checked( $opts['wind'], 1 ); ?>>
								<?php echo esc_html__( 'Bật', 'binlate-effect' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<h2><?php echo esc_html__( 'Trang trí Tết (Decorations)', 'binlate-effect' ); ?></h2>
				<table class="form-table" id="binlate-decoration-options">
					<tr>
						<th><?php echo esc_html__( 'Câu đối 2 bên', 'binlate-effect' ); ?></th>
						<td>
							<div class="img-select">
								<label>
									<input type="radio" name="binlate_effect_options[couplet_style]" value="hidden" <?php checked( $opts['couplet_style'], 'hidden' ); ?>>
									<div style="height: 80px; width: 50px; background: #f1f2f6; display: flex; align-items: center; justify-content: center; border-radius: 4px; border: 3px solid #eee;">🚫</div>
									<span><?php echo esc_html__( 'Không hiện', 'binlate-effect' ); ?></span>
								</label>
								<?php
								$styles = array(
									1 => 'style-1.jpg',
									2 => 'style-2.jpg',
									3 => 'style-3.png',
									4 => 'style-4.jpg',
									5 => 'style-5.jpg',
									6 => 'thin-1.png',
								);
								foreach ( $styles as $i => $img ) :
									?>
									<label>
										<input type="radio" name="binlate_effect_options[couplet_style]" value="style_<?php echo esc_attr( (string) $i ); ?>" <?php checked( $opts['couplet_style'], 'style_' . $i ); ?>>
										<img src="<?php echo esc_url( BINLATE_EFFECT_URL . 'assets/images/' . $img ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %d style number */ __( 'Style %d', 'binlate-effect' ), $i ) ); ?>">
										<span><?php echo esc_html( sprintf( /* translators: %d style number */ __( 'Mẫu %d', 'binlate-effect' ), $i ) ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Trang trí chân trang', 'binlate-effect' ); ?></th>
						<td>
							<div class="img-select">
								<label>
									<input type="radio" name="binlate_effect_options[bottom_style]" value="none" <?php checked( $opts['bottom_style'], 'none' ); ?>>
									<div style="height: 40px; width: 100px; background: #f1f2f6; display: flex; align-items: center; justify-content: center; border-radius: 4px; border: 3px solid #eee;">🚫</div>
									<span><?php echo esc_html__( 'Không hiện', 'binlate-effect' ); ?></span>
								</label>
								<label>
									<input type="radio" name="binlate_effect_options[bottom_style]" value="bottom_1" <?php checked( $opts['bottom_style'], 'bottom_1' ); ?>>
									<img src="<?php echo esc_url( BINLATE_EFFECT_URL . 'assets/images/bottom-1.png' ); ?>" style="height: 40px;" alt="">
									<span><?php echo esc_html__( 'Mẫu 1', 'binlate-effect' ); ?></span>
								</label>
								<label>
									<input type="radio" name="binlate_effect_options[bottom_style]" value="bottom_2" <?php checked( $opts['bottom_style'], 'bottom_2' ); ?>>
									<img src="<?php echo esc_url( BINLATE_EFFECT_URL . 'assets/images/bottom-2.png' ); ?>" style="height: 40px;" alt="">
									<span><?php echo esc_html__( 'Mẫu 2', 'binlate-effect' ); ?></span>
								</label>
							</div>
						</td>
					</tr>
				</table>

				<h2><?php echo esc_html__( 'Pháo hoa & Âm thanh', 'binlate-effect' ); ?></h2>
				<table class="form-table">
					<tr>
						<th><?php echo esc_html__( 'Hiệu ứng Pháo hoa', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enable_firework]" value="0">
									<input type="checkbox" name="binlate_effect_options[enable_firework]" value="1" <?php checked( $opts['enable_firework'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
								<span class="description"><?php echo esc_html__( 'Hiển thị pháo hoa bắn lên từ đáy màn hình.', 'binlate-effect' ); ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Tiếng pháo hoa', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enable_audio_firework]" value="0">
									<input type="checkbox" name="binlate_effect_options[enable_audio_firework]" value="1" <?php checked( $opts['enable_audio_firework'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
								<span class="description"><?php echo esc_html__( 'Phát tiếng nổ (phao-hoa.mp3).', 'binlate-effect' ); ?></span>
							</div>
						</td>
					</tr>
					<tr>
						<th><?php echo esc_html__( 'Nhạc Tết', 'binlate-effect' ); ?></th>
						<td>
							<div class="switch-container">
								<label class="switch">
									<input type="hidden" name="binlate_effect_options[enable_audio_tet]" value="0">
									<input type="checkbox" name="binlate_effect_options[enable_audio_tet]" value="1" <?php checked( $opts['enable_audio_tet'], 1 ); ?>>
									<span class="slider round"></span>
								</label>
								<span class="description"><?php echo esc_html__( 'Phát nhạc nền Tết (nhac-tet.mp3).', 'binlate-effect' ); ?></span>
							</div>
						</td>
					</tr>
				</table>

				<?php submit_button( __( 'Lưu Thay Đổi', 'binlate-effect' ), 'primary', 'submit', true, array( 'style' => 'margin-top: 30px; padding: 10px 30px; font-size: 16px;' ) ); ?>
			</form>
		</div>
	</div>
	<?php
}

/* =========================
   FRONTEND
========================= */

/**
 * Enqueue falling / firework / audio scripts.
 */
function binlate_enqueue_effect_assets() {
	if ( is_admin() ) {
		return;
	}

	$opts = binlate_effect_get_options();
	if ( empty( $opts['enabled'] ) ) {
		return;
	}

	$ver = BINLATE_EFFECT_VERSION;

	if ( ! empty( $opts['enable_falling'] ) ) {
		$effect = $opts['effect'];
		$count  = binlate_effect_clamp_count( $opts['count'] );
		$wind   = (int) $opts['wind'];

		if ( 'snow2' === $effect ) {
			wp_enqueue_script( 'binlate-snow2-js', BINLATE_EFFECT_URL . 'assets/snow2.js', array( 'jquery' ), $ver, true );
			wp_localize_script(
				'binlate-snow2-js',
				'BINLATE_SNOW2',
				array(
					'count' => $count,
					'wind'  => $wind,
				)
			);
		} elseif ( 'snow3' === $effect ) {
			wp_enqueue_script( 'binlate-snow3-js', BINLATE_EFFECT_URL . 'assets/snow3.js', array(), $ver, true );
			wp_localize_script(
				'binlate-snow3-js',
				'BINLATE_SNOW3',
				array(
					'count' => $count,
					'wind'  => $wind,
				)
			);
		} else {
			wp_enqueue_style( 'binlate-effect-css', BINLATE_EFFECT_URL . 'assets/snow.css', array(), $ver );
			wp_enqueue_script( 'binlate-effect-js', BINLATE_EFFECT_URL . 'assets/snow.js', array(), $ver, true );
			wp_localize_script(
				'binlate-effect-js',
				'ANN_EFFECT',
				array(
					'count'  => $count,
					'effect' => $effect,
					'wind'   => $wind,
				)
			);
		}
	}

	$need_audio = ! empty( $opts['enable_audio_firework'] ) || ! empty( $opts['enable_audio_tet'] );
	if ( $need_audio ) {
		wp_enqueue_script( 'binlate-effect-audio', BINLATE_EFFECT_URL . 'assets/audio.js', array(), $ver, true );
		wp_localize_script(
			'binlate-effect-audio',
			'BINLATE_AUDIO',
			array(
				'firework' => ! empty( $opts['enable_audio_firework'] ),
				'tet'      => ! empty( $opts['enable_audio_tet'] ),
				'muteLabel'=> __( 'Tắt nhạc hiệu ứng', 'binlate-effect' ),
				'unmuteLabel'=> __( 'Bật nhạc hiệu ứng', 'binlate-effect' ),
			)
		);
	}

	if ( ! empty( $opts['enable_firework'] ) ) {
		wp_enqueue_script( 'binlate-effect-fireworks', BINLATE_EFFECT_URL . 'assets/fireworks.js', array(), $ver, true );
	}
}
add_action( 'wp_enqueue_scripts', 'binlate_enqueue_effect_assets' );

/**
 * Footer markup: snow container, decorations, audio elements, fireworks canvas.
 */
function binlate_render_footer_effects() {
	$opts = binlate_effect_get_options();
	if ( empty( $opts['enabled'] ) ) {
		return;
	}

	// 1. Falling container
	if ( ! empty( $opts['enable_falling'] ) && ! in_array( $opts['effect'], array( 'snow2', 'snow3' ), true ) ) {
		echo '<div id="snow"></div>';
	}

	// 2. Decorations
	if ( ! empty( $opts['enable_decorations'] ) ) {
		$style = $opts['couplet_style'];
		if ( 'hidden' !== $style ) {
			$map = binlate_effect_get_images( $style );
			if ( is_array( $map ) && ! empty( $map['left'] ) && ! empty( $map['right'] ) ) {
				$left_w  = absint( $map['left_w'] );
				$right_w = absint( $map['right_w'] );
				?>
				<style>
					.tet_left, .tet_right { position: fixed; top: 0; z-index: 9998; pointer-events: none; }
					.tet_left { left: 0; width: <?php echo (int) $left_w; ?>px; }
					.tet_right { right: 0; width: <?php echo (int) $right_w; ?>px; }
					.tet_left img, .tet_right img { width: 100%; height: auto; }
					@media (max-width: 1024px) { .tet_left, .tet_right { display: none; } }
				</style>
				<div class="tet_left"><img src="<?php echo esc_url( $map['left'] ); ?>" alt=""></div>
				<div class="tet_right"><img src="<?php echo esc_url( $map['right'] ); ?>" alt=""></div>
				<?php
			}
		}

		$bottom = $opts['bottom_style'];
		if ( 'none' !== $bottom ) {
			$b_info = binlate_effect_get_images( $bottom );
			if ( is_array( $b_info ) && ! empty( $b_info['url'] ) ) {
				$full = ! empty( $b_info['full'] );
				$left = absint( $b_info['left'] );
				$w    = absint( $b_info['w'] );
				?>
				<style>
					.tet_bottom { position: fixed; bottom: 0; z-index: 9997; pointer-events: none; width: 100%; }
					<?php if ( $full ) : ?>
						.tet_bottom { height: 120px; background: url("<?php echo esc_url( $b_info['url'] ); ?>") repeat-x bottom center; background-size: auto 100%; }
					<?php else : ?>
						.tet_bottom img { position: absolute; bottom: 0; left: <?php echo (int) $left; ?>px; width: <?php echo (int) $w; ?>px; }
					<?php endif; ?>
					@media (max-width: 768px) { .tet_bottom { display: none; } }
				</style>
				<div class="tet_bottom">
					<?php if ( ! $full ) : ?>
						<img src="<?php echo esc_url( $b_info['url'] ); ?>" alt="">
					<?php endif; ?>
				</div>
				<?php
			}
		}
	}

	// 3. Audio elements + mute control shell
	$fw_on  = ! empty( $opts['enable_audio_firework'] );
	$tet_on = ! empty( $opts['enable_audio_tet'] );
	if ( $fw_on || $tet_on ) {
		if ( $fw_on ) {
			$fw_audio_url = BINLATE_EFFECT_URL . 'assets/audio/phao-hoa.mp3';
			?>
			<audio id="fwAudio" preload="none" style="display:none">
				<source src="<?php echo esc_url( $fw_audio_url ); ?>" type="audio/mpeg">
			</audio>
			<?php
		}
		if ( $tet_on ) {
			$tet_audio_url = BINLATE_EFFECT_URL . 'assets/audio/nhac-tet.mp3';
			?>
			<audio id="tetAudio" loop preload="none" style="display:none">
				<source src="<?php echo esc_url( $tet_audio_url ); ?>" type="audio/mpeg">
			</audio>
			<?php
		}
		?>
		<style>
			#binlate-audio-mute {
				position: fixed; bottom: 16px; right: 16px; z-index: 10000;
				border: 0; border-radius: 8px; padding: 8px 12px; cursor: pointer;
				background: rgba(44, 62, 80, 0.85); color: #fff; font-size: 13px;
				font-family: system-ui, sans-serif;
			}
			#binlate-audio-mute:focus { outline: 2px solid #1abc9c; outline-offset: 2px; }
		</style>
		<button type="button" id="binlate-audio-mute" hidden aria-pressed="false"></button>
		<?php
	}

	// 4. Fireworks canvas
	if ( ! empty( $opts['enable_firework'] ) ) {
		echo '<canvas id="fireworksCanvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9996;" aria-hidden="true"></canvas>';
	}
}
add_action( 'wp_footer', 'binlate_render_footer_effects' );
