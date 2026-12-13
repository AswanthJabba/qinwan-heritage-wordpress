<?php
/**
 * Site header: Mobile-first luxury architectural navigation.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
$is_hero_overlay = is_front_page();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<?php wp_head(); ?>
</head>
<body <?php body_class( $is_hero_overlay ? 'qw-page-home' : 'qw-page-interior' ); ?>>
<?php wp_body_open(); ?>

<a class="qw-skip-link" href="#qw-main"><?php esc_html_e( 'Skip to content', 'qinwan' ); ?></a>

<header class="qw-header <?php echo $is_hero_overlay ? 'qw-header--hero' : 'qw-header--solid'; ?>" id="qw-header" data-header>
	<div class="qw-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="qw-brand" aria-label="<?php esc_attr_e( 'Qinwan Signature Heritage Residences Home', 'qinwan' ); ?>">
			<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-gold.png' ) ); ?>"
			     alt="Qinwan — Signature Heritage Residences"
			     class="qw-brand-logo"
			     width="160"
			     height="71" />
		</a>

		<nav class="qw-desktop-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'qinwan' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'qw-nav-list',
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul class="qw-nav-list">';
				foreach ( qinwan_nav_items() as $item ) {
					$url = qinwan_page_url( $item['slug'] );
					echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $item['label'] ) . '</a></li>';
				}
				echo '<li class="qw-nav-brochure"><a href="' . esc_url( qinwan_brochure_url() ) . '" download="Qinwan-Digital-Brochure.pdf">Download Brochure</a></li>';
				echo '<li class="qw-nav-reserve"><a href="#reserve-now">Reserve Now</a></li>';
				echo '</ul>';
			}
			?>
		</nav>

		<div class="qw-header-mobile-actions">
			<button type="button" class="qw-btn qw-btn--sm qw-btn--olive" data-open-reserve>
				<?php esc_html_e( 'Reserve', 'qinwan' ); ?>
			</button>
			<button type="button"
			        class="qw-menu-toggle"
			        id="qw-menu-toggle"
			        aria-expanded="false"
			        aria-controls="qw-mobile-drawer"
			        aria-label="<?php esc_attr_e( 'Open Navigation Menu', 'qinwan' ); ?>">
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>

<div class="qw-mobile-drawer qw-weave-bg" id="qw-mobile-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site Navigation', 'qinwan' ); ?>">
	<div class="qw-drawer-top">
		<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-white.png' ) ); ?>"
		     alt="Qinwan"
		     class="qw-drawer-logo"
		     width="96"
		     height="130" />
		<button type="button" class="qw-drawer-close" id="qw-drawer-close" aria-label="<?php esc_attr_e( 'Close Navigation Menu', 'qinwan' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
	</div>

	<nav class="qw-drawer-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'qinwan' ); ?>">
		<ul>
			<?php foreach ( qinwan_nav_items() as $idx => $item ) : ?>
				<li>
					<a href="<?php echo esc_url( qinwan_page_url( $item['slug'] ) ); ?>">
						<span class="qw-drawer-num"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<div class="qw-drawer-actions">
		<button type="button" class="qw-btn qw-btn--gold qw-btn--full" data-open-reserve data-close-drawer>
			<?php esc_html_e( 'Reserve Now', 'qinwan' ); ?>
		</button>
		<a href="<?php echo esc_url( qinwan_brochure_url() ); ?>" class="qw-btn qw-btn--outline-light qw-btn--full" download="Qinwan-Digital-Brochure.pdf">
			<?php esc_html_e( 'Download Digital Brochure (PDF)', 'qinwan' ); ?>
		</a>
		<div class="qw-drawer-meta">
			<span>English</span>
			<span class="qw-dot-sep">&middot;</span>
			<span class="qw-phase2-lang">العربية (Phase 2 RTL)</span>
		</div>
	</div>
</div>

<main id="qw-main" class="qw-main">
