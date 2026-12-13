<?php
/**
 * Theme helper functions and reusable architectural components.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return theme asset URL with optional cache-busting mtime.
 */
function qinwan_asset( string $relative_path ): string {
	$clean = ltrim( $relative_path, '/' );
	$file  = get_template_directory() . '/assets/' . $clean;
	$url   = get_template_directory_uri() . '/assets/' . $clean;
	if ( file_exists( $file ) ) {
		return add_query_arg( 'v', (string) filemtime( $file ), $url );
	}
	return $url;
}

/**
 * Return canonical URL for a named Qinwan section slug.
 */
function qinwan_page_url( string $slug ): string {
	if ( '' === $slug || 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Return brochure PDF download URL (local asset when bundled, or GitHub Pages CDN fallback).
 */
function qinwan_brochure_url(): string {
	$local = get_template_directory() . '/assets/Qinwan-Digital-Brochure.pdf';
	if ( file_exists( $local ) ) {
		return qinwan_asset( 'Qinwan-Digital-Brochure.pdf' );
	}
	return 'https://aswanthjabba.github.io/qinwan-heritage-wordpress/Qinwan-Digital-Brochure.pdf';
}

/**
 * Output an architectural image tag with explicit aspect hints and clean alt text.
 */
function qinwan_img( string $image_name, string $alt, string $class = '', bool $eager = false, string $sizes = '(max-width: 768px) 100vw, 50vw' ): string {
	$rel  = 'images/' . ltrim( $image_name, '/' );
	$path = get_template_directory() . '/assets/' . $rel;
	$src  = esc_url( qinwan_asset( $rel ) );
	$dims = '';
	if ( file_exists( $path ) ) {
		$info = @getimagesize( $path );
		if ( is_array( $info ) && ! empty( $info[0] ) && ! empty( $info[1] ) ) {
			$dims = sprintf( ' width="%d" height="%d"', (int) $info[0], (int) $info[1] );
		}
	}
	$loading = $eager ? 'loading="eager" fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"';
	$cls     = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	$img     = sprintf(
		'<img src="%s" alt="%s"%s%s %s />',
		$src,
		esc_attr( $alt ),
		$cls,
		$dims,
		$loading
	);

	// Serve next-gen WebP (full + 720w mobile variant) with the JPEG as universal fallback.
	$srcset = qinwan_webp_srcset( $rel );
	if ( '' === $srcset ) {
		return $img;
	}
	return sprintf(
		'<picture><source type="image/webp" srcset="%s" sizes="%s" />%s</picture>',
		esc_attr( $srcset ),
		esc_attr( $sizes ),
		$img
	);
}

/**
 * Build a WebP srcset (720w + original width) for a theme image when the variants exist.
 */
function qinwan_webp_srcset( string $rel ): string {
	$base = preg_replace( '/\.(jpe?g|png)$/i', '', $rel );
	if ( $base === $rel ) {
		return '';
	}
	$dir  = get_template_directory() . '/assets/';
	$full = $dir . $base . '.webp';
	if ( ! file_exists( $full ) ) {
		return '';
	}
	$info  = @getimagesize( $full );
	$width = is_array( $info ) ? (int) $info[0] : 1080;
	$set   = array();
	if ( file_exists( $dir . $base . '-720.webp' ) ) {
		$set[] = esc_url( qinwan_asset( $base . '-720.webp' ) ) . ' 720w';
	}
	$set[] = esc_url( qinwan_asset( $base . '.webp' ) ) . ' ' . $width . 'w';
	return implode( ', ', $set );
}

/**
 * Render the 3-pillar brochure running indicator bar.
 *
 * @param string $active One of 'madinah', 'qinwan', or 'ownership'.
 */
function qinwan_pillar_bar( string $active = 'madinah' ): string {
	$pillars = array(
		'madinah'   => array(
			'label' => "Madinah's Serenity",
			'url'   => qinwan_page_url( 'madinah' ),
		),
		'qinwan'    => array(
			'label' => 'The World of Qinwan',
			'url'   => qinwan_page_url( 'qinwan' ),
		),
		'ownership' => array(
			'label' => 'The Value of Ownership',
			'url'   => qinwan_page_url( 'ownership' ),
		),
	);

	ob_start();
	?>
	<nav class="qw-pillar-bar" aria-label="<?php esc_attr_e( 'Brochure Pillars', 'qinwan' ); ?>">
		<div class="qw-container qw-pillar-grid">
			<?php foreach ( $pillars as $key => $pillar ) : ?>
				<a href="<?php echo esc_url( $pillar['url'] ); ?>"
				   class="qw-pillar-item <?php echo $key === $active ? 'is-active' : ''; ?>"
				   <?php echo $key === $active ? 'aria-current="true"' : ''; ?>>
					<span><?php echo esc_html( $pillar['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render the shared geometric arch + date-leaf SVG emblem (inline decorative mark).
 */
function qinwan_arch_mark_svg( string $class = 'qw-arch-emblem' ): string {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 64 80" width="32" height="40" fill="none" aria-hidden="true">
		<path d="M8 78V32C8 17.64 19.64 6 32 6C44.36 6 56 17.64 56 32V78" stroke="currentColor" stroke-width="1.5"/>
		<path d="M16 78V33C16 23.06 23.16 15 32 15C40.84 15 48 23.06 48 33V78" stroke="currentColor" stroke-width="1" opacity="0.65"/>
		<path d="M22 46L42 26M22 60L42 40M22 32L35 19M29 67L42 54M22 39L32 49M32 25L42 35M22 53L36 67" stroke="currentColor" stroke-width="1.25" opacity="0.8"/>
	</svg>';
}

/**
 * Render the bottom architectural CTA band before the footer (Brochure Slide 44 photograph).
 */
function qinwan_cta_band( string $eyebrow = 'Your Place in Madinah', string $heading = 'Is Closer Than You Think.', string $copy = 'Choose the residence that speaks to you, explore our milestone payment plan, and schedule a private presentation with our Madinah specialists.' ): string {
	$email = get_theme_mod( 'qinwan_email', 'sales@qinwan.sa' );
	ob_start();
	?>
	<section class="qw-cta-band" aria-labelledby="qw-cta-heading">
		<div class="qw-cta-bg" aria-hidden="true">
			<?php echo qinwan_img( 'contact-sunlit-wall.jpg', '', '', false, '100vw' ); ?>
		</div>
		<div class="qw-container qw-cta-inner">
			<div class="qw-cta-text" data-reveal>
				<p class="qw-eyebrow qw-eyebrow--light"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 id="qw-cta-heading" class="qw-display qw-display--light">
					<?php echo esc_html( $heading ); ?>
				</h2>
				<p class="qw-lead qw-lead--light"><?php echo esc_html( $copy ); ?></p>
				<div class="qw-btn-row">
					<button type="button" class="qw-btn qw-btn--gold" data-open-reserve>
						<?php esc_html_e( 'Reserve Now', 'qinwan' ); ?>
					</button>
					<a href="<?php echo esc_url( qinwan_brochure_url() ); ?>" class="qw-btn qw-btn--outline-light" download="Qinwan-Digital-Brochure.pdf">
						<?php esc_html_e( 'Download Brochure', 'qinwan' ); ?>
					</a>
				</div>
			</div>
			<div class="qw-meta-grid">
				<div>
					<span class="qw-meta-label"><?php esc_html_e( 'Website', 'qinwan' ); ?></span>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="qw-meta-val">qinwan.sa</a>
				</div>
				<div>
					<span class="qw-meta-label"><?php esc_html_e( 'Write', 'qinwan' ); ?></span>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" class="qw-meta-val"><?php echo esc_html( $email ); ?></a>
				</div>
				<div>
					<span class="qw-meta-label"><?php esc_html_e( 'Visit', 'qinwan' ); ?></span>
					<a href="<?php echo esc_url( qinwan_page_url( 'contact-us' ) ); ?>" class="qw-meta-val"><?php echo esc_html( get_theme_mod( 'qinwan_experience_center', 'Aqarmap Experience Center' ) ); ?></a>
				</div>
				<div>
					<span class="qw-meta-label"><?php esc_html_e( 'Delivery', 'qinwan' ); ?></span>
					<strong class="qw-meta-val"><?php echo esc_html( get_theme_mod( 'qinwan_delivery_year', '2030' ) ); ?></strong>
				</div>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Fallback primary navigation menu if WP Menu hasn't been customized yet.
 */
function qinwan_nav_items(): array {
	return array(
		array( 'slug' => '',           'label' => 'Home' ),
		array( 'slug' => 'madinah',    'label' => 'Madinah' ),
		array( 'slug' => 'qinwan',     'label' => 'Qinwan' ),
		array( 'slug' => 'serenity',   'label' => 'Serenity' ),
		array( 'slug' => 'units',      'label' => 'Units' ),
		array( 'slug' => 'location',   'label' => 'Location' ),
		array( 'slug' => 'ownership',  'label' => 'Ownership' ),
		array( 'slug' => 'contact-us', 'label' => 'Contact Us' ),
	);
}
