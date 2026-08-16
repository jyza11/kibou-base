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
					<?php echo esc_html( jsd_opt( 'jsd_hero_line1', '日本最強の' ) ); ?><br>
					<?php echo esc_html( jsd_opt( 'jsd_hero_line2', '派遣会社を' ) ); ?><br>
					<span><?php echo esc_html( jsd_opt( 'jsd_hero_line3', '目指す！！' ) ); ?></span>
				</h1>
				<div class="jsd-hero__lead">
					<p>株式会社JSD ── Japan Super Dispatch。</p>
					<p>挑戦者の派遣会社です。</p>
					<p>働く人にも、企業にも、本気で向き合う。ここから、日本一へ。</p>
				</div>
			</div>

			<div class="jsd-hero__cta">
				<a class="jsd-btn jsd-btn--accent" href="#recruit">お仕事を探す <span aria-hidden="true">→</span></a>
				<a class="jsd-btn jsd-btn--outline" href="#contact">企業のご担当者様</a>
			</div>
		</div>

		<p class="jsd-hero__scroll jsd-mono">SCROLL ↓</p>
	</section>

	<!-- ABOUT -->
	<section id="about" class="jsd-section">
		<div class="jsd-wrap jsd-about__grid">
			<div class="jsd-about__text">
				<p class="jsd-eyebrow">— ABOUT US</p>
				<h2 class="jsd-h2" style="margin-bottom:32px;">挑戦者として、<br>日本一を狙う。</h2>
				<p>株式会社JSD（Japan Super Dispatch）は、2025年に設立された新進気鋭の派遣会社です。</p>
				<p>「日本最強の派遣会社になる」──それが私たちの掲げる、まっすぐな目標。若いエネルギーとスピード感で、業界の常識を塗り替えていきます。</p>
				<p>まだ小さな会社だからこそ、一人ひとりのスタッフ、一社一社のクライアントに、本気で向き合えます。共に成長し、共に勝つ。それがJSDの流儀です。</p>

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
					<strong>EST.<small>2025</small></strong>
					<span>CHALLENGER SPIRIT</span>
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
					<h2 class="jsd-h2">あなたに合う、<br>働き方が見つかる。</h2>
				</div>
				<p class="jsd-note">多彩な業界・職種の求人を取り揃えています。経験・スキル・ライフスタイルに合わせて選べます。</p>
			</div>

			<div class="jsd-grid">
				<?php foreach ( $jobs as $job ) : ?>
					<article class="jsd-card">
						<span class="jsd-card__bar" aria-hidden="true"></span>
						<p class="jsd-card__tag">POINT <?php echo esc_html( $job[0] ); ?></p>
						<h3 class="jsd-card__title"><?php echo esc_html( $job[1] ); ?></h3>
						<p class="jsd-card__desc"><?php echo esc_html( $job[2] ); ?></p>
						<p class="jsd-card__more">MORE →</p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- RESULTS -->
	<section id="results" class="jsd-section">
		<div class="jsd-wrap">
			<p class="jsd-eyebrow">— OUR RESULTS</p>
			<h2 class="jsd-h2" style="margin-bottom:56px;">数字が語る、<br>JSDの挑戦。</h2>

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
				<h2>一緒に、<br>未来をつくろう。</h2>
				<p class="jsd-recruit__lead">株式会社JSDでは、あなたのキャリアを一緒に描いてくれる仲間を募集しています。未経験歓迎・研修充実・キャリアパス明確。</p>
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
				<a class="jsd-btn jsd-btn--white" href="#contact">エントリーする <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<!-- CONTACT -->
	<section id="contact" class="jsd-section jsd-contact">
		<div class="jsd-wrap">
			<p class="jsd-eyebrow">— CONTACT</p>
			<h2 class="jsd-h2">まずは、話を聞かせてください。</h2>
			<p class="jsd-contact__lead">お仕事をお探しの方、人材をお探しの企業様、どちらもお気軽にお問い合わせください。</p>

			<div class="jsd-contact__grid">
				<?php $tel = jsd_opt( 'jsd_tel', '03-0000-0000' ); ?>
				<a class="jsd-contact__card" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ); ?>">
					<small>TEL</small>
					<b><?php echo esc_html( $tel ); ?></b>
					<em><?php echo esc_html( jsd_opt( 'jsd_tel_note', '平日 9:00 - 18:00' ) ); ?></em>
				</a>
				<?php $mail = jsd_opt( 'jsd_email', 'info@example.com' ); ?>
				<a class="jsd-contact__card" href="mailto:<?php echo esc_attr( $mail ); ?>">
					<small>MAIL</small>
					<b><?php echo esc_html( $mail ); ?></b>
					<em><?php echo esc_html( jsd_opt( 'jsd_email_note', '24時間受付' ) ); ?></em>
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
