<?php
/**
 * JSD設定 — settings page for the fixed-length content sections.
 *
 * 実績・強み・会社概要・採用情報 have a fixed number of rows; staff edit
 * the text, not the row count. Stored in one option: jsd_content.
 *
 * Security notes (deliberate, part of the audit trail):
 * - Nonce: settings_fields() prints it; options.php verifies it for us.
 * - Capability: 'manage_options' checked by WP for the menu AND on save.
 * - Input: every value passes jsd_content_sanitize() before hitting the DB.
 * - Output: the template escapes with esc_html() at print time.
 *
 * @package jsd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Section definitions: titles, column labels, fixed default rows.
 *
 * The defaults double as fallback content until staff first save.
 *
 * @return array
 */
function jsd_content_sections() {
	return array(
		'branding'     => array(
			'title'      => __( 'ロゴ・電話・メール', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( 'ロゴ横のテキスト', 'jsd' ),
				__( '電話番号', 'jsd' ),
				__( '電話受付時間', 'jsd' ),
				__( 'メールアドレス', 'jsd' ),
				__( 'メール受付時間', 'jsd' ),
			),
			'rows'       => array(
				array( 'Japan Super Dispatch' ),
				array( '03-0000-0000' ),
				array( '平日 9:00 - 18:00' ),
				array( 'info@example.com' ),
				array( '24時間受付' ),
			),
		),
		'hero'         => array(
			'title'      => __( 'HERO（トップの見出し）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し 1行目', 'jsd' ),
				__( '見出し 2行目', 'jsd' ),
				__( '見出し 3行目（赤字）', 'jsd' ),
				__( 'キャッチコピー 1行目', 'jsd' ),
				__( 'キャッチコピー 2行目', 'jsd' ),
				__( 'キャッチコピー 3行目', 'jsd' ),
				__( 'ボタン「お仕事を探す」側', 'jsd' ),
				__( 'ボタン「企業のご担当者様」側', 'jsd' ),
			),
			'rows'       => array(
				array( '日本最強の' ),
				array( '派遣会社を' ),
				array( '目指す！！' ),
				array( '株式会社JSD ── Japan Super Dispatch。' ),
				array( '挑戦者の派遣会社です。' ),
				array( '働く人にも、企業にも、本気で向き合う。ここから、日本一へ。' ),
				array( 'お仕事を探す' ),
				array( '企業のご担当者様' ),
			),
		),
		'about'        => array(
			'title'      => __( 'ABOUT（会社紹介）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し 1行目', 'jsd' ),
				__( '見出し 2行目', 'jsd' ),
				__( '本文 1段落目', 'jsd' ),
				__( '本文 2段落目', 'jsd' ),
				__( '本文 3段落目', 'jsd' ),
				__( '写真バッジの文字', 'jsd' ),
			),
			'rows'       => array(
				array( '挑戦者として、' ),
				array( '日本一を狙う。' ),
				array( '株式会社JSD（Japan Super Dispatch）は、2025年に設立された新進気鋭の派遣会社です。' ),
				array( '「日本最強の派遣会社になる」──それが私たちの掲げる、まっすぐな目標。若いエネルギーとスピード感で、業界の常識を塗り替えていきます。' ),
				array( 'まだ小さな会社だからこそ、一人ひとりのスタッフ、一社一社のクライアントに、本気で向き合えます。共に成長し、共に勝つ。それがJSDの流儀です。' ),
				array( 'CHALLENGER SPIRIT' ),
			),
		),
		'jobs_head'    => array(
			'title'      => __( 'JOBS（職種セクションの見出し）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し 1行目', 'jsd' ),
				__( '見出し 2行目', 'jsd' ),
				__( '説明文', 'jsd' ),
				__( '各カードのラベル（番号の前の文字）', 'jsd' ),
			),
			'rows'       => array(
				array( 'あなたに合う、' ),
				array( '働き方が見つかる。' ),
				array( '多彩な業界・職種の求人を取り揃えています。経験・スキル・ライフスタイルに合わせて選べます。' ),
				array( 'POINT' ),
			),
		),
		'results_head' => array(
			'title'      => __( 'RESULTS（実績セクションの見出し）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し 1行目', 'jsd' ),
				__( '見出し 2行目', 'jsd' ),
			),
			'rows'       => array(
				array( '数字が語る、' ),
				array( 'JSDの挑戦。' ),
			),
		),
		'stats'     => array(
			'title'      => __( '実績（数字4つ）', 'jsd' ),
			'cols'       => array( __( '数値', 'jsd' ), __( '説明', 'jsd' ) ),
			'row_labels' => array(
				__( '① 設立年の数字', 'jsd' ),
				__( '② 目標・キャッチコピー', 'jsd' ),
				__( '③ 本気度', 'jsd' ),
				__( '④ 可能性', 'jsd' ),
			),
			'rows'       => array(
				array( '2025', '設立年 — 挑戦は始まったばかり' ),
				array( 'No.1', '目指すは日本最強' ),
				array( '100%', '本気度' ),
				array( '∞', '可能性' ),
			),
		),
		'strengths' => array(
			'title'      => __( '強み（3つ）', 'jsd' ),
			'cols'       => array( __( 'タイトル', 'jsd' ), __( '説明', 'jsd' ) ),
			'row_labels' => array(
				__( '① 強みその1', 'jsd' ),
				__( '② 強みその2', 'jsd' ),
				__( '③ 強みその3', 'jsd' ),
			),
			'rows'       => array(
				array( 'スピード対応', '少数精鋭だからこそ実現できる、即断即決のマッチング。ご相談から最短即日で動きます。' ),
				array( '本気のサポート', 'スタッフ一人ひとりに担当が寄り添い、キャリアも生活も本気で応援します。' ),
				array( '未来志向のパートナー', '共に成長する企業として、クライアントの事業拡大を長期目線で支えます。' ),
			),
		),
		'company'   => array(
			'title'       => __( '会社概要', 'jsd' ),
			'cols'        => array( __( '項目', 'jsd' ), __( '内容', 'jsd' ) ),
			// Column 0 (会社名・英名…) is the row's identity, not content — fixed, not editable.
			'locked_cols' => array( 0 ),
			'rows'        => array(
				array( '会社名', '株式会社JSD' ),
				array( '英名', 'Japan Super Dispatch' ),
				array( '設立', '2025年' ),
				array( 'ミッション', '日本最強の派遣会社を目指す' ),
			),
		),
		'recruit_head' => array(
			'title'      => __( 'RECRUIT（採用セクションの見出し）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し 1行目', 'jsd' ),
				__( '見出し 2行目', 'jsd' ),
				__( '説明文', 'jsd' ),
				__( 'ボタンの文字', 'jsd' ),
			),
			'rows'       => array(
				array( '一緒に、' ),
				array( '未来をつくろう。' ),
				array( '株式会社JSDでは、あなたのキャリアを一緒に描いてくれる仲間を募集しています。未経験歓迎・研修充実・キャリアパス明確。' ),
				array( 'エントリーする' ),
			),
		),
		'recruit'   => array(
			'title'       => __( '採用情報', 'jsd' ),
			'cols'        => array( __( '項目', 'jsd' ), __( '内容', 'jsd' ) ),
			'locked_cols' => array( 0 ),
			'rows'        => array(
				array( '応募資格', '18歳以上（高校生不可）／未経験歓迎' ),
				array( '勤務地', '関東エリア各所（希望を考慮）' ),
				array( '給与', '時給1,200円〜3,000円 ／ 日給11,000円〜' ),
				array( '待遇', '各種社保完備・交通費支給・研修制度あり' ),
			),
		),
		'contact_head' => array(
			'title'      => __( 'CONTACT（問い合わせセクションの見出し）', 'jsd' ),
			'cols'       => array( __( '内容', 'jsd' ) ),
			'row_labels' => array(
				__( '見出し', 'jsd' ),
				__( '説明文', 'jsd' ),
			),
			'rows'       => array(
				array( 'まずは、話を聞かせてください。' ),
				array( 'お仕事をお探しの方、人材をお探しの企業様、どちらもお気軽にお問い合わせください。' ),
			),
		),
	);
}

