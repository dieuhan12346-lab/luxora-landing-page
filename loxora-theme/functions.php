<?php
/**
 * Luxora — FP&A + Operating Automation marketing theme.
 * Bilingual VI/EN, no WooCommerce.
 *
 * @package loxora
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'LOXORA_VER', '1.0.0' );

function loxora_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus( array( 'primary' => 'Primary Menu' ) );
}
add_action( 'after_setup_theme', 'loxora_setup' );

function loxora_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	// Version = thời điểm sửa file (filemtime) → mỗi lần deploy đổi CSS/JS, trình duyệt và
	// LiteSpeed tự nạp bản mới, khách không phải hard-refresh.
	$css = $dir . '/assets/css/loxora.css';
	$js  = $dir . '/assets/js/loxora.js';
	wp_enqueue_style(
		'loxora-main',
		$uri . '/assets/css/loxora.css',
		array(),
		file_exists( $css ) ? filemtime( $css ) : LOXORA_VER
	);
	wp_enqueue_script(
		'loxora-main',
		$uri . '/assets/js/loxora.js',
		array(),
		file_exists( $js ) ? filemtime( $js ) : LOXORA_VER,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'loxora_assets' );

/* Toàn site chạy theme Luxora, không trang nào dùng Elementor nữa. Elementor + add-on
 * vẫn bơm CSS toàn cục (tô link/nút/heading/blockquote màu xanh) đè lên theme. Gỡ mọi
 * stylesheet của Elementor ở front-end để dứt xung đột tận gốc. Chạy priority cao để
 * gỡ SAU khi Elementor đã enqueue. */
function loxora_strip_elementor_css() {
	if ( is_admin() ) return;
	$styles = wp_styles();
	if ( ! $styles ) return;
	foreach ( (array) $styles->queue as $handle ) {
		if ( preg_match( '/elementor|xpro|swiper|^e-/i', $handle ) ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'loxora_strip_elementor_css', 9999 );

/* Marketing site — no comments, no emoji cruft. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
