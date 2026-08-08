<?php
/**
 * Footer template.
 *
 * @package jsd
 */
?>
<footer class="jsd-footer">
	<div class="jsd-footer__inner">
		<div class="jsd-logo">
			<span class="jsd-logo__mark">JSD</span>
			<span class="jsd-logo__text"><?php echo esc_html( jsd_opt( 'jsd_logo_text', 'Japan Super Dispatch' ) ); ?></span>
		</div>
		<p class="jsd-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