/**
 * Read one section's rows, saved values over defaults.
 *
 * @param string $key Section key: stats|strengths|company|recruit.
 * @return array[] Rows shaped array( col0, col1 ) — same shape the template loops over.
 */
function jsd_content( $key ) {
	$sections = jsd_content_sections();
	if ( ! isset( $sections[ $key ] ) ) {
		return array();
	}

	$rows  = $sections[ $key ]['rows'];
	$saved = get_option( 'jsd_content', array() );

	foreach ( $rows as $i => $row ) {
		foreach ( $row as $j => $default ) {
			if ( isset( $saved[ $key ][ $i ][ $j ] ) && '' !== $saved[ $key ][ $i ][ $j ] ) {
				$rows[ $i ][ $j ] = $saved[ $key ][ $i ][ $j ];
			}
		}
	}
	return $rows;
}

/**
 * Read a single field out of a section — for sections that are really a
 * list of independent one-column fields (hero, about…), not a table.
 *
 * @param string $key Section key.
 * @param int    $i   Row index.
 * @param int    $j   Column index, default 0 (all current single-col sections use it).
 * @return string
 */
function jsd_content_field( $key, $i, $j = 0 ) {
	$rows = jsd_content( $key );
	return isset( $rows[ $i ][ $j ] ) ? $rows[ $i ][ $j ] : '';
}

