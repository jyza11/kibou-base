<?php
/**
 * Front page (top page).
 *
 * @package jsd
 */

get_header();

$jobs = array(
	array( '01', '営業・販売スタッフ', '家電量販店・キャリアショップでの接客・販売業務。未経験から高収入を目指せる主力ポジション。' ),
	array( '02', 'オフィスワーク', '一般事務・データ入力・受付など。安定した勤務時間で長期就業が可能です。' ),
	array( '03', 'IT・エンジニア', 'システム開発・インフラ・ヘルプデスク。スキルに応じた案件を多数ご紹介しています。' ),
	array( '04', '軽作業・物流', '倉庫内でのピッキング・仕分け・梱包業務。シフトの柔軟性が魅力です。' ),
);

$stats = array(
	array( '2025', '設立年 — 挑戦は始まったばかり' ),
	array( 'No.1', '目指すは日本最強' ),
	array( '100%', '本気度' ),
	array( '∞', '可能性' ),
);

$strengths = array(
	array( 'スピード対応', '少数精鋭だからこそ実現できる、即断即決のマッチング。ご相談から最短即日で動きます。' ),
	array( '本気のサポート', 'スタッフ一人ひとりに担当が寄り添い、キャリアも生活も本気で応援します。' ),
	array( '未来志向のパートナー', '共に成長する企業として、クライアントの事業拡大を長期目線で支えます。' ),
);

$company = array(
	array( '会社名', '株式会社JSD' ),
	array( '英名', 'Japan Super Dispatch' ),
	array( '設立', '2025年' ),
	array( 'ミッション', '日本最強の派遣会社を目指す' ),
);

$recruit = array(
	array( '応募資格', '18歳以上（高校生不可）／未経験歓迎' ),
	array( '勤務地', '関東エリア各所（希望を考慮）' ),
	array( '給与', '時給1,200円〜3,000円 ／ 日給11,000円〜' ),
	array( '待遇', '各種社保完備・交通費支給・研修制度あり' ),
);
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
