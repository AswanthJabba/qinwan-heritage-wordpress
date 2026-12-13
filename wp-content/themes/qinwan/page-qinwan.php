<?php
/**
 * Template Name: The World of Qinwan
 * Covers Brochure Pages: 12, 18, 19, 20, 21, 22, 23, 24, 25, 31.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<?php echo qinwan_pillar_bar( 'qinwan' ); ?>

<!-- SLIDE 12: CLUSTERS OF DATES, WITHIN REACH -->
<section class="qw-section qw-surface-ivory" style="padding-top: calc(var(--qw-header-h) + 2.5rem);" aria-labelledby="qinwan-h1">
	<div class="qw-container">
		<div class="qw-photo-frame" style="aspect-ratio: 16 / 8; margin-bottom: clamp(2.5rem, 5vw, 4rem);" data-reveal>
			<?php echo qinwan_img( 'qinwan-dates-cluster.jpg', 'Golden clusters of ripe dates hanging from a Madinah date palm', '', true, '100vw' ); ?>
		</div>

		<div class="qw-split qw-split--equal" style="align-items: start;" data-reveal>
			<div>
				<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-arabic.png' ) ); ?>"
				     alt="Qinwan Arabic Calligraphy Wordmark"
				     style="width: 240px; height: auto; margin-bottom: 1rem;" />
				<p class="qw-eyebrow">Clusters of Dates, Within Reach</p>
				<h1 id="qinwan-h1" class="qw-display">
					Deep Roots.<br />
					<em>Lasting Bonds.</em>
				</h1>
			</div>
			<div>
				<p class="qw-arabic" style="font-size: 1.9rem; margin: 0 0 0.5rem;">
					وَمِنَ النَّخْلِ مِن طَلْعِهَا قِنْوَانٌ دَانِيَةٌ
				</p>
				<p class="qw-small" style="font-style: italic; margin-bottom: 0.4rem;">
					And out of the date palm and its sprouts come forth clusters of dates hanging low within reach.
				</p>
				<p class="qw-eyebrow" style="margin-bottom: 1.5rem;">Surah Al-An’am, 6:99</p>
				<p class="qw-lead">
					Named after the abundant clusters of dates borne by the palm tree, a symbol of abundance, generosity, and life in Madinah. Inspired by these roots, Qinwan is a collection of signature residences created to give generations a place of their own in the city they love.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 18: THE MASTERPLAN -->
<section class="qw-section qw-surface-linen" aria-labelledby="qinwan-masterplan-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">The Masterplan</p>
				<h2 id="qinwan-masterplan-h" class="qw-display">
					A Beautifully<br />
					<em>Composed World.</em>
				</h2>
			</div>
			<p class="qw-lead">
				A mixed-use community of residences, offices, and shops, embraced by landscaped courtyards, tranquil gardens, and shared spaces. Every building, pathway, and gathering place contributes to one harmonious whole.
			</p>
		</div>

		<div class="qw-photo-frame" style="margin-bottom: 2.5rem;" data-reveal>
			<?php echo qinwan_img( 'qinwan-masterplan.jpg', 'Masterplan aerial view showing Residences, Oasis Courtyard, Offices, and Boulevard Shops', '', false, '100vw' ); ?>
		</div>

		<div class="qw-list-grid-3" data-reveal>
			<div class="qw-numbered-item">
				<span class="qw-num">01</span>
				<h3 class="qw-h3">Residences</h3>
				<p class="qw-small">Homes around shaded courtyards and gardens.</p>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-num">02</span>
				<h3 class="qw-h3">Offices</h3>
				<p class="qw-small">Workspace within the community.</p>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-num">03</span>
				<h3 class="qw-h3">Shops</h3>
				<p class="qw-small">Everyday retail along the boulevard.</p>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 19 & 20: DESIGN PHILOSOPHY & WABI-SABI -->
<section class="qw-section qw-surface-white" aria-labelledby="qinwan-phil-h">
	<div class="qw-container">
		<div class="qw-split" style="margin-bottom: clamp(4rem, 7vw, 6.5rem);">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Our Design Philosophy</p>
				<h2 id="qinwan-phil-h" class="qw-display">
					Designed to Belong.<br />
					<em>Built to Endure.</em>
				</h2>
				<p class="qw-lead">
					Not an imitation of the past. Not a pursuit of passing trends. Qinwan brings Madinah’s architectural soul into the present.
				</p>
				<div style="display: grid; gap: 1.5rem; margin-top: 2rem;">
					<div class="qw-numbered-item">
						<span class="qw-num">01</span>
						<h3 class="qw-h3">Honest materials</h3>
						<p class="qw-small">Natural textures and finishes, chosen to age with grace.</p>
					</div>
					<div class="qw-numbered-item">
						<span class="qw-num">02</span>
						<h3 class="qw-h3">Graceful proportions</h3>
						<p class="qw-small">Arches, courtyards, and colonnades scaled to the human step.</p>
					</div>
					<div class="qw-numbered-item">
						<span class="qw-num">03</span>
						<h3 class="qw-h3">Understated elegance</h3>
						<p class="qw-small">Quiet detail that never needs to announce itself.</p>
					</div>
				</div>
			</div>

			<div class="qw-split-media qw-photo-frame qw-split-media--tall" data-reveal>
				<?php echo qinwan_img( 'qinwan-architecture-facade.jpg', 'Qinwan building exterior featuring terracotta-toned textured walls, limestone piers, and arched street colonnades', '', false, '(max-width: 900px) 100vw, 55vw' ); ?>
			</div>
		</div>

		<div class="qw-split qw-split--reverse">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Wabi-Sabi Design Philosophy</p>
				<h2 class="qw-display">
					Beauty in<br />
					<em>What Is Real.</em>
				</h2>
				<p class="qw-lead">
					Qinwan draws inspiration from Wabi-Sabi: the quiet beauty of simplicity, natural textures, and honest imperfection—the ease of modern life married with the soul of Madinah’s materials.
				</p>
				<div class="qw-list-grid-3" style="grid-template-columns: 1fr; gap: 1rem; margin-top: 1.5rem;">
					<div class="qw-numbered-item"><strong>01 · Simplicity</strong> — Nothing more than is needed.</div>
					<div class="qw-numbered-item"><strong>02 · Natural texture</strong> — Plaster, stone, palm.</div>
					<div class="qw-numbered-item"><strong>03 · Honest imperfection</strong> — The hand left visible.</div>
				</div>
			</div>

			<div class="qw-split-media qw-photo-frame qw-split-media--tall" data-reveal>
				<?php echo qinwan_img( 'qinwan-wabi-sabi.jpg', 'Wabi-sabi warm plaster, carved timber, and ceramic vessels inside Qinwan', '', false, '(max-width: 900px) 100vw, 55vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 21: THEN & NOW -->
<section class="qw-section qw-surface-linen" aria-labelledby="qinwan-then-now-h">
	<div class="qw-container">
		<div style="text-align: center; max-width: 640px; margin-inline: auto; margin-bottom: 3rem;" data-reveal>
			<p class="qw-eyebrow">Heritage Reinterpreted</p>
			<h2 id="qinwan-then-now-h" class="qw-display">
				<em>The Art of Remembering.</em><br />
				The Beauty of Reinvention.
			</h2>
			<p class="qw-lead" style="margin-inline: auto;">
				Ancient courtyards. Shaded passages. Natural textures. Every detail carries an echo of Madinah’s past.
			</p>
		</div>

		<div style="display: grid; gap: 2rem;">
			<?php
			$pairs = array(
				array( 'then-palm-roof.jpg', 'Palm-frond roofs of the old oases', 'now-courtyard-pergola.jpg', 'The pergola over the Qinwan courtyard' ),
				array( 'then-mud-arch.jpg', 'Mud-brick arches of the old farms', 'now-arched-gateway.jpg', 'The arched Qinwan gateway' ),
				array( 'then-haseer-hands.jpg', 'Haseer, woven by hand', 'now-lobby-weave.jpg', 'Woven palm screens of the lobby' ),
			);
			foreach ( $pairs as $pair ) :
			?>
				<div class="qw-split qw-split--equal" style="gap: 1.5rem;" data-reveal>
					<div>
						<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 0.6rem;">
							<?php echo qinwan_img( $pair[0], $pair[1], '', false, '(max-width: 900px) 100vw, 45vw' ); ?>
						</div>
						<p class="qw-small" style="font-style: italic;">THEN &mdash; <?php echo esc_html( $pair[1] ); ?></p>
					</div>
					<div>
						<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 0.6rem;">
							<?php echo qinwan_img( $pair[2], $pair[3], '', false, '(max-width: 900px) 100vw, 45vw' ); ?>
						</div>
						<p class="qw-small" style="color: var(--qw-gold); font-style: italic;">NOW &mdash; <?php echo esc_html( $pair[3] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SLIDES 22, 23, 24, 25: CRAFTSMANSHIP & THE QINWAN ARCH -->
<section class="qw-section qw-surface-ivory" aria-labelledby="qinwan-craft-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">Living Craftsmanship</p>
				<h2 id="qinwan-craft-h" class="qw-display">
					Haseer, Carved Doors,<br />
					<em>Calligraphy &amp; The Arch.</em>
				</h2>
			</div>
			<p class="qw-lead">
				From woven palm fibers inspired by early Madinah and hand-carved teak doors with eight-pointed stars to carefully composed Arabic lettering and our one-radius Madinah arch.
			</p>
		</div>

		<div class="qw-gateway-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
			<article class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img"><?php echo qinwan_img( 'qinwan-haseer-craft.jpg', 'Hand-woven natural palm fiber haseer mat texture', '', false, '33vw' ); ?></div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num">SIMPLICITY WORTH REMEMBERING</span>
					<h3 class="qw-h3">The Humility of Haseer</h3>
					<p>“The Prophet &#xFDFA; rested on a humble mat that left its imprint upon him.” (Sahih Al-Bukhari 5843)</p>
				</div>
			</article>

			<article class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img"><?php echo qinwan_img( 'qinwan-wooden-door.jpg', 'Carved teak wooden door with iron studs and eight-pointed star geometry', '', false, '33vw' ); ?></div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num">CARVED TEAK &middot; IRON STUDS</span>
					<h3 class="qw-h3">Majestic Wooden Doors</h3>
					<p>Local craftsmen bring iron knockers, hasps, and the traditional eight-pointed star to every welcoming threshold.</p>
				</div>
			</article>

			<article class="qw-gateway-card" data-reveal>
				<div class="qw-gateway-img"><?php echo qinwan_img( 'qinwan-calligraphy-wall.jpg', 'Arabic architectural calligraphy carved onto a warm stone wall', '', false, '33vw' ); ?></div>
				<div class="qw-gateway-body">
					<span class="qw-gateway-num">WORDS BECOME ART</span>
					<h3 class="qw-h3">Arabic Calligraphy</h3>
					<p>Carefully composed lettering connects language, craft, and sanctuary across architectural portals.</p>
				</div>
			</article>
		</div>

		<div class="qw-split" style="margin-top: clamp(3.5rem, 6vw, 5.5rem);">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">The Qinwan Arch</p>
				<h2 class="qw-display">An Everlasting <em>Gesture.</em></h2>
				<p class="qw-lead">
					We chose the quiet grace of the simple Madinah arch: one centre, one radius—gentle in proportion, confident in simplicity. An arch that frames space, light, and calm.
				</p>
				<div class="qw-photo-frame" style="max-width: 240px; aspect-ratio: 3/4; margin-top: 1.5rem;">
					<?php echo qinwan_img( 'qinwan-old-arch.jpg', 'Historic Old Madinah whitewashed arch framed over palm gardens', '', false, '240px' ); ?>
				</div>
			</div>
			<div class="qw-split-media qw-photo-frame" data-reveal>
				<?php echo qinwan_img( 'qinwan-arch-elevation.jpg', 'Evening view of Qinwan monumental basalt and sandstone gateway arch framed by palms', '', false, '60vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 31: AMENITIES & EXPERIENCES -->
<section class="qw-section qw-surface-linen" aria-labelledby="qinwan-amenities-h">
	<div class="qw-container">
		<div class="qw-split" style="align-items: start;">
			<div class="qw-photo-frame" style="aspect-ratio: 1 / 2.2; max-height: 760px;" data-reveal>
				<?php echo qinwan_img( 'amenities-colonnade-family.jpg', 'Three generations walking together along a warm sunlit Qinwan arched colonnade', '', false, '35vw' ); ?>
			</div>

			<div data-reveal>
				<p class="qw-eyebrow">Amenities &amp; Experiences</p>
				<h2 id="qinwan-amenities-h" class="qw-display">
					More Than a Home.<br />
					<em>A Life Well Lived.</em>
				</h2>
				<p class="qw-lead">A library for reflection. A gym for renewal. Spaces for prayer, learning, work, and connection.</p>

				<div style="display: grid; gap: 1.25rem; margin-top: 2rem;">
					<?php
					$amenities = array(
						array( '01', 'Spirituality', "Men's prayer hall · Women's prayer hall · Bus to Masjid an-Nabawi", 'amenity-prayer-hall.jpg' ),
						array( '02', 'Education', 'Quran classroom · Arabic classroom · Islamic library', 'amenity-classroom.jpg' ),
						array( '03', 'Health', "Men's and women's gyms · Kids' play area · 5 km+ walkway nearby", 'amenity-gym.jpg' ),
						array( '04', 'Weather', 'Water features · Mist cooling · Shaded pathways', 'amenity-water-channel.jpg' ),
						array( '05', 'Serenity', 'Oasis garden · Traditional majlis · Heritage design', 'amenity-majlis.jpg' ),
						array( '06', 'Features', 'Smart home · 24/7 security · Underground parking', 'amenity-smart-home.jpg' ),
					);
					foreach ( $amenities as $a ) :
					?>
						<div style="display: grid; grid-template-columns: 1fr 150px; gap: 1.25rem; align-items: center; padding-block: 1rem; border-top: 1px solid var(--qw-border-soft);">
							<div>
								<span class="qw-eyebrow" style="margin-bottom: 0.25rem;"><?php echo esc_html( $a[0] ); ?></span>
								<h3 class="qw-h3" style="margin-bottom: 0.25rem;"><?php echo esc_html( $a[1] ); ?></h3>
								<p class="qw-small"><?php echo esc_html( $a[2] ); ?></p>
							</div>
							<div class="qw-photo-frame" style="aspect-ratio: 16 / 10;">
								<?php echo qinwan_img( $a[3], $a[1] . ' amenity at Qinwan', '', false, '160px' ); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>
<?php get_footer(); ?>
