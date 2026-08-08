<?php
/**
 * Single post template.
 *
 * @package jsd
 */

get_header();
?>
<main class="jsd-page">
	<div class="jsd-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<time class="jsd-mono" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure style="margin:0 0 32px;"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="jsd-entry"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
