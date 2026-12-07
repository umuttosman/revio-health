<?php
/**
 * Tek sayfa (TR: /, EN: /en/).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$lang     = revio_lang();
$wa       = revio_whatsapp_url();
$license  = revio_opt( 'license_no' );
$phone    = revio_opt( 'phone' );
$email    = revio_opt( 'email' );
$address  = revio_opt_l( 'address' );
$hours    = revio_opt_l( 'hours' );
$map      = revio_opt( 'map_url' );
$nav      = revio_t( 'nav' );
$wa_label = $phone ? $phone : '+' . preg_replace( '/\D+/', '', revio_opt( 'whatsapp' ) );
$status   = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$messages = array(
	'ok'      => revio_t( 'form_ok' ),
	'missing' => revio_t( 'form_missing' ),
	'limit'   => revio_t( 'form_limit' ),
	'error'   => revio_t( 'form_error' ),
);
$hero_img = revio_img( 'room', 'hero-img', true );
$points   = revio_t( 'about_points' );
?>
<main id="main">

	<section class="hero">
		<div class="wrap hero-grid<?php echo $hero_img ? '' : ' is-solo'; ?>">
			<div class="hero-copy">
				<h1><?php revio_e( 'hero_title' ); ?></h1>
				<p class="lead"><?php revio_e( 'hero_text' ); ?></p>
				<div class="actions">
					<a class="btn btn-primary" href="#contact"><?php revio_e( 'hero_cta' ); ?><?php echo revio_icon( 'arrow' ); // phpcs:ignore ?></a>
					<?php if ( $wa ) : ?>
						<a class="btn btn-ghost" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php revio_e( 'hero_cta2' ); ?></a>
					<?php endif; ?>
				</div>
				<p class="hero-note"><?php revio_e( 'hero_note' ); ?></p>
			</div>
			<?php if ( $hero_img ) : ?>
				<div class="hero-visual">
					<span class="hero-frame" aria-hidden="true"></span>
					<figure class="hero-photo"><?php echo $hero_img; // phpcs:ignore ?></figure>
					<?php if ( $wa ) : ?>
						<a class="hero-badge" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">
							<span class="badge-icon"><?php echo revio_icon( 'chat' ); // phpcs:ignore ?></span>
							<span><small><?php revio_e( 'c_whatsapp' ); ?></small><?php echo esc_html( $wa_label ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="wrap">
			<dl class="facts">
				<?php if ( $license ) : ?>
					<div><dt><?php revio_e( 'license_label' ); ?></dt><dd><?php echo esc_html( $license ); ?></dd></div>
				<?php endif; ?>
				<?php foreach ( revio_t( 'facts' ) as $fact ) : ?>
					<div><dt><?php echo esc_html( $fact[0] ); ?></dt><dd><?php echo esc_html( $fact[1] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<div class="services">
		<div class="wrap">
			<ul>
				<?php foreach ( $points as $pt ) : ?>
					<li><span class="svc-icon"><?php echo revio_icon( $pt[0] ); // phpcs:ignore ?></span><?php echo esc_html( $pt[1] ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<section class="section section-sand" id="about">
		<div class="wrap">
			<header class="section-head">
				<h2><?php revio_e( 'about_title' ); ?></h2>
				<?php foreach ( revio_t( 'about_text' ) as $p ) : ?>
					<p><?php echo esc_html( $p ); ?></p>
				<?php endforeach; ?>
			</header>
			<ul class="tiles">
				<?php $consult = revio_img( 'consult' ); ?>
				<?php if ( $consult ) : ?>
					<li class="tile-photo"><?php echo $consult; // phpcs:ignore ?></li>
				<?php endif; ?>
				<?php foreach ( $points as $pt ) : ?>
					<li class="card">
						<span class="card-icon"><?php echo revio_icon( $pt[0] ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( $pt[1] ); ?></h3>
						<p><?php echo esc_html( $pt[2] ); ?></p>
					</li>
				<?php endforeach; ?>
				<li class="card card-cta">
					<h3><?php revio_e( 'contact_title' ); ?></h3>
					<p><?php revio_e( 'process_note' ); ?></p>
					<a class="btn btn-primary" href="#contact"><?php revio_e( 'cta_header' ); ?><?php echo revio_icon( 'arrow' ); // phpcs:ignore ?></a>
				</li>
			</ul>
		</div>
	</section>

	<section class="section" id="treatments">
		<div class="wrap">
			<header class="section-head">
				<h2><?php revio_e( 'treat_title' ); ?></h2>
				<p><?php revio_e( 'treat_intro' ); ?></p>
			</header>
			<?php $lab = revio_img( 'lab' ); ?>
			<div class="treat-grid<?php echo $lab ? '' : ' no-photo'; ?>">
				<?php if ( $lab ) : ?>
					<figure class="treat-photo"><?php echo $lab; // phpcs:ignore ?></figure>
				<?php endif; ?>
				<?php foreach ( revio_t( 'treatments' ) as $t ) : ?>
					<article class="card treat">
						<span class="card-icon"><?php echo revio_icon( $t[0] ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( $t[1] ); ?></h3>
						<p><?php echo esc_html( $t[2] ); ?></p>
						<p class="stay"><strong><?php revio_e( 'stay_label' ); ?></strong><?php echo esc_html( $t[3] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="note"><?php revio_e( 'treat_note' ); ?></p>
		</div>
	</section>

	<section class="section section-navy" id="process">
		<div class="wrap">
			<header class="section-head">
				<h2><?php revio_e( 'process_title' ); ?></h2>
			</header>
			<ol class="steps">
				<?php foreach ( revio_t( 'steps' ) as $i => $s ) : ?>
					<li>
						<span class="step-num"><?php echo esc_html( $i + 1 ); ?></span>
						<h3><?php echo esc_html( $s[0] ); ?></h3>
						<p><?php echo esc_html( $s[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php $bos = revio_img( 'bosphorus' ); ?>
			<?php if ( $bos ) : ?>
				<figure class="banner-photo"><?php echo $bos; // phpcs:ignore ?></figure>
			<?php endif; ?>
			<p class="note"><?php revio_e( 'process_note' ); ?></p>
		</div>
	</section>

	<section class="section" id="faq">
		<div class="wrap faq-grid">
			<header class="faq-head">
				<h2><?php revio_e( 'faq_title' ); ?></h2>
				<?php if ( $wa ) : ?>
					<a class="btn btn-dark" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php revio_e( 'hero_cta2' ); ?></a>
				<?php endif; ?>
			</header>
			<div class="faq">
				<?php foreach ( revio_t( 'faq' ) as $q ) : ?>
					<details>
						<summary><?php echo esc_html( $q[0] ); ?><span class="faq-icon"><?php echo revio_icon( 'plus' ); // phpcs:ignore ?></span></summary>
						<p><?php echo esc_html( $q[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-sand" id="contact">
		<div class="wrap">
			<div class="contact-box">
				<div class="contact-info">
					<?php $arr = revio_img( 'arrival' ); ?>
					<?php if ( $arr ) : ?>
						<figure class="contact-photo"><?php echo $arr; // phpcs:ignore ?></figure>
					<?php endif; ?>
					<h2><?php revio_e( 'contact_title' ); ?></h2>
					<p><?php revio_e( 'contact_text' ); ?></p>

					<dl class="contact-list">
						<?php if ( $wa ) : ?>
							<div><dt><?php revio_e( 'c_whatsapp' ); ?></dt><dd><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $wa_label ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $phone ) : ?>
							<div><dt><?php revio_e( 'c_phone' ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<div><dt><?php revio_e( 'c_email' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd></div>
						<?php endif; ?>
						<?php if ( $address ) : ?>
							<div><dt><?php revio_e( 'c_address' ); ?></dt><dd><?php echo nl2br( esc_html( $address ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $hours ) : ?>
							<div><dt><?php revio_e( 'c_hours' ); ?></dt><dd><?php echo esc_html( $hours ); ?></dd></div>
						<?php endif; ?>
					</dl>
				</div>

				<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php if ( isset( $messages[ $status ] ) ) : ?>
						<p class="form-msg <?php echo 'ok' === $status ? 'is-ok' : 'is-err'; ?>" role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
					<?php endif; ?>
					<input type="hidden" name="action" value="revio_contact">
					<input type="hidden" name="lang" value="<?php echo esc_attr( $lang ); ?>">
					<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
					<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

					<div class="field">
						<label for="f-name"><?php revio_e( 'f_name' ); ?> <span class="req">*</span></label>
						<input id="f-name" name="name" type="text" autocomplete="name" required>
					</div>
					<div class="field-row">
						<div class="field">
							<label for="f-email"><?php revio_e( 'f_email' ); ?></label>
							<input id="f-email" name="email" type="email" autocomplete="email">
						</div>
						<div class="field">
							<label for="f-phone"><?php revio_e( 'f_phone' ); ?></label>
							<?php $cc = 'en' === $lang ? 'gb' : 'tr'; $codes = revio_dial_codes(); ?>
							<div class="tel" data-tel>
								<button type="button" class="tel-cc" aria-haspopup="listbox" aria-expanded="false" aria-controls="f-cc-panel" data-tel-btn>
									<span class="flag <?php echo esc_attr( $cc ); ?>" data-tel-flag></span><span data-tel-dial>+<?php echo esc_html( $codes[ $cc ] ); ?></span><?php echo revio_icon( 'chevron' ); // phpcs:ignore ?>
									<span class="sr-only"><?php revio_e( 'f_cc' ); ?></span>
								</button>
								<input type="hidden" name="phone_cc" value="<?php echo esc_attr( $cc ); ?>" data-tel-cc>
								<input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel-national">
								<div class="tel-panel" id="f-cc-panel" hidden data-tel-panel>
									<input type="search" placeholder="<?php echo esc_attr( revio_t( 'f_cc_search' ) ); ?>" aria-label="<?php echo esc_attr( revio_t( 'f_cc_search' ) ); ?>" role="combobox" aria-expanded="true" aria-controls="f-cc-list" aria-autocomplete="list" autocomplete="off" data-tel-search>
									<ul class="tel-list" id="f-cc-list" role="listbox" aria-label="<?php echo esc_attr( revio_t( 'f_cc' ) ); ?>" data-tel-list></ul>
								</div>
							</div>
						</div>
					</div>
					<div class="field-row">
						<div class="field">
							<label for="f-country"><?php revio_e( 'f_country' ); ?></label>
							<input id="f-country" name="country" type="text" autocomplete="country-name">
						</div>
						<div class="field">
							<label for="f-treatment"><?php revio_e( 'f_treatment' ); ?></label>
							<select id="f-treatment" name="treatment">
								<option value=""><?php revio_e( 'f_treatment_0' ); ?></option>
								<?php foreach ( revio_t( 'treatments' ) as $t ) : ?>
									<option><?php echo esc_html( $t[1] ); ?></option>
								<?php endforeach; ?>
								<option><?php revio_e( 'f_treatment_x' ); ?></option>
							</select>
						</div>
					</div>
					<div class="field">
						<label for="f-travel"><?php revio_e( 'f_travel' ); ?></label>
						<input id="f-travel" name="travel" type="text" placeholder="<?php echo esc_attr( revio_t( 'f_travel_ph' ) ); ?>">
					</div>
					<div class="field">
						<label for="f-message"><?php revio_e( 'f_message' ); ?></label>
						<textarea id="f-message" name="message" rows="4" placeholder="<?php echo esc_attr( revio_t( 'f_message_ph' ) ); ?>"></textarea>
					</div>
					<label class="check">
						<input type="checkbox" name="consent" value="1" required>
						<span><?php revio_e( 'f_consent' ); ?> <span class="req">*</span></span>
					</label>
					<p class="form-legal">
						<?php revio_e( 'f_kvkk_pre' ); ?>
						<button type="button" class="link" data-open="kvkk"><?php revio_e( 'f_kvkk_link' ); ?></button><?php revio_e( 'f_kvkk_post' ); ?>
					</p>
					<button class="btn btn-primary" type="submit"><?php revio_e( 'f_submit' ); ?><?php echo revio_icon( 'arrow' ); // phpcs:ignore ?></button>
				</form>
			</div>

			<?php if ( $map ) : ?>
				<iframe class="map" src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php revio_e( 'c_address' ); ?>"></iframe>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
get_footer();
