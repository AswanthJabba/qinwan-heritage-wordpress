<?php
/**
 * Template Name: Location & Transit
 * Covers Brochure Pages: 13, 14, 15, 16, 17, 38.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();

$landmarks = array(
	array( 'cat' => 'shopping', 'n' => '01', 'name' => 'Madinah Gate Mall', 'time' => '6 min walk' ),
	array( 'cat' => 'shopping', 'n' => '02', 'name' => 'Madinah Walk', 'time' => '4 min walk' ),
	array( 'cat' => 'shopping', 'n' => '03', 'name' => 'Multaqa Al Madinah Mall', 'time' => '7 min by car' ),
	array( 'cat' => 'shopping', 'n' => '04', 'name' => 'Al Rashid Mega Mall', 'time' => '14 min by car' ),
	array( 'cat' => 'edu',      'n' => '05', 'name' => 'Mouwasat Hospital', 'time' => '8 min by car' ),
	array( 'cat' => 'edu',      'n' => '06', 'name' => 'Misk Schools', 'time' => '7 min by car' ),
	array( 'cat' => 'edu',      'n' => '07', 'name' => 'Madinah College of Technology', 'time' => '8 min by car' ),
	array( 'cat' => 'edu',      'n' => '08', 'name' => 'Taibah University College', 'time' => '10 min by car' ),
	array( 'cat' => 'parks',    'n' => '09', 'name' => 'Haramain Walking Promenade', 'time' => '2 min walk' ),
	array( 'cat' => 'parks',    'n' => '10', 'name' => 'Madinah Gardens', 'time' => '5 min by car' ),
	array( 'cat' => 'parks',    'n' => '11', 'name' => 'Muntazah Garden', 'time' => '6 min by car' ),
	array( 'cat' => 'mosques',  'n' => '12', 'name' => 'Haramain Station', 'time' => '5 min walk' ),
	array( 'cat' => 'mosques',  'n' => '13', 'name' => 'IWD Mosque', 'time' => '6 min walk' ),
	array( 'cat' => 'mosques',  'n' => '14', 'name' => 'IWD Museum', 'time' => '7 min walk' ),
	array( 'cat' => 'mosques',  'n' => '15', 'name' => 'Dar Al Madinah Museum', 'time' => '5 min by car' ),
	array( 'cat' => 'mosques',  'n' => '16', 'name' => 'BRT buses to Al-Masjid an-Nabawi', 'time' => '5 min walk' ),
);
?>

<?php echo qinwan_pillar_bar( 'ownership' ); ?>

<!-- SLIDE 13: THE GOLDEN TRIANGLE -->
<section class="qw-section qw-surface-ivory" style="padding-top: calc(var(--qw-header-h) + 3rem);" aria-labelledby="loc-h1">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">The Golden Triangle</p>
				<h1 id="loc-h1" class="qw-display">
					At the Heart<br />
					<em>of What Matters.</em>
				</h1>
			</div>
			<p class="qw-lead">Three gateways. One exceptional address along King Abdulaziz Road inside the Islamic World District.</p>
		</div>

		<div class="qw-photo-frame" style="margin-bottom: 2.5rem;" data-reveal>
			<?php echo qinwan_img( 'location-golden-triangle-map.jpg', 'Map of Madinah showing Qinwan in the Islamic World District connected to Al-Masjid an-Nabawi, Madinah Airport, and Haramain Station', '', true, '100vw' ); ?>
		</div>

		<div class="qw-list-grid-3" data-reveal>
			<div class="qw-numbered-item">
				<span class="qw-eyebrow">15 Min by Car</span>
				<h2 class="qw-h3">Al-Masjid an-Nabawi</h2>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 9; margin-top: 0.75rem;">
					<?php echo qinwan_img( 'loc-nabawi.jpg', 'Al-Masjid an-Nabawi in Madinah', '', false, '30vw' ); ?>
				</div>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-eyebrow">12 Min by Car</span>
				<h2 class="qw-h3">Madinah Airport</h2>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 9; margin-top: 0.75rem;">
					<?php echo qinwan_img( 'loc-airport.jpg', 'Aerial approach over Madinah Airport', '', false, '30vw' ); ?>
				</div>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-eyebrow">1 Min by Car &middot; 5 Min Walk</span>
				<h2 class="qw-h3">Haramain Station</h2>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 9; margin-top: 0.75rem;">
					<?php echo qinwan_img( 'loc-haramain-couple.jpg', 'Couple arriving inside the arched Haramain High-Speed Railway Station', '', false, '30vw' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 14: LAND · BOARD · ARRIVE · BELONG -->
<section class="qw-section qw-surface-linen" aria-labelledby="loc-belong-h">
	<div class="qw-container">
		<div class="qw-list-grid-3" style="margin-bottom: 3rem;">
			<div data-reveal>
				<span class="qw-num">01</span>
				<div class="qw-photo-frame" style="aspect-ratio: 9 / 14; margin-bottom: 1rem;">
					<?php echo qinwan_img( 'loc-jeddah-airport.jpg', 'King Abdulaziz International Airport Jeddah terminal', '', false, '30vw' ); ?>
				</div>
				<h3 class="qw-h3">Land</h3>
				<p class="qw-small">Jeddah International Airport</p>
			</div>
			<div data-reveal>
				<span class="qw-num">02</span>
				<div class="qw-photo-frame" style="aspect-ratio: 9 / 14; margin-bottom: 1rem;">
					<?php echo qinwan_img( 'loc-haramain-family.jpg', 'Family boarding the Haramain High-Speed Railway directly toward Madinah', '', false, '30vw' ); ?>
				</div>
				<h3 class="qw-h3">Board</h3>
				<p class="qw-small">Haramain High-Speed Railway</p>
			</div>
			<div data-reveal>
				<span class="qw-num">03</span>
				<div class="qw-photo-frame" style="aspect-ratio: 9 / 14; margin-bottom: 1rem;">
					<?php echo qinwan_img( 'loc-qinwan-arrival.jpg', 'Arched entrance courtyard welcoming residents home at Qinwan Madinah', '', false, '30vw' ); ?>
				</div>
				<h3 class="qw-h3">Arrive</h3>
				<p class="qw-small">Qinwan, Madinah</p>
			</div>
		</div>

		<div style="border-top: 1px solid var(--qw-border-soft); padding-top: 2rem;" data-reveal>
			<h2 id="loc-belong-h" class="qw-display" style="margin-bottom: 0.75rem;">Belong.</h2>
			<p class="qw-lead">From Jeddah International Airport, board the Haramain High-Speed Railway directly to Madinah. A journey connecting the world to your doorstep. No long intercity drive—just the anticipation of coming home.</p>
		</div>
	</div>
</section>

<!-- SLIDE 15, 16, 17: 5 MIN WALK, MAKKAH 2H45, 7 MIN BRT -->
<section class="qw-section qw-surface-white" aria-labelledby="loc-transit-h">
	<div class="qw-container">
		<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 3rem;" data-reveal>
			<?php echo qinwan_img( 'location-iwd-aerial.jpg', 'Aerial view showing Qinwan 5 minutes walk across the Islamic World District from Haramain Train and BRT Stations', '', false, '100vw' ); ?>
		</div>

		<div class="qw-split" style="margin-bottom: 4rem;">
			<div data-reveal>
				<p class="qw-eyebrow">A World Connected to Your Doorstep</p>
				<h2 id="loc-transit-h" class="qw-display">A World Away.<br /><em>Just Steps Away.</em></h2>
				<p class="qw-lead">Step off the Haramain High-Speed Railway and walk home in five minutes, past the Islamic World District’s arrival plaza and old souq street.</p>
			</div>
			<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; border-top: 1px solid var(--qw-gold); padding-top: 1.5rem;" data-reveal>
				<div><strong class="qw-display" style="color:var(--qw-gold); margin:0;">5 min</strong><span class="qw-small">Walk to Haramain Railway</span></div>
				<div><strong class="qw-display" style="color:var(--qw-gold); margin:0;">~7 min</strong><span class="qw-small">BRT ride to Masjid an-Nabawi</span></div>
				<div><strong class="qw-display" style="color:var(--qw-gold); margin:0;">2h 45</strong><span class="qw-small">High-speed link to Makkah</span></div>
			</div>
		</div>

		<div class="qw-split qw-split--equal" data-reveal>
			<div>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 1rem;">
					<?php echo qinwan_img( 'location-makkah-madinah.jpg', 'Two Holy Cities connected by the Haramain High-Speed Railway', '', false, '48vw' ); ?>
				</div>
				<h3 class="qw-h2">Two Holy Cities. <em>One Extraordinary Journey.</em></h3>
				<p class="qw-small">Pray in Madinah. Travel to Makkah. Return to the comfort of your own home in about 2 h 45.</p>
			</div>
			<div>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 1rem;">
					<?php echo qinwan_img( 'location-brt-route.jpg', 'BRT express link from Haramain Station to Al-Masjid an-Nabawi', '', false, '48vw' ); ?>
				</div>
				<h3 class="qw-h2">Al-Masjid Al-Nabawi, <em>Just Minutes Away.</em></h3>
				<p class="qw-small">Walk 5 minutes to the BRT station beside Haramain Railway, then continue approximately 7 minutes straight to the Prophet’s Mosque.</p>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 38: NEIGHBORHOOD 16 LANDMARKS -->
<section class="qw-section qw-surface-linen" aria-labelledby="loc-advantage-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">The Location Advantage</p>
				<h2 id="loc-advantage-h" class="qw-display">Close to What Matters.<br /><em>Connected to Everywhere.</em></h2>
			</div>
			<p class="qw-lead">Everything a family needs, close to home: shops, schools and healthcare, gardens, mosques, and museums.</p>
		</div>

		<div class="qw-photo-frame" style="margin-bottom: 2.5rem;" data-reveal>
			<?php echo qinwan_img( 'location-neighborhood-map.jpg', 'Annotated map of 16 malls, schools, parks, mosques, and transit stations around Qinwan Madinah', '', false, '100vw' ); ?>
		</div>

		<div class="qw-units-tabs" data-filter-group=".qw-landmark-card" role="tablist" aria-label="Filter Nearby Landmarks">
			<button type="button" class="qw-tab-btn is-active" data-filter-val="all">All 16 Places</button>
			<button type="button" class="qw-tab-btn" data-filter-val="shopping">Shopping &amp; Retail</button>
			<button type="button" class="qw-tab-btn" data-filter-val="edu">Education &amp; Health</button>
			<button type="button" class="qw-tab-btn" data-filter-val="parks">Parks &amp; Gardens</button>
			<button type="button" class="qw-tab-btn" data-filter-val="mosques">Mosques &amp; Services</button>
		</div>

		<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem;">
			<?php foreach ( $landmarks as $lm ) : ?>
				<div class="qw-landmark-card" data-filter-cat="<?php echo esc_attr( $lm['cat'] ); ?>" style="background: var(--qw-white); padding: 1.1rem 1.25rem; border: 1px solid var(--qw-border-soft); display: flex; justify-content: space-between; align-items: baseline; gap: 0.75rem;">
					<div>
						<span class="qw-eyebrow" style="margin-bottom: 0.15rem;"><?php echo esc_html( $lm['n'] ); ?></span>
						<strong style="display: block; font-weight: 500; font-size: 0.92rem;"><?php echo esc_html( $lm['name'] ); ?></strong>
					</div>
					<span class="qw-small" style="white-space: nowrap; color: var(--qw-gold);"><?php echo esc_html( $lm['time'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>
<?php get_footer(); ?>
