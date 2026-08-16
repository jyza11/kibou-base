<?php
/**
 * JSD - Japan Super Dispatch theme functions.
 *
 * @package jsd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JSD_VERSION', '1.1.0' );

require get_template_directory() . '/inc/cpt-jobs.php';
require get_template_directory() . '/inc/settings.php';

/**
 * Theme setup.
 */
function jsd_setup() {
	load_theme_textdomain( 'jsd', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 32, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus(
		array(
			'primary' => __( 'グローバルナビ', 'jsd' ),
		)
	);
}
add_action( 'after_setup_theme', 'jsd_setup' );

/**
 * Enqueue styles.
 */
function jsd_assets() {
	wp_enqueue_style( 'jsd-style', get_stylesheet_uri(), array(), JSD_VERSION );
}
add_action( 'wp_enqueue_scripts', 'jsd_assets' );

/**
 * Get a theme option with fallback.
 *
 * @param string $key     Option key.
 * @param string $default Default value.
 * @return string
 */
function jsd_opt( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );
	return '' === $value ? $default : $value;
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function jsd_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'jsd_site',
		array(
			'title'    => __( 'JSD サイト設定', 'jsd' ),
			'priority' => 20,
		)
	);

	$fields = array(
		'jsd_logo_text'    => array( __( 'ロゴ横のテキスト', 'jsd' ), 'Japan Super Dispatch' ),
		'jsd_hero_line1'   => array( __( 'ヒーロー見出し 1行目', 'jsd' ), '日本最強の' ),
		'jsd_hero_line2'   => array( __( 'ヒーロー見出し 2行目', 'jsd' ), '派遣会社を' ),
		'jsd_hero_line3'   => array( __( 'ヒーロー見出し 3行目（赤字）', 'jsd' ), '目指す！！' ),
		'jsd_tel'          => array( __( '電話番号', 'jsd' ), '03-0000-0000' ),
		'jsd_tel_note'     => array( __( '電話受付時間', 'jsd' ), '平日 9:00 - 18:00' ),
		'jsd_email'        => array( __( 'メールアドレス', 'jsd' ), 'info@example.com' ),
		'jsd_email_note'   => array( __( 'メール受付時間', 'jsd' ), '24時間受付' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field[1],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field[0],
				'section' => 'jsd_site',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'jsd_hero_image',
		array( 'sanitize_callback' => 'absint' )
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'jsd_hero_image',
			array(
				'label'     => __( 'ヒーロー画像', 'jsd' ),
				'section'   => 'jsd_site',
				'mime_type' => 'image',
			)
		)
	);

	$wp_customize->add_setting(
		'jsd_about_image',
		array( 'sanitize_callback' => 'absint' )
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'jsd_about_image',
			array(
				'label'     => __( '会社概要の画像', 'jsd' ),
				'section'   => 'jsd_site',
				'mime_type' => 'image',
			)
		)
	);
}
add_action( 'customize_register', 'jsd_customize_register' );

/**
 * Return an image URL from a customizer media setting, with a bundled fallback.
 *
 * @param string $mod      Theme mod key.
 * @param string $fallback Fallback file name inside assets/images.
 * @return string
 */
function jsd_image_url( $mod, $fallback ) {
	$id = (int) get_theme_mod( $mod, 0 );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return get_template_directory_uri() . '/assets/images/' . $fallback;
}

/**
 * Fallback menu when no menu is assigned.
 */
function jsd_default_menu() {
	$items = array(
		'#about'   => '会社概要',
		'#jobs'    => '職種',
		'#results' => '実績',
		'#recruit' => '採用情報',
		'#contact' => 'お問い合わせ',
	);
	echo '<ul>';
	foreach ( $items as $href => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' ) . $href ), esc_html( $label ) );
	}
	echo '</ul>';
}
