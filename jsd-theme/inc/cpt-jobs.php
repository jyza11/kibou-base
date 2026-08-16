<?php
/**
 * 職種 (job categories) custom post type.
 *
 * Staff add/remove/reorder job cards like normal posts.
 * Number badges (01, 02…) are generated from the display order.
 *
 * @package jsd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the jsd_job post type.
 */
function jsd_register_job_cpt() {
	register_post_type(
		'jsd_job',
		array(
			'labels'       => array(
				'name'               => __( '職種', 'jsd' ),
				'singular_name'      => __( '職種', 'jsd' ),
				'add_new'            => __( '新規追加', 'jsd' ),
				'add_new_item'       => __( '職種を追加', 'jsd' ),
				'edit_item'          => __( '職種を編集', 'jsd' ),
				'not_found'          => __( '職種が見つかりません', 'jsd' ),
				'all_items'          => __( '職種一覧', 'jsd' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_position' => 21,
			'menu_icon'    => 'dashicons-id-alt',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
			'hierarchical' => false,
		)
	);
}
add_action( 'init', 'jsd_register_job_cpt' );

/**
 * Get job rows for the front page: array( number, title, description ).
 *
 * Falls back to the original demo content while no jobs exist yet.
 *
 * @return array[]
 */
function jsd_get_jobs() {
	$posts = get_posts(
		array(
			'post_type'   => 'jsd_job',
			'numberposts' => -1,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
			'post_status' => 'publish',
		)
	);

	if ( ! $posts ) {
		return array(
			array( '01', '営業・販売スタッフ', '家電量販店・キャリアショップでの接客・販売業務。未経験から高収入を目指せる主力ポジション。' ),
			array( '02', 'オフィスワーク', '一般事務・データ入力・受付など。安定した勤務時間で長期就業が可能です。' ),
			array( '03', 'IT・エンジニア', 'システム開発・インフラ・ヘルプデスク。スキルに応じた案件を多数ご紹介しています。' ),
			array( '04', '軽作業・物流', '倉庫内でのピッキング・仕分け・梱包業務。シフトの柔軟性が魅力です。' ),
		);
	}

	$jobs = array();
	foreach ( $posts as $i => $post ) {
		$jobs[] = array(
			sprintf( '%02d', $i + 1 ),
			get_the_title( $post ),
			wp_strip_all_tags( $post->post_content ),
		);
	}
	return $jobs;
}
