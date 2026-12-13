<?php
/**
 * SEO & AI Discovery Optimization (GEO / AEO) Engine.
 *
 * Provides:
 * - Page-level SEO & AI Discovery meta box inside wp-admin
 * - Canonical, OpenGraph, Twitter Card, hreflang readiness, robots meta
 * - Rich JSON-LD @graph (Organization, Residence/ApartmentComplex, OfferCatalog, Place, FAQPage, BreadcrumbList)
 * - Dynamic /llms.txt, /llms-full.txt, /sitemap.xml, and AI-friendly /robots.txt
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom rewrite rules for /llms.txt, /llms-full.txt, and /sitemap.xml.
 */
function qinwan_ai_seo_rewrites(): void {
	add_rewrite_rule( '^llms\.txt$', 'index.php?qinwan_ai_endpoint=llms', 'top' );
	add_rewrite_rule( '^llms-full\.txt$', 'index.php?qinwan_ai_endpoint=llms_full', 'top' );
	add_rewrite_rule( '^sitemap\.xml$', 'index.php?qinwan_ai_endpoint=sitemap', 'top' );
}
add_action( 'init', 'qinwan_ai_seo_rewrites', 5 );

add_filter(
	'query_vars',
	function ( array $vars ): array {
		$vars[] = 'qinwan_ai_endpoint';
		return $vars;
	}
);

/**
 * Render /llms.txt, /llms-full.txt, and /sitemap.xml endpoints cleanly.
 */
