<?php
defined( 'ABSPATH' ) || exit;
$lang    = revio_lang();
$home    = revio_url();
$landing = revio_is_landing();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php revio_e( 'skip' ); ?></a>

<header class="site-header" data-header>
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( $home ); ?>" aria-label="Revio Health Centre">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand-logo', 'alt' => 'Revio Health Centre' ) ); ?>
			<?php else : ?>
				<?php echo revio_logo(); // phpcs:ignore ?>
			<?php endif; ?>
		</a>

		<nav class="nav" id="site-nav" aria-label="<?php revio_e( 'menu' ); ?>" data-nav>
			<ul>
				<?php foreach ( revio_t( 'nav' ) as $id => $label ) : ?>
					<li><a href="<?php echo esc_url( ( $landing ? '' : $home ) . '#' . $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a class="nav-cta" href="<?php echo esc_url( ( $landing ? '' : $home ) . '#contact' ); ?>"><?php revio_e( 'cta_header' ); ?></a>
		</nav>

		<div class="header-tools">
			<div class="lang" role="group" aria-label="<?php revio_e( 'lang_label' ); ?>">
				<a href="<?php echo esc_url( revio_url( 'tr' ) ); ?>" hreflang="tr" lang="tr" <?php echo 'tr' === $lang ? 'aria-current="true"' : ''; ?>>TR</a>
				<a href="<?php echo esc_url( revio_url( 'en' ) ); ?>" hreflang="en" lang="en" <?php echo 'en' === $lang ? 'aria-current="true"' : ''; ?>>EN</a>
			</div>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
				<span class="nav-toggle-open"><?php echo revio_icon( 'menu' ); // phpcs:ignore ?></span>
				<span class="nav-toggle-close"><?php echo revio_icon( 'close' ); // phpcs:ignore ?></span>
				<span class="sr-only"><?php revio_e( 'menu' ); ?></span>
			</button>
		</div>
	</div>
</header>
