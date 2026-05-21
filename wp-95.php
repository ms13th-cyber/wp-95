<?php
/**
 * Plugin Name: WP-95
 * Description: WordPress管理画面をWindows 95風に変更します。
 * Version: 1.0.1
 * Tested up to: 7.0.0
 * Requires PHP: 8.3.23
 * Author: masato shibuya(Image-box Co., Ltd.)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_enqueue_scripts', function() {
	wp_enqueue_style( 'wp-95-style', plugins_url( 'assets/css/classic-ui.css', __FILE__ ) );
});

// 管理バー（上部）もグレーにするために追加
add_action( 'wp_enqueue_scripts', function() {
	if ( is_user_logged_in() ) {
		wp_enqueue_style( 'wp-95-style', plugins_url( 'assets/css/classic-ui.css', __FILE__ ) );
	}
});


require_once __DIR__ . '/plugin-update-checker/plugin-update-checker.php';

$updateChecker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
	'https://github.com/ms13th-cyber/wp-95/',
	__FILE__,
	'wp-95'
);

$updateChecker->setBranch('main');