/**
 * Sanitize the whole jsd_content option on save.
 *
 * Only keys defined in jsd_content_sections() survive; everything else is
 * dropped, so unexpected POST data can never reach the database.
 *
 * @param mixed $input Raw POST value.
 * @return array
 */
function jsd_content_sanitize( $input ) {
	$clean = array();
	if ( ! is_array( $input ) ) {
		return $clean;
	}

	foreach ( jsd_content_sections() as $key => $section ) {
		$locked = isset( $section['locked_cols'] ) ? $section['locked_cols'] : array();
		foreach ( $section['rows'] as $i => $row ) {
			foreach ( $row as $j => $default ) {
				// Locked columns (row labels) are never accepted from input, even if a
				// crafted request includes one — the form never renders them either.
				if ( in_array( $j, $locked, true ) ) {
					continue;
				}
				$raw = isset( $input[ $key ][ $i ][ $j ] ) ? $input[ $key ][ $i ][ $j ] : '';
				$clean[ $key ][ $i ][ $j ] = sanitize_text_field( wp_unslash( $raw ) );
			}
		}
	}
	return $clean;
}

/**
 * Register the option + the admin menu page.
 */
function jsd_settings_init() {
	register_setting(
		'jsd_content_group',
		'jsd_content',
		array( 'sanitize_callback' => 'jsd_content_sanitize' )
	);
}
add_action( 'admin_init', 'jsd_settings_init' );

/**
 * Add JSD設定 to the admin menu.
 */
function jsd_settings_menu() {
	add_menu_page(
		__( 'JSD設定', 'jsd' ),
		__( 'JSD設定', 'jsd' ),
		'manage_options',
		'jsd-settings',
		'jsd_settings_page',
		'dashicons-admin-generic',
		22
	);
}
add_action( 'admin_menu', 'jsd_settings_menu' );

/**
 * Render the settings page.
 */
function jsd_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'JSD設定', 'jsd' ); ?></h1>
		<p><?php esc_html_e( 'トップページの文言を編集できます。空欄にすると初期の文言に戻ります。', 'jsd' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'jsd_content_group' ); // nonce + option group. ?>
			<?php foreach ( jsd_content_sections() as $key => $section ) : ?>
				<h2><?php echo esc_html( $section['title'] ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					$locked = isset( $section['locked_cols'] ) ? $section['locked_cols'] : array();
					$editable_count = count( $section['cols'] ) - count( $locked );
					foreach ( jsd_content( $key ) as $i => $row ) :
						// A row's heading is either an explicit label, or — for company/
						// recruit — the locked column itself (会社名, 応募資格…), which
						// already says what the row is.
						$heading = isset( $section['row_labels'][ $i ] )
							? $section['row_labels'][ $i ]
							: ( in_array( 0, $locked, true ) ? $row[0] : '' );
						?>
						<tr>
							<th scope="row" style="white-space:nowrap;vertical-align:top;padding-top:20px;">
								<?php echo esc_html( $heading ); ?>
							</th>
							<td style="padding:8px 10px 8px 0;">
								<?php foreach ( $row as $j => $value ) : ?>
									<?php if ( in_array( $j, $locked, true ) ) : ?>
										<?php continue; ?>
									<?php endif; ?>
									<label style="display:block;margin-bottom:8px;">
										<?php if ( $editable_count > 1 ) : ?>
											<span style="display:block;font-size:12px;color:#646970;"><?php echo esc_html( $section['cols'][ $j ] ); ?></span>
										<?php endif; ?>
										<?php if ( mb_strlen( $value ) > 30 ) : ?>
											<textarea name="jsd_content[<?php echo esc_attr( $key ); ?>][<?php echo esc_attr( $i ); ?>][<?php echo esc_attr( $j ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
										<?php else : ?>
											<input type="text" name="jsd_content[<?php echo esc_attr( $key ); ?>][<?php echo esc_attr( $i ); ?>][<?php echo esc_attr( $j ); ?>]" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
										<?php endif; ?>
									</label>
								<?php endforeach; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button( __( '保存', 'jsd' ) ); ?>
		</form>
	</div>
	<?php
}
