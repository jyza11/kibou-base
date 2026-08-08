<?php
/**
 * Header template.
 *
 * @package jsd
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="jsd-header">
	<div class="jsd-header__inner">
		<a class="jsd-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="jsd-logo__mark">JSD</span>
			<?php endif; ?>
			<span class="jsd-logo__text"><?php echo esc_html( jsd_opt( 'jsd_logo_text', 'Japan Super Dispatch' ) ); ?></span>
		</a>

		<nav class="jsd-nav" aria-label="<?php esc_attr_e( 'グローバルナビ', 'jsd' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'jsd_default_menu',
				)
			);
			?>
		</nav>

		<a class="jsd-btn jsd-btn--accent" href="<?php echo esc_url( home_url( '/#recruit' ) ); ?>">ENTRY <span aria-hidden="true">→</span></a>
	</div>
</header>
