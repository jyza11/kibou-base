<?php
/**
 * Front page (top page).
 *
 * @package jsd
 */

get_header();

// Content now lives in the admin: 職種 menu (CPT) + JSD設定 page.
$jobs      = jsd_get_jobs();
$stats     = jsd_content( 'stats' );
$strengths = jsd_content( 'strengths' );
$company   = jsd_content( 'company' );
$recruit   = jsd_content( 'recruit' );

// EST. year in the ABOUT badge is derived from 会社概要's 設立 field (row 2),
// not a separately editable field — so it can never drift out of sync.
$est_year = preg_replace( '/\D/', '', $company[2][1] );
?>

<main id="top">

	<!-- HERO -->
	<section class="jsd-hero">
		<div class="jsd-hero__panel" aria-hidden="true"></div>
		<div class="jsd-hero__media">
			<img src="<?php echo esc_url( jsd_image_url( 'jsd_hero_image', 'hero-team.jpg' ) ); ?>" alt="<?php esc_attr_e( 'JSDのチーム', 'jsd' ); ?>" width="1600" height="1200">
		</div>
		<div class="jsd-hero__ghost" aria-hidden="true">JSD</div>

		<div class="jsd-hero__inner">
			<div class="jsd-hero__card">
				<p class="jsd-eyebrow">— JAPAN SUPER DISPATCH</p>
				<h1 class="jsd-hero__title">
					<?php echo esc_html( jsd_content_field( 'hero', 0 ) ); ?><br>
					<?php echo esc_html( jsd_content_field( 'hero', 1 ) ); ?><br>
					<span><?php echo esc_html( jsd_content_field( 'hero', 2 ) ); ?></span>
				</h1>
				<div class="jsd-hero__lead">
					<p><?php echo esc_html( jsd_content_field( 'hero', 3 ) ); ?></p>
					<p><?php echo esc_html( jsd_content_field( 'hero', 4 ) ); ?></p>
					<p><?php echo esc_html( jsd_content_field( 'hero', 5 ) ); ?></p>
				</div>
			</div>

			<div class="jsd-hero__cta">
				<a class="jsd-btn jsd-btn--accent" href="#recruit"><?php echo esc_html( jsd_content_field( 'hero', 6 ) ); ?> <span aria-hidden="true">→</span></a>
				<a class="jsd-btn jsd-btn--outline" href="#contact"><?php echo esc_html( jsd_content_field( 'hero', 7 ) ); ?></a>
			</div>
		</div>

		<p class="jsd-hero__scroll jsd-mono">SCROLL ↓</p>
	</section>

	<!-- ABOUT -->
	<section id="about" class="jsd-section">
		<div class="jsd-wrap jsd-about__grid">
			<div class="jsd-about__text">
				<p class="jsd-eyebrow">— ABOUT US</p>
				<h2 class="jsd-h2" style="margin-bottom:32px;"><?php echo esc_html( jsd_content_field( 'about', 0 ) ); ?><br><?php echo esc_html( jsd_content_field( 'about', 1 ) ); ?></h2>
				<p><?php echo esc_html( jsd_content_field( 'about', 2 ) ); ?></p>
				<p><?php echo esc_html( jsd_content_field( 'about', 3 ) ); ?></p>
				<p><?php echo esc_html( jsd_content_field( 'about', 4 ) ); ?></p>

				<dl class="jsd-about__meta">
					<?php foreach ( $company as $row ) : ?>
						<div>
							<dt><?php echo esc_html( $row[0] ); ?></dt>
							<dd><?php echo esc_html( $row[1] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>

			<figure class="jsd-about__fig">
				<img src="<?php echo esc_url( jsd_image_url( 'jsd_about_image', 'team.jpg' ) ); ?>" alt="<?php esc_attr_e( '株式会社JSDのチーム', 'jsd' ); ?>" width="1400" height="900" loading="lazy">
				<figcaption class="jsd-about__badge">
					<strong>EST.<small><?php echo esc_html( $est_year ); ?></small></strong>
					<span><?php echo esc_html( jsd_content_field( 'about', 5 ) ); ?></span>
				</figcaption>
			</figure>
		</div>
	</section>

	<!-- JOBS -->
	<section id="jobs" class="jsd-section jsd-jobs">
		<div class="jsd-wrap">
			<div class="jsd-jobs__head">
				<div>
					<p class="jsd-eyebrow">— JOB CATEGORIES</p>
					<h2 class="jsd-h2"><?php echo esc_html( jsd_content_field( 'jobs_head', 0 ) ); ?><br><?php echo esc_html( jsd_content_field( 'jobs_head', 1 ) ); ?></h2>
				</div>
				<p class="jsd-note"><?php echo esc_html( jsd_content_field( 'jobs_head', 2 ) ); ?></p>
			</div>

			<div class="jsd-grid">
				<?php foreach ( $jobs as $job ) : ?>
					<article class="jsd-card">
						<span class="jsd-card__bar" aria-hidden="true"></span>
						<p class="jsd-card__tag"><?php echo esc_html( jsd_content_field( 'jobs_head', 3 ) ); ?> <?php echo esc_html( $job[0] ); ?></p>
						<h3 class="jsd-card__title"><?php echo esc_html( $job[1] ); ?></h3>
						<p class="jsd-card__desc"><?php echo esc_html( $job[2] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- RESULTS -->
	<section id="results" class="jsd-section">
		<div class="jsd-wrap">
			<p class="jsd-eyebrow">— OUR RESULTS</p>
			<h2 class="jsd-h2" style="margin-bottom:56px;"><?php echo esc_html( jsd_content_field( 'results_head', 0 ) ); ?><br><?php echo esc_html( jsd_content_field( 'results_head', 1 ) ); ?></h2>

			<div class="jsd-stats">
				<?php foreach ( $stats as $stat ) : ?>
					<div>
						<strong><?php echo esc_html( $stat[0] ); ?></strong>
						<span><?php echo esc_html( $stat[1] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="jsd-strength">
				<?php foreach ( $strengths as $item ) : ?>
					<article>
						<p class="jsd-card__tag">JSD STRENGTH</p>
						<h3><?php echo esc_html( $item[0] ); ?></h3>
						<p><?php echo esc_html( $item[1] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- RECRUIT -->
	<section id="recruit" class="jsd-recruit">
		<div class="jsd-recruit__ghost" aria-hidden="true">JOIN</div>
		<div class="jsd-wrap jsd-recruit__grid">
			<div>
				<p class="jsd-eyebrow">— RECRUIT</p>
				<h2><?php echo esc_html( jsd_content_field( 'recruit_head', 0 ) ); ?><br><?php echo esc_html( jsd_content_field( 'recruit_head', 1 ) ); ?></h2>
				<p class="jsd-recruit__lead"><?php echo esc_html( jsd_content_field( 'recruit_head', 2 ) ); ?></p>
			</div>
			<div>
				<dl>
					<?php foreach ( $recruit as $row ) : ?>
						<div class="jsd-recruit__row">
							<dt><?php echo esc_html( $row[0] ); ?></dt>
							<dd><?php echo esc_html( $row[1] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
				<a class="jsd-btn jsd-btn--white" href="#contact"><?php echo esc_html( jsd_content_field( 'recruit_head', 3 ) ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<!-- CONTACT -->
	<section id="contact" class="jsd-section jsd-contact">
		<div class="jsd-wrap">
			<p class="jsd-eyebrow">— CONTACT</p>
			<h2 class="jsd-h2"><?php echo esc_html( jsd_content_field( 'contact_head', 0 ) ); ?></h2>
			<p class="jsd-contact__lead"><?php echo esc_html( jsd_content_field( 'contact_head', 1 ) ); ?></p>

			<div class="jsd-contact__grid">
				<?php $tel = jsd_content_field( 'branding', 1 ); ?>
				<a class="jsd-contact__card" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ); ?>">
					<small>TEL</small>
					<b><?php echo esc_html( $tel ); ?></b>
					<em><?php echo esc_html( jsd_content_field( 'branding', 2 ) ); ?></em>
				</a>
				<?php $mail = jsd_content_field( 'branding', 3 ); ?>
				<a class="jsd-contact__card" href="mailto:<?php echo esc_attr( $mail ); ?>">
					<small>MAIL</small>
					<b><?php echo esc_html( $mail ); ?></b>
					<em><?php echo esc_html( jsd_content_field( 'branding', 4 ) ); ?></em>
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