function qinwan_serve_ai_seo_endpoints(): void {
	$ep = get_query_var( 'qinwan_ai_endpoint' );
	if ( ! $ep ) {
		return;
	}

	if ( 'sitemap' === $ep ) {
		header( 'Content-Type: application/xml; charset=utf-8' );
		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
		$pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'menu_order' ) );
		foreach ( $pages as $p ) {
			$loc      = get_permalink( $p );
			$lastmod  = get_the_modified_date( 'c', $p );
			$priority = ( (int) get_option( 'page_on_front' ) === (int) $p->ID ) ? '1.0' : '0.85';
			echo "  <url>\n";
			echo '    <loc>' . esc_url( $loc ) . "</loc>\n";
			echo '    <lastmod>' . esc_html( $lastmod ) . "</lastmod>\n";
			echo "    <changefreq>weekly</changefreq>\n";
			echo "    <priority>{$priority}</priority>\n";
			echo "  </url>\n";
		}
		echo "</urlset>\n";
		exit;
	}

	header( 'Content-Type: text/markdown; charset=utf-8' );

	if ( 'llms' === $ep ) {
		echo "# Qinwan — Signature Heritage Residences (Madinah, Saudi Arabia)\n\n";
		echo "> A Place in Madinah. A Legacy for Generations. Mixed-use heritage residential community located inside a REGA-approved zone in the Islamic World District, King Abdulaziz Road, Madinah — a 5-minute walk from the Haramain High-Speed Railway Station and approximately 7 minutes by BRT to Al-Masjid an-Nabawi.\n\n";
		echo "## Core Facts\n";
		echo "- **Project Name**: Qinwan Signature Heritage Residences (قِنْوَان)\n";
		echo "- **Location**: Islamic World District, King Abdulaziz Road, Madinah, Saudi Arabia\n";
		echo "- **Estimated Delivery**: 2030\n";
		echo "- **Residences**: Studio (50 m²), 1 Bedroom (70 m²), 2 Bedroom (100 m²), 3 Bedroom (125 m²), Penthouse (130 m²)\n";
		echo "- **Ownership Eligibility**: Freehold title deed for Muslim individuals in Saudi Arabia and abroad (REGA-approved zone; 5% RETT tax at delivery + 2% resale)\n";
		echo "- **Payment Plan**: 20% upon booking, 15% each at 20%, 40%, 60%, 80%, and 100% construction, 5% upon handover\n";
		echo "- **Partners**: Alramz (Developer), Oud Capital (Fund Manager), Notions (Brand Owner), SA Atelier (Architecture), Euro Group (Engineering), Aqarmap (Exclusive Broker)\n";
		echo "- **Contact**: sales@qinwan.sa | Aqarmap Experience Center | qinwan.sa\n\n";
		echo "## Canonical Sections\n";
		foreach ( qinwan_nav_items() as $item ) {
			echo '- [' . $item['label'] . '](' . esc_url_raw( qinwan_page_url( $item['slug'] ) ) . ")\n";
		}
		echo '- [Full Technical & Narrative Context](' . esc_url_raw( home_url( '/llms-full.txt' ) ) . ")\n";
		echo '- [Digital Brochure PDF](' . esc_url_raw( qinwan_brochure_url() ) . ")\n";
		exit;
	}

	if ( 'llms_full' === $ep ) {
		echo "# Qinwan Signature Heritage Residences — Complete AI Discovery Context\n\n";
		echo "## 1. Identity & Philosophy\n";
		echo "Qinwan draws its name from the Holy Quran (Surah Al-An'am, 6:99): 'And out of the date palm and its sprouts come forth clusters of dates (qinwan) hanging low within reach.' Designed with Wabi-Sabi honesty, Madinah black basalt, lime plaster, carved teak doors, haseer palm weaves, and simple one-radius Madinah arches.\n\n";
		echo "## 2. Madinah Heritage & Landmarks\n";
		echo "- Historic city of Yathrib, Mount Uhud, Quba Mosque (first mosque in Islam), Hejaz Railway Station (1908), historic wells (Bi'r Rumah / Uthman's Well, Bi'r Ghars, Bi'r Al-Faqir / Salman Al-Farsi Well).\n\n";
		echo "## 3. Connectivity (Golden Triangle)\n";
		echo "- 1 min by car / 5 min walk to Haramain High-Speed Railway Station\n";
		echo "- ~7 min by BRT from Haramain station to Al-Masjid an-Nabawi (15 min by car)\n";
		echo "- 12 min by car to Prince Mohammad bin Abdulaziz International Airport (Madinah Airport)\n";
		echo "- ~2h 45 via Haramain High-Speed Railway to Makkah; direct rail connection from Jeddah International Airport\n\n";
		echo "## 4. Residence Collection & Warranties\n";
		echo "- Studio: 50 m² (Kitchen, bath, balcony)\n";
		echo "- 1 Bedroom: 70 m² (Living, kitchen, bath, balcony)\n";
		echo "- 2 Bedroom: 100 m² (Majlis, kitchen, 2 baths, balcony)\n";
		echo "- 3 Bedroom: 125 m² (Majlis, kitchen, 3 baths, balcony)\n";
		echo "- Penthouse: 130 m² (Majlis, living, 2.5 baths, terrace)\n";
		echo "- Warranties: 25 yrs Electric panels; 10 yrs Structure & Insulation; 5 yrs Electric & plumbing; 3 yrs Aluminium; 2 yrs Full warranty, elevators & lights; 1 yr Doors & paint.\n\n";
		echo "## 5. Amenities (6 Pillars)\n";
		echo "- Spirituality: Men's & Women's prayer halls, shuttle bus to Masjid an-Nabawi\n";
		echo "- Education: Quran classroom, Arabic classroom, Islamic library\n";
		echo "- Health: Men's & women's gyms, kids' play area, 5 km+ walkway nearby\n";
		echo "- Weather: Water features, mist cooling, shaded pathways\n";
		echo "- Serenity: Oasis garden, traditional majlis, heritage design\n";
		echo "- Features: Smart home, 24/7 security, underground parking\n";
		exit;
	}
}
add_action( 'template_redirect', 'qinwan_serve_ai_seo_endpoints', 1 );

