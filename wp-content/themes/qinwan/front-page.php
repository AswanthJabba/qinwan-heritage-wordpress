<?php
/**
 * Homepage Template (Phase 1 Core: Slides 1 & 43 + Gateways to All Sections).
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<!-- HERO (Slide 1 — brochure cover reimagined: copy on linen, arched photograph) -->
<section class="qw-hero" aria-labelledby="qw-hero-title">
	<div class="qw-hero-inner">
		<div class="qw-hero-content">
			<picture>
				<source type="image/webp" srcset="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-gold-hero.webp' ) ); ?>" />
				<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-gold-hero.png' ) ); ?>"
				     alt="Qinwan Signature Heritage Residences"
				     class="qw-hero-mark"
				     width="583"
				     height="260"
				     fetchpriority="high" />
			</picture>

			<p class="qw-eyebrow">Islamic World District &middot; Madinah</p>
			<h1 id="qw-hero-title" class="qw-hero-title">
				A Place in Madinah.
				<em>A Legacy for Generations.</em>
			</h1>
			<p class="qw-hero-sub">
				Signature heritage residences beside the Haramain High-Speed Railway, crafted in Madinah basalt, warm stone, and quiet palm-shaded courtyards.
			</p>

			<div class="qw-btn-row">
				<button type="button" class="qw-btn qw-btn--olive" data-open-reserve>
					<?php esc_html_e( 'Reserve Now', 'qinwan' ); ?>
				</button>
				<a href="<?php echo esc_url( qinwan_page_url( 'madinah' ) ); ?>" class="qw-link-inline">
					<?php esc_html_e( 'Explore Madinah', 'qinwan' ); ?> <span aria-hidden="true">&rarr;</span>
				</a>
			</div>

			<dl class="qw-hero-stats" aria-label="<?php esc_attr_e( 'Key connectivity and delivery', 'qinwan' ); ?>">
				<div class="qw-hero-stat">
					<dt><strong>5 min</strong></dt>
					<dd><span>Walk to Haramain Railway</span></dd>
				</div>
				<div class="qw-hero-stat">
					<dt><strong>~7 min</strong></dt>
					<dd><span>BRT to Al-Masjid an-Nabawi</span></dd>
				</div>
				<div class="qw-hero-stat">
					<dt><strong>2030</strong></dt>
					<dd><span>Target delivery</span></dd>
				</div>
			</dl>
		</div>

		<div class="qw-hero-media">
			<div class="qw-arch-frame">
				<?php echo qinwan_img( 'hero-madinah-arch.jpg', 'Sunlit terrace overlooking Al-Masjid an-Nabawi in Madinah, framed by linen drapes and date palms', '', true, '(max-width: 900px) 100vw, 50vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- BROCHURE PILLARS INDICATOR -->
<?php echo qinwan_pillar_bar( 'madinah' ); ?>

<!-- OPENING PEOPLE & BELONGING SPLIT (Design Note iv + Slide 34) -->
<section class="qw-section qw-surface-ivory" aria-labelledby="qw-home-belong">
	<div class="qw-container">
		<div class="qw-split">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Inside Your Residence</p>
				<h2 id="qw-home-belong" class="qw-display">
					A Feeling You Know.<br />
					<em>A Place You Can Call Yours.</em>
				</h2>
				<hr class="qw-rule" />
				<p class="qw-lead">
					Morning light across warm interiors. Spaces that welcome generations home over Arabic coffee and Madinah dates. Every residence is an invitation to settle in, slow down, and belong to the city your heart has always returned to.
				</p>
				<div class="qw-btn-row">
					<a href="<?php echo esc_url( qinwan_page_url( 'serenity' ) ); ?>" class="qw-link-inline">
						Discover Serenity <span aria-hidden="true">&rarr;</span>
					</a>
					<a href="<?php echo esc_url( qinwan_page_url( 'qinwan' ) ); ?>" class="qw-link-inline">
						Explore Architecture <span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>

			<div class="qw-split-media qw-photo-frame qw-split-media--wide" data-reveal>
				<?php echo qinwan_img( 'serenity-family-residence.jpg', 'Three generations of a family gathered warmly inside a sunlit Qinwan residence over coffee and dates', '', false, '(max-width: 900px) 100vw, 58vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- GATEWAY TO ALL SECTIONS (Rule 2: Content taking users to all sections) -->
<section class="qw-section qw-surface-linen" aria-labelledby="qw-gateways-heading">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">The Digital Estate</p>
				<h2 id="qw-gateways-heading" class="qw-display">
					Six Chapters.<br />
					<em>One Timeless Home.</em>
				</h2>
			</div>
			<p class="qw-lead">
				From the spiritual stillness of Madinah and the Wabi-Sabi honesty of our arches to direct rail connectivity and freehold ownership, explore every chapter of Qinwan.
			</p>
		</div>

		<div class="qw-gateway-grid">
			<a href="<?php echo esc_url( qinwan_page_url( 'madinah' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'madinah-mist-skyline.jpg', 'Misted twilight view of Mount Uhud and the illuminated Al-Masjid an-Nabawi in Madinah', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Madinah</span><b>01</b></span>
					<h3 class="qw-h3">Madinah</h3>
					<p>There are places you visit, and places your soul longs for. Journey through Yathrib, historic wells, Mount Uhud, and Madinah’s living warmth.</p>
					<span class="qw-link-inline">Enter Madinah &rarr;</span>
				</div>
			</a>

			<a href="<?php echo esc_url( qinwan_page_url( 'qinwan' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'qinwan-architecture-facade.jpg', 'Qinwan heritage residential facade in warm stone and arched colonnades', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Architecture</span><b>02</b></span>
					<h3 class="qw-h3">The World of Qinwan</h3>
					<p>Masterplan, Wabi-Sabi textures, carved teak doors, haseer palm weaves, one-radius arches, and six pillars of community amenities.</p>
					<span class="qw-link-inline">Explore Qinwan &rarr;</span>
				</div>
			</a>

			<a href="<?php echo esc_url( qinwan_page_url( 'serenity' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'serenity-oasis-courtyard.jpg', 'Date palms and shaded stone courtyard inside the Qinwan oasis sanctuary', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Living</span><b>03</b></span>
					<h3 class="qw-h3">Serenity</h3>
					<p>Oasis gardens, shaded walkways, gentle water rills, and mist cooling crafted to soften Madinah’s seasons and quiet the mind.</p>
					<span class="qw-link-inline">Feel Serenity &rarr;</span>
				</div>
			</a>

			<a href="<?php echo esc_url( qinwan_page_url( 'units' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'units-model-table.jpg', 'Architectural scale model of the Qinwan residences with arched colonnades and hand-drawn elevations', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Residences</span><b>04</b></span>
					<h3 class="qw-h3">Units &amp; Craft</h3>
					<p>Five residence layouts from 50 m&sup2; Studio to 130 m&sup2; Penthouse, technical systems, up to 25-year warranties, and delivery partners.</p>
					<span class="qw-link-inline">View Residences &rarr;</span>
				</div>
			</a>

			<a href="<?php echo esc_url( qinwan_page_url( 'location' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'location-iwd-aerial.jpg', 'Aerial view of the Islamic World District showing Qinwan steps from the Haramain High-Speed Railway Station', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Connectivity</span><b>05</b></span>
					<h3 class="qw-h3">Location</h3>
					<p>Inside the Golden Triangle: five minutes on foot to Haramain Railway, seven minutes by BRT to Al-Masjid an-Nabawi, and 16 nearby landmarks.</p>
					<span class="qw-link-inline">See Connectivity &rarr;</span>
				</div>
			</a>

			<a href="<?php echo esc_url( qinwan_page_url( 'ownership' ) ); ?>" class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img">
					<?php echo qinwan_img( 'ownership-retirement-couple.jpg', 'Senior couple walking peacefully toward Al-Masjid an-Nabawi along a palm-lined promenade', '', false, '(max-width: 760px) 80vw, 33vw' ); ?>
				</div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num"><span>Investment</span><b>06</b></span>
					<h3 class="qw-h3">Ownership</h3>
					<p>Freehold title inside a REGA-approved zone for Muslims worldwide, guided five-step registration, and a clear milestone payment plan.</p>
					<span class="qw-link-inline">Path to Ownership &rarr;</span>
				</div>
			</a>
		</div>
	</div>
</section>

<!-- HERITAGE FEATURE (Slide 12: Clusters of Dates + Identity Story) -->
<section class="qw-section qw-surface-ivory" aria-labelledby="qw-identity-heading">
	<div class="qw-container">
		<div class="qw-photo-frame qw-heritage-media" data-reveal>
			<?php echo qinwan_img( 'qinwan-dates-cluster.jpg', 'Golden clusters of ripe Madinah dates hanging low from a palm at sunset', '', false, '(max-width: 900px) 100vw, 1240px' ); ?>
		</div>

		<div class="qw-heritage-grid">
			<div data-reveal>
				<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-arabic.png' ) ); ?>"
				     alt="قنوان — Qinwan"
				     class="qw-heritage-wordmark"
				     width="571"
				     height="225"
				     loading="lazy" />
				<p class="qw-eyebrow">Clusters of Dates, Within Reach</p>
				<h2 id="qw-identity-heading" class="qw-display">
					Deep Roots.<br />
					<em>Lasting Bonds.</em>
				</h2>
			</div>

			<div data-reveal>
				<div class="qw-verse-block">
					<p class="qw-arabic qw-verse" lang="ar">وَمِنَ النَّخْلِ مِن طَلْعِهَا قِنْوَانٌ دَانِيَةٌ</p>
					<p class="qw-verse-translation">“And out of the date palm and its sprouts come forth clusters of dates hanging low within reach.”</p>
					<span class="qw-verse-ref">Surah Al-An&rsquo;am, 6:99</span>
				</div>
				<p class="qw-lead">
					Named after these abundant clusters, Qinwan is a collection of signature residences created to give generations a place of their own in the city they love. Our emblem unites the Madinah arch&mdash;hospitality, permanence, sanctuary&mdash;with an interconnected weave of date-palm leaves.
				</p>
				<div class="qw-btn-row">
					<a href="<?php echo esc_url( qinwan_page_url( 'qinwan' ) ); ?>" class="qw-link-inline">
						Explore the Architectural Story <span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- HOSPITALITY PEOPLE PREVIEW (Design Note iv + Slide 11 Teaser) -->
<section class="qw-section qw-surface-linen" aria-labelledby="qw-people-home">
	<div class="qw-container">
		<div class="qw-split qw-split--reverse">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">A Welcoming City</p>
				<h2 id="qw-people-home" class="qw-display">
					A City That<br /><em>Welcomes the Heart.</em>
				</h2>
				<p class="qw-lead">
					Madinah is remembered not only for its holiness, but for its embrace&mdash;the warmth of its people, the gentleness of its character, and the grace with which it receives visitors from around the world.
				</p>
				<div class="qw-btn-row">
					<a href="<?php echo esc_url( qinwan_page_url( 'madinah' ) ); ?>#welcoming-city" class="qw-link-inline">
						Read the Madinah Journey <span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</div>

			<div class="qw-split-media qw-people-duo" data-reveal>
				<div class="qw-photo-frame">
					<?php echo qinwan_img( 'madinah-welcome-coffee.jpg', 'Smiling Madinah elder offering Arabic coffee from a brass dallah beside fresh dates', '', false, '(max-width: 900px) 55vw, 32vw' ); ?>
				</div>
				<div class="qw-photo-frame">
					<?php echo qinwan_img( 'madinah-welcome-door.jpg', 'Father and young son standing in welcome beside a carved traditional Madinah wooden door', '', false, '(max-width: 900px) 45vw, 26vw' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- VIDEOS SHOWCASE (Slide 43 — Required on Homepage) -->
<section class="qw-section qw-surface-ivory" aria-labelledby="qw-videos-heading">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">Videos</p>
				<h2 id="qw-videos-heading" class="qw-display">
					The Qinwan <em>Story.</em>
				</h2>
			</div>
			<p class="qw-lead">
				How Qinwan was imagined, from the palms of Madinah to the first architectural sketches and sensory spaces.
			</p>
		</div>

		<!-- Main Video Hero Card -->
		<article class="qw-video-hero"
		         data-reveal
		         data-video-story
		         data-video-eyebrow="FILM 01 &middot; ARCHITECTURAL VISION"
		         data-video-title="The Qinwan Story."
		         data-video-desc="How Qinwan was imagined, from the palms of Madinah to the first sketches—weaving Islamic World District connectivity, shaded courtyards, and Madinah stone into a home for generations."
		         data-video-img="<?php echo esc_url( qinwan_asset( 'images/video-qinwan-story.jpg' ) ); ?>">
			<?php echo qinwan_img( 'video-qinwan-story.jpg', 'Aerial golden hour view of the Qinwan heritage residential community and shaded walkways in Madinah', '', false, '100vw' ); ?>
			<button type="button" class="qw-play-btn" aria-label="Play The Qinwan Story preview"></button>
			<div class="qw-video-hero-caption">
				<span>Film 01 &middot; Architectural Vision</span>
				<strong>The Qinwan Story</strong>
			</div>
		</article>

		<!-- Two Secondary Video Cards -->
		<div class="qw-video-row">
			<article class="qw-video-card"
			         data-reveal
			         data-video-story
			         data-video-eyebrow="FILM 02 &middot; SENSORY EXPERIENCE"
			         data-video-title="Serenity"
			         data-video-desc="How serenity at Qinwan becomes a sensory experience of tranquillity and quiet beauty—morning light through arched colonnades overlooking the Prophet’s Mosque."
			         data-video-img="<?php echo esc_url( qinwan_asset( 'images/video-serenity.jpg' ) ); ?>">
				<div class="qw-video-thumb">
					<?php echo qinwan_img( 'video-serenity.jpg', 'View through a sunlit Qinwan terrace arch and date palm toward the Prophet’s Mosque', '', false, '(max-width: 768px) 100vw, 48vw' ); ?>
					<button type="button" class="qw-play-btn" aria-label="Play Serenity film preview"></button>
				</div>
				<h3 class="qw-h3">Serenity</h3>
				<p class="qw-small">How serenity at Qinwan becomes a sensory experience of tranquillity and quiet beauty.</p>
			</article>

			<article class="qw-video-card"
			         data-reveal
			         data-video-story
			         data-video-eyebrow="FILM 03 &middot; THE MINDS BEHIND QINWAN"
			         data-video-title="World Renowned"
			         data-video-desc="Meet the architects and specialists behind Qinwan—Alramz, Oud Capital, Notions, SA Atelier, Euro Group, and Aqarmap—and the craft that shaped every proportion."
			         data-video-img="<?php echo esc_url( qinwan_asset( 'images/video-architects.jpg' ) ); ?>">
				<div class="qw-video-thumb">
					<?php echo qinwan_img( 'video-architects.jpg', 'Architectural scale model and hand-drawn arch elevations of Qinwan on an architect studio table', '', false, '(max-width: 768px) 100vw, 48vw' ); ?>
					<button type="button" class="qw-play-btn" aria-label="Play World Renowned architects film preview"></button>
				</div>
				<h3 class="qw-h3">World Renowned</h3>
				<p class="qw-small">Meet the architects behind Qinwan and the work that shaped it.</p>
			</article>
		</div>
	</div>
</section>

<!-- COMPACT RESIDENCE & FAQ PREVIEW (AI & SEO Grounded Clarity) -->
<section class="qw-section qw-surface-linen" aria-labelledby="qw-faq-heading">
	<div class="qw-container">
		<div class="qw-split">
			<div data-reveal>
				<p class="qw-eyebrow">Key Questions</p>
				<h2 id="qw-faq-heading" class="qw-display">
					Essential Details,<br />
					<em>Clearly Answered.</em>
				</h2>
				<p class="qw-lead">
					Clear guidance on residence proportions, Madinah transit times, and freehold eligibility inside our REGA-approved zone.
				</p>
				<div class="qw-btn-row">
					<a href="<?php echo esc_url( qinwan_page_url( 'units' ) ); ?>" class="qw-btn qw-btn--outline">Explore 5 Floorplans</a>
					<a href="<?php echo esc_url( qinwan_page_url( 'ownership' ) ); ?>" class="qw-link-inline">Full Ownership Guide &rarr;</a>
				</div>
			</div>

			<div class="qw-faq-list" data-reveal>
				<details class="qw-faq-item" open>
					<summary>Can Muslims abroad own a home at Qinwan in Madinah?</summary>
					<p>Yes. Under Saudi Arabia’s ownership framework inside a REGA-approved zone, Muslim individuals living in Saudi Arabia or abroad can register a freehold title deed in their own name using a Saudi digital ID, bank account, and mobile number.</p>
				</details>
				<details class="qw-faq-item">
					<summary>How close is Qinwan to Al-Masjid an-Nabawi and Haramain Station?</summary>
					<p>Qinwan sits inside the Islamic World District, a 5-minute walk from the Haramain High-Speed Railway Station and BRT stop, approximately 7 minutes by BRT (or 15 minutes by car) to Al-Masjid an-Nabawi, and 12 minutes by car to Madinah Airport.</p>
				</details>
				<details class="qw-faq-item">
					<summary>What unit sizes and payment milestones are available?</summary>
					<p>Residences range from a 50 m&sup2; Studio, 70 m&sup2; 1-Bedroom, 100 m&sup2; 2-Bedroom, and 125 m&sup2; 3-Bedroom to a 130 m&sup2; Penthouse. The milestone plan begins with 20% upon booking, 15% across each 20% construction stage, and 5% upon handover in 2030.</p>
				</details>
			</div>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>

<?php get_footer(); ?>
