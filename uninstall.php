<?php
/**
 * Uninstall Binlate Effects — remove stored options.
 *
 * @package Binlate_Effect
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'binlate_effect_options' );