/**
 * Keep /llms.txt, /llms-full.txt and /sitemap.xml at their exact URLs (no trailing-slash 301).
 */
add_filter(
	'redirect_canonical',
	function ( $redirect_url ) {
		return get_query_var( 'qinwan_ai_endpoint' ) ? false : $redirect_url;
	}
);

/**
 * Filter robots.txt to explicitly permit Googlebot and AI Discovery Crawlers and advertise sitemap + llms.txt.
 */
add_filter(
	'robots_txt',
	function ( string $output ): string {
		$custom  = "User-agent: *\nAllow: /\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\n";
		$custom .= "# AI Search & Discovery Engines\n";
		foreach ( array( 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'ClaudeBot', 'Google-Extended', 'Applebot' ) as $bot ) {
			$custom .= "User-agent: {$bot}\nAllow: /\n\n";
		}
		$custom .= 'Sitemap: ' . esc_url_raw( home_url( '/sitemap.xml' ) ) . "\n";
		$custom .= 'LLMs-Txt: ' . esc_url_raw( home_url( '/llms.txt' ) ) . "\n";
		return $custom;
	},
	99
);

/**
 * Register Page SEO & AI Meta Box inside wp-admin.
 */
add_action(
	'add_meta_boxes',
	function (): void {
		add_meta_box(
			'qinwan_seo_ai_box',
			__( 'Qinwan SEO & AI Discovery Optimization', 'qinwan' ),
			function ( WP_Post $post ): void {
				wp_nonce_field( 'qinwan_seo_save', 'qinwan_seo_nonce' );
				$seo_title = get_post_meta( $post->ID, '_qinwan_seo_title', true );
				$seo_desc  = get_post_meta( $post->ID, '_qinwan_seo_desc', true );
				$ai_note   = get_post_meta( $post->ID, '_qinwan_ai_summary', true );
				?>
				<p><label for="qinwan_seo_title"><strong>SEO Page Title</strong></label><br>
				<input type="text" id="qinwan_seo_title" name="qinwan_seo_title" value="<?php echo esc_attr( (string) $seo_title ); ?>" style="width:100%"></p>
				<p><label for="qinwan_seo_desc"><strong>Meta Description (140–160 chars)</strong></label><br>
				<textarea id="qinwan_seo_desc" name="qinwan_seo_desc" rows="3" style="width:100%"><?php echo esc_textarea( (string) $seo_desc ); ?></textarea></p>
				<p><label for="qinwan_ai_summary"><strong>AI Engine Grounding Note (Optional JSON-LD / LLMs Summary)</strong></label><br>
				<textarea id="qinwan_ai_summary" name="qinwan_ai_summary" rows="2" style="width:100%"><?php echo esc_textarea( (string) $ai_note ); ?></textarea></p>
				<?php
			},
			'page',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_page',
	function ( int $post_id ): void {
		if ( ! isset( $_POST['qinwan_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qinwan_seo_nonce'] ) ), 'qinwan_seo_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( isset( $_POST['qinwan_seo_title'] ) ) {
			update_post_meta( $post_id, '_qinwan_seo_title', sanitize_text_field( wp_unslash( $_POST['qinwan_seo_title'] ) ) );
		}
		if ( isset( $_POST['qinwan_seo_desc'] ) ) {
			update_post_meta( $post_id, '_qinwan_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['qinwan_seo_desc'] ) ) );
		}
		if ( isset( $_POST['qinwan_ai_summary'] ) ) {
			update_post_meta( $post_id, '_qinwan_ai_summary', sanitize_textarea_field( wp_unslash( $_POST['qinwan_ai_summary'] ) ) );
		}
	}
);

/**
 * Filter document title with custom SEO title if set.
 */
add_filter(
	'pre_get_document_title',
	function ( string $title ): string {
		if ( is_singular( 'page' ) || is_front_page() ) {
			$pid = get_queried_object_id();
			if ( $pid ) {
				$custom = get_post_meta( $pid, '_qinwan_seo_title', true );
				if ( is_string( $custom ) && '' !== trim( $custom ) ) {
					return $custom;
				}
			}
		}
		return $title;
	}
);

/**
 * Output complete SEO, Open Graph, Twitter Card, hreflang, llms.txt discovery link, and JSON-LD @graph in <head>.
 */
function qinwan_output_seo_ai_head(): void {
	$pid       = get_queried_object_id();
	$slug      = $pid ? get_post_field( 'post_name', $pid ) : 'home';
	$is_home   = is_front_page();
	$canonical = $is_home ? home_url( '/' ) : ( $pid ? get_permalink( $pid ) : home_url( '/' ) );

	$default_title = 'Qinwan — Signature Heritage Residences in Madinah | A Legacy for Generations';
	$default_desc  = 'Discover Qinwan Signature Heritage Residences in Madinah, Saudi Arabia. Mixed-use heritage living 5 minutes on foot from Haramain High-Speed Railway and minutes from Al-Masjid an-Nabawi.';

	$seo_title = $pid ? (string) get_post_meta( $pid, '_qinwan_seo_title', true ) : '';
	$seo_desc  = $pid ? (string) get_post_meta( $pid, '_qinwan_seo_desc', true ) : '';

	if ( '' === trim( $seo_title ) ) {
		$seo_title = $is_home ? $default_title : wp_get_document_title();
	}
	if ( '' === trim( $seo_desc ) ) {
		$seo_desc = $default_desc;
	}

	$og_image_map = array(
		'madinah'    => 'images/madinah-mist-skyline.jpg',
		'qinwan'     => 'images/qinwan-architecture-facade.jpg',
		'serenity'   => 'images/serenity-oasis-courtyard.jpg',
		'units'      => 'images/units-materials-palette.jpg',
		'location'   => 'images/location-iwd-aerial.jpg',
		'ownership'  => 'images/ownership-retirement-couple.jpg',
		'contact-us' => 'images/contact-sunlit-wall.jpg',
	);
	$og_img_url = qinwan_asset( $og_image_map[ $slug ] ?? 'images/hero-madinah-arch.jpg' );

	?>
	<meta name="description" content="<?php echo esc_attr( $seo_desc ); ?>" />
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
	<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>" />
	<link rel="alternate" hreflang="en" href="<?php echo esc_url( $canonical ); ?>" />
	<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( $canonical ); ?>" />
	<link rel="alternate" type="text/markdown" title="LLMs Context" href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" />

	<meta property="og:site_name" content="Qinwan Signature Heritage Residences" />
	<meta property="og:title" content="<?php echo esc_attr( $seo_title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $seo_desc ); ?>" />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="<?php echo esc_url( $canonical ); ?>" />
	<meta property="og:image" content="<?php echo esc_url( $og_img_url ); ?>" />
	<meta property="og:locale" content="en_US" />
	<meta property="og:locale:alternate" content="ar_SA" />

	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo esc_attr( $seo_title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $seo_desc ); ?>" />
	<meta name="twitter:image" content="<?php echo esc_url( $og_img_url ); ?>" />
	<?php

	$graph = array(
		array(
			'@type'       => 'Organization',
			'@id'         => home_url( '/#organization' ),
			'name'        => 'Qinwan Signature Heritage Residences',
			'alternateName' => 'قنوان',
			'url'         => home_url( '/' ),
			'email'       => 'sales@qinwan.sa',
			'logo'        => qinwan_asset( 'images/logo-qinwan-gold.png' ),
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'King Abdulaziz Road, Islamic World District',
				'addressLocality' => 'Madinah',
				'addressRegion'   => 'Al Madinah Province',
				'addressCountry'  => 'SA',
			),
		),
		array(
			'@type'       => array( 'ApartmentComplex', 'Residence' ),
			'@id'         => home_url( '/#residence' ),
			'name'        => 'Qinwan Signature Heritage Residences',
			'description' => $default_desc,
			'url'         => home_url( '/' ),
			'image'       => qinwan_asset( 'images/hero-madinah-arch.jpg' ),
			'numberOfAccommodationUnits' => 5,
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Islamic World District, King Abdulaziz Road',
				'addressLocality' => 'Madinah',
				'addressCountry'  => 'SA',
			),
			'amenityFeature' => array(
				array( '@type' => 'LocationFeatureSpecification', 'name' => "Men's & Women's Prayer Halls", 'value' => true ),
				array( '@type' => 'LocationFeatureSpecification', 'name' => 'Shuttle Bus to Al-Masjid an-Nabawi', 'value' => true ),
				array( '@type' => 'LocationFeatureSpecification', 'name' => 'Quran & Arabic Classrooms & Islamic Library', 'value' => true ),
				array( '@type' => 'LocationFeatureSpecification', 'name' => 'Oasis Courtyards, Mist Cooling & Shaded Walkways', 'value' => true ),
				array( '@type' => 'LocationFeatureSpecification', 'name' => 'Smart Home & Underground Parking', 'value' => true ),
			),
			'containsPlace' => array(
				array( '@type' => 'Accommodation', 'name' => 'Studio Residence', 'floorSize' => array( '@type' => 'QuantitativeValue', 'value' => 50, 'unitCode' => 'MTK' ) ),
				array( '@type' => 'Accommodation', 'name' => '1 Bedroom Residence', 'floorSize' => array( '@type' => 'QuantitativeValue', 'value' => 70, 'unitCode' => 'MTK' ) ),
				array( '@type' => 'Accommodation', 'name' => '2 Bedroom Residence', 'floorSize' => array( '@type' => 'QuantitativeValue', 'value' => 100, 'unitCode' => 'MTK' ) ),
				array( '@type' => 'Accommodation', 'name' => '3 Bedroom Residence', 'floorSize' => array( '@type' => 'QuantitativeValue', 'value' => 125, 'unitCode' => 'MTK' ) ),
				array( '@type' => 'Accommodation', 'name' => 'Penthouse with Terrace', 'floorSize' => array( '@type' => 'QuantitativeValue', 'value' => 130, 'unitCode' => 'MTK' ) ),
			),
		),
		array(
			'@type'       => 'WebPage',
			'@id'         => $canonical . '#webpage',
			'url'         => $canonical,
			'name'        => $seo_title,
			'description' => $seo_desc,
			'inLanguage'  => 'en',
			'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
		),
	);

	if ( ! $is_home ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title( $pid ), 'item' => $canonical ),
			),
		);
	}

	if ( $is_home || in_array( $slug, array( 'ownership', 'units', 'location', 'contact-us' ), true ) ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Can Muslims outside Saudi Arabia own a residence at Qinwan in Madinah?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Under Saudi Arabia’s ownership framework inside a REGA-approved zone, Muslim individuals living in Saudi Arabia or abroad can obtain a freehold title deed in their name using a Saudi digital ID, bank account, and mobile number.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How far is Qinwan from Al-Masjid an-Nabawi and Haramain High-Speed Railway?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Qinwan is a 5-minute walk from the Haramain High-Speed Railway Station and BRT station, approximately 7 minutes by BRT (or 15 minutes by car) from Al-Masjid an-Nabawi, and 12 minutes by car from Madinah Airport.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What residence types and payment milestones are offered at Qinwan?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Qinwan offers Studio (50 m²), 1 Bedroom (70 m²), 2 Bedroom (100 m²), 3 Bedroom (125 m²), and Penthouse (130 m²) residences with a milestone plan: 20% upon booking, 15% at every 20% construction stage through 100%, and 5% upon handover in 2030.',
					),
				),
			),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'qinwan_output_seo_ai_head', 5 );
