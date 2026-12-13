<?php
/**
 * WordPress theme setup, automatic page/menu provisioning, custom post type for inquiries,
 * and reservation AJAX/REST submission endpoints.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Core theme support and navigation menus.
 */
function qinwan_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'custom-logo', array( 'height' => 90, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'qinwan' ),
			'footer'  => __( 'Footer Navigation', 'qinwan' ),
		)
	);
}
add_action( 'after_setup_theme', 'qinwan_theme_setup' );

/**
 * Enqueue self-hosted brand fonts (Cormorant Garamond, Jost, Amiri) and theme CSS/JS.
 * Fonts ship inside the theme: no third-party requests, faster first paint, GDPR-friendly.
 */
function qinwan_enqueue_assets(): void {

	wp_enqueue_style(
		'qinwan-fonts',
		qinwan_asset( 'css/fonts.css' ),
		array(),
		null
	);

	wp_enqueue_style(
		'qinwan-style',
		qinwan_asset( 'css/qinwan.css' ),
		array( 'qinwan-fonts' ),
		null
	);

	$js_file = get_template_directory() . '/assets/js/qinwan.js';
	wp_enqueue_script(
		'qinwan-script',
		qinwan_asset( 'js/qinwan.js' ),
		array(),
		file_exists( $js_file ) ? (string) filemtime( $js_file ) : '1.0.0',
		true
	);

	wp_localize_script(
		'qinwan-script',
		'qinwanConfig',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'qinwan_inquiry_nonce' ),
			'brochureUrl'  => qinwan_brochure_url(),
			'contactUrl'   => qinwan_page_url( 'contact-us' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'qinwan_enqueue_assets' );

/**
 * Preload the two above-the-fold font files so headings render without a swap flash.
 */
function qinwan_preload_fonts(): void {
	$fonts = array( 'cormorant-garamond-latin-300-normal.woff2', 'jost-latin-300-normal.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin />' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'qinwan_preload_fonts', 1 );

/**
 * Drop WordPress block-library CSS and emoji scripts: the theme does not use them (speed).
 */
function qinwan_trim_core_assets(): void {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'qinwan_trim_core_assets', 100 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Register Reservation & Consultation Inquiries custom post type for wp-admin visibility.
 */
function qinwan_register_cpts(): void {
	register_post_type(
		'qinwan_inquiry',
		array(
			'labels'       => array(
				'name'               => __( 'Reservations & Inquiries', 'qinwan' ),
				'singular_name'      => __( 'Inquiry', 'qinwan' ),
				'menu_name'          => __( 'Qinwan Inquiries', 'qinwan' ),
				'all_items'          => __( 'All Inquiries', 'qinwan' ),
				'view_item'          => __( 'View Inquiry', 'qinwan' ),
				'search_items'       => __( 'Search Inquiries', 'qinwan' ),
				'not_found'          => __( 'No inquiries received yet.', 'qinwan' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-building',
			'supports'     => array( 'title', 'editor', 'custom-fields' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'qinwan_register_cpts' );

/**
 * Add custom columns to Qinwan Inquiries admin list.
 */
add_filter(
	'manage_qinwan_inquiry_posts_columns',
	function ( array $cols ): array {
		return array(
			'cb'          => $cols['cb'],
			'title'       => __( 'Client / Reference', 'qinwan' ),
			'qw_email'    => __( 'Email', 'qinwan' ),
			'qw_phone'    => __( 'Phone / WhatsApp', 'qinwan' ),
			'qw_unit'     => __( 'Unit Interest', 'qinwan' ),
			'qw_purpose'  => __( 'Purpose', 'qinwan' ),
			'date'        => $cols['date'],
		);
	}
);

add_action(
	'manage_qinwan_inquiry_posts_custom_column',
	function ( string $col, int $post_id ): void {
		$map = array(
			'qw_email'   => '_qw_email',
			'qw_phone'   => '_qw_phone',
			'qw_unit'    => '_qw_unit',
			'qw_purpose' => '_qw_purpose',
		);
		if ( isset( $map[ $col ] ) ) {
			echo esc_html( (string) get_post_meta( $post_id, $map[ $col ], true ) );
		}
	},
	10,
	2
);

/**
 * Handle Reservation / Contact Us AJAX submission and persist to WordPress DB.
 */
function qinwan_handle_inquiry_submission(): void {
	if ( ! check_ajax_referer( 'qinwan_inquiry_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Security verification failed. Please reload and try again.' ), 403 );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$unit    = sanitize_text_field( wp_unslash( $_POST['unit_type'] ?? 'General Consultation' ) );
	$purpose = sanitize_text_field( wp_unslash( $_POST['purpose'] ?? 'Personal / Family Residence' ) );
	$country = sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) );
	$notes   = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$source  = sanitize_text_field( wp_unslash( $_POST['source'] ?? 'Website Form' ) );

	if ( '' === $name || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter your full name and a valid email address.' ), 400 );
	}

	$ref_code = 'QWN-' . strtoupper( substr( md5( $email . microtime( true ) ), 0, 6 ) );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'qinwan_inquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s (%s)', $name, $ref_code ),
			'post_content' => $notes ?: sprintf( 'Inquiry submitted via %s for %s.', $source, $unit ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => 'Could not save your request. Please write to sales@qinwan.sa.' ), 500 );
	}

	update_post_meta( $post_id, '_qw_ref', $ref_code );
	update_post_meta( $post_id, '_qw_email', $email );
	update_post_meta( $post_id, '_qw_phone', $phone );
	update_post_meta( $post_id, '_qw_unit', $unit );
	update_post_meta( $post_id, '_qw_purpose', $purpose );
	update_post_meta( $post_id, '_qw_country', $country );
	update_post_meta( $post_id, '_qw_source', $source );

	// Send email notification when mail transport is configured (non-fatal locally).
	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[Qinwan] New %s Inquiry (%s) — %s', $unit, $ref_code, $name );
	$body    = "Reference: $ref_code\nName: $name\nEmail: $email\nPhone: $phone\nCountry: $country\nUnit: $unit\nPurpose: $purpose\nNotes:\n$notes\n";
	@wp_mail( $to, $subject, $body );

	wp_send_json_success(
		array(
			'reference' => $ref_code,
			'message'   => sprintf(
				'Thank you, %s. Your consultation request (%s) has been registered with the Qinwan Advisory Team in Madinah. Our specialists will reach out shortly.',
				$name,
				$ref_code
			),
		)
	);
}
add_action( 'wp_ajax_qinwan_submit_inquiry', 'qinwan_handle_inquiry_submission' );
add_action( 'wp_ajax_nopriv_qinwan_submit_inquiry', 'qinwan_handle_inquiry_submission' );

/**
 * Provision all Qinwan pages, static front page, primary menu, and SEO defaults automatically.
 */
function qinwan_provision_site_content( bool $force = false ): void {
	if ( ! $force && get_option( 'qinwan_provisioned_v1' ) ) {
		return;
	}

	// Ensure basic site metadata matches brand.
	update_option( 'blogname', 'Qinwan — Signature Heritage Residences' );
	update_option( 'blogdescription', 'A Place in Madinah. A Legacy for Generations.' );

	$pages_spec = array(
		'home'       => array(
			'title'    => 'Home',
			'template' => '',
			'seo_title'=> 'Qinwan — Signature Heritage Residences in Madinah | A Legacy for Generations',
			'seo_desc' => 'Discover Qinwan Signature Heritage Residences in Madinah, Saudi Arabia. A 5-minute walk from Haramain High-Speed Railway and minutes from Al-Masjid an-Nabawi. Freehold residences from 50 m² to 130 m², delivery 2030.',
			'content'  => 'A Place in Madinah. A Legacy for Generations. Qinwan is a mixed-use heritage residential community in the Islamic World District, Madinah.',
		),
		'madinah'    => array(
			'title'    => 'Madinah',
			'template' => 'page-madinah.php',
			'seo_title'=> 'Madinah — History, Serenity, Heritage & Landmarks | Qinwan Residences',
			'seo_desc' => 'Explore the soul of Madinah al-Munawwarah: its Prophetic blessings, volcanic black basalt stones, ancient Yathrib oasis, historic wells, Mount Uhud, Quba Mosque, and welcoming hospitality.',
			'content'  => 'There are places you visit. And places your soul longs for. Madinah is no ordinary city.',
		),
		'qinwan'     => array(
			'title'    => 'Qinwan',
			'template' => 'page-qinwan.php',
			'seo_title'=> 'The World of Qinwan — Architecture, Craftsmanship & Masterplan | Madinah',
			'seo_desc' => 'Explore the masterplan, Wabi-Sabi design philosophy, Madinah arches, carved wooden doors, haseer palm weaves, Arabic calligraphy, and 6 pillars of amenities at Qinwan.',
			'content'  => 'Named after clusters of dates in the Holy Quran (6:99), Qinwan reimagines Madinah heritage architecture for modern living.',
		),
		'serenity'   => array(
			'title'    => 'Serenity',
			'template' => 'page-serenity.php',
			'seo_title'=> 'Serenity — Oasis Gardens, Passive Cooling & Warm Residences | Qinwan Madinah',
			'seo_desc' => 'Experience tranquil living at Qinwan: palm-shaded pathways, water rills, mist cooling, smart-home comfort, and warm family interiors designed for Madinah.',
			'content'  => 'Leave the world outside. Find yourself within. A quieter rhythm of soft light, palms, and flowing water.',
		),
		'units'      => array(
			'title'    => 'Units',
			'template' => 'page-units.php',
			'seo_title'=> 'The Residence Collection — Studio to 130 m² Penthouse | Qinwan Madinah',
			'seo_desc' => 'Explore Qinwan residences in Madinah: Studio (50 m²), 1 Bedroom (70 m²), 2 Bedroom (100 m²), 3 Bedroom (125 m²), and Penthouse (130 m²). Technical specs, warranties up to 25 years, and development partners.',
			'content'  => 'Five thoughtfully proportioned homes, from a 50 m² Studio to a 130 m² Penthouse with private terrace.',
		),
		'location'   => array(
			'title'    => 'Location',
			'template' => 'page-location.php',
			'seo_title'=> 'Location & Connectivity — Islamic World District & Haramain Station | Qinwan',
			'seo_desc' => 'Located in Madinah’s Golden Triangle beside King Abdulaziz Road: 5-minute walk to Haramain High-Speed Railway, ~7 minutes by BRT to Al-Masjid an-Nabawi, 12 minutes to Madinah Airport.',
			'content'  => 'At the heart of what matters: connected to Makkah in 2h 45, Jeddah Airport, and Al-Masjid an-Nabawi.',
		),
		'ownership'  => array(
			'title'    => 'Ownership',
			'template' => 'page-ownership.php',
			'seo_title'=> 'Freehold Ownership & Milestone Payment Plan in Madinah | Qinwan',
			'seo_desc' => 'A new era of freehold ownership in Madinah for Muslims worldwide inside a REGA-approved zone. Step-by-step path, digital Saudi ID, 5% RETT, and milestone payment plan from 20% booking.',
			'content'  => 'For generations, a dream. Today, a new possibility for Muslim families worldwide to hold freehold title in Madinah.',
		),
		'contact-us' => array(
			'title'    => 'Contact Us',
			'template' => 'page-contact.php',
			'seo_title'=> 'Contact & Reserve — Qinwan Signature Heritage Residences Madinah',
			'seo_desc' => 'Schedule a private consultation or reserve a residence at Qinwan Madinah. Visit the Aqarmap Experience Center or write to sales@qinwan.sa. Delivery 2030.',
			'content'  => 'Your Place in Madinah Is Closer Than You Think. Reach our advisory team at sales@qinwan.sa or visit Aqarmap Experience Center.',
		),
	);

	$created_ids = array();

	foreach ( $pages_spec as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$page_id = $existing->ID;
			wp_update_post(
				array(
					'ID'         => $page_id,
					'post_title' => $data['title'],
				)
			);
		} else {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
				)
			);
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$created_ids[ $slug ] = (int) $page_id;
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			} else {
				delete_post_meta( $page_id, '_wp_page_template' );
			}
			update_post_meta( $page_id, '_qinwan_seo_title', $data['seo_title'] );
			update_post_meta( $page_id, '_qinwan_seo_desc', $data['seo_desc'] );
		}
	}

	if ( ! empty( $created_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
	}

	// Build Primary Navigation Menu (matching Slide 3 navigation specification).
	$menu_name = 'Qinwan Primary Navigation';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu_obj->term_id;
		$items   = wp_get_nav_menu_items( $menu_id );
		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}
	}

	if ( $menu_id && ! is_wp_error( $menu_id ) ) {
		$order = 1;
		foreach ( array( 'home', 'madinah', 'qinwan', 'serenity', 'units', 'location', 'ownership' ) as $slug ) {
			if ( ! empty( $created_ids[ $slug ] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $pages_spec[ $slug ]['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $created_ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $order++,
					)
				);
			}
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => 'Download Brochure',
				'menu-item-url'      => qinwan_brochure_url(),
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-classes'  => 'qw-nav-brochure',
				'menu-item-position' => $order++,
			)
		);
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => 'Reserve Now',
				'menu-item-url'      => '#reserve-now',
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-classes'  => 'qw-nav-reserve',
				'menu-item-position' => $order++,
			)
		);
		if ( ! empty( $created_ids['contact-us'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => 'Contact Us',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $created_ids['contact-us'],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $order++,
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// Use clean URLs.
	global $wp_rewrite;
	if ( $wp_rewrite instanceof WP_Rewrite ) {
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
	}

	update_option( 'qinwan_provisioned_v1', 1 );
}
add_action( 'after_switch_theme', fn() => qinwan_provision_site_content( true ) );
add_action( 'init', fn() => qinwan_provision_site_content( false ), 20 );

/**
 * Customizer settings for Contact, Delivery & Phase 2 Bilingual readiness.
 */
function qinwan_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'qinwan_brand_settings',
		array(
			'title'    => __( 'Qinwan Brand & Contact', 'qinwan' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'qinwan_email'            => array( 'default' => 'sales@qinwan.sa', 'label' => 'Sales Email' ),
		'qinwan_website_display'  => array( 'default' => 'qinwan.sa', 'label' => 'Website Display Domain' ),
		'qinwan_experience_center'=> array( 'default' => 'Aqarmap Experience Center', 'label' => 'Visit Location' ),
		'qinwan_delivery_year'    => array( 'default' => '2030', 'label' => 'Target Delivery Year' ),
	);

	foreach ( $settings as $id => $meta ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $meta['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $meta['label'],
				'section' => 'qinwan_brand_settings',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'qinwan_customize_register' );
