<?php
/**
 * Fallback index / blog listing.
 *
 * @package jsd
 */

get_header();
?>
<main class="jsd-page">
	<div class="jsd-wrap">
		<?php if ( have_posts() ) : ?>
			<h1><?php echo is_home() ? esc_html( get_bloginfo( 'name' ) ) : get_the_archive_title(); ?></h1>
			<div class="jsd-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class(); ?>>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="jsd-entry"><?php the_excerpt(); ?></div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<div class="jsd-pagination"><?php echo wp_kses_post( paginate_links() ); ?></div>
		<?php else : ?>
			<h1><?php esc_html_e( '記事が見つかりませんでした', 'jsd' ); ?></h1>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
