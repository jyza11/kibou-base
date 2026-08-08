<?php
/**
 * 404 template.
 *
 * @package jsd
 */

get_header();
?>
<main class="jsd-page">
	<div class="jsd-wrap">
		<h1>404 — ページが見つかりません</h1>
		<div class="jsd-entry">
			<p>お探しのページは移動または削除された可能性があります。</p>
			<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a></p>
		</div>
	</div>
</main>
<?php
get_footer();
