<?php
/**
 * Static page template.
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
				<h1><?php the_title(); ?></h1>
				<div class="jsd-entry"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
