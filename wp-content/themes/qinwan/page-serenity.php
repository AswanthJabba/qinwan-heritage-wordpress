<?php
/**
 * Template Name: Serenity Sanctuary
 * Covers Brochure Pages: 26, 27, 28, 29, 30, 34.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<?php echo qinwan_pillar_bar( 'qinwan' ); ?>

<!-- SLIDE 26: LEAVE THE WORLD OUTSIDE -->
<section class="qw-section qw-surface-ivory" style="padding-top: calc(var(--qw-header-h) + 3rem);" aria-labelledby="serenity-h1">
	<div class="qw-container">
		<div class="qw-split">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Serenity</p>
				<h1 id="serenity-h1" class="qw-display">
					Leave the World Outside.<br />
					<em>Find Yourself Within.</em>
				</h1>
				<hr class="qw-rule" />
				<p class="qw-lead">
					A quieter rhythm awaits. Soft light. Gentle shadows. Spaces that invite stillness. At Qinwan, serenity is not an escape from life. It is a more beautiful way to live it.
				</p>
			</div>
			<div class="qw-split-media qw-photo-frame qw-split-media--tall" data-reveal>
				<?php echo qinwan_img( 'serenity-quiet-light.jpg', 'Soft natural afternoon light filtering across textured stone and quiet interior archways', '', true, '(max-width: 900px) 100vw, 55vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 27: HERITAGE THAT ENDURES -->
<section class="qw-bleed-band" style="min-height: 70svh;" aria-labelledby="serenity-tradition-h">
	<?php echo qinwan_img( 'serenity-heritage-door.jpg', 'Historic carved wooden doors set into black basalt and coral stone opening onto palm gardens', '', false, '100vw' ); ?>
	<div class="qw-bleed-scrim"></div>
	<div class="qw-container qw-bleed-content">
		<div style="max-width: 560px;" data-reveal>
			<p class="qw-eyebrow qw-eyebrow--light">A Heritage That Endures</p>
			<h2 id="serenity-tradition-h" class="qw-display qw-display--light">
				Some Traditions<br />
				<em>Deserve to Live Forever.</em>
			</h2>
			<p class="qw-lead qw-lead--light">
				The shade of a palm. The warmth of stone. The quiet intimacy of a courtyard. At Qinwan, these enduring expressions of heritage find a new home.
			</p>
		</div>
	</div>
</section>

<!-- SLIDE 28: THE OASIS (WITH ARCH-MASKED WATER CHANNEL) -->
<section class="qw-section qw-surface-linen" aria-labelledby="serenity-oasis-h">
	<div class="qw-container">
		<div class="qw-photo-frame" style="aspect-ratio: 16 / 9; margin-bottom: 3rem;" data-reveal>
			<?php echo qinwan_img( 'serenity-oasis-courtyard.jpg', 'Sunlit date palms framed through timber pergolas and limestone courtyard walls', '', false, '100vw' ); ?>
		</div>

		<div class="qw-split" style="align-items: center;">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">The Oasis</p>
				<h2 id="serenity-oasis-h" class="qw-display">
					A Garden of Stillness<br />
					<em>in the Heart of the City.</em>
				</h2>
				<p class="qw-lead">
					Beneath the palms, time seems to slow. Shaded pathways, flowing water, and lush courtyards create an intimate sanctuary inspired by Madinah’s ancient oases.
				</p>
				<p class="qw-small">A little more nature. A little less noise. A world of calm, entirely your own.</p>
			</div>

			<div class="qw-arch-frame" style="aspect-ratio: 3 / 4; max-width: 420px; margin-inline: auto;" data-reveal>
				<?php echo qinwan_img( 'serenity-water-arch.jpg', 'Reflecting stone water channel dappled with palm shadows inside an arch frame', '', false, '420px' ); ?>
			</div>
		</div>

		<div class="qw-list-grid-3" style="margin-top: 3.5rem;" data-reveal>
			<div class="qw-numbered-item">
				<span class="qw-num">01</span>
				<h3 class="qw-h3">Palms</h3>
				<p class="qw-small">Date palms shade the paths and courtyards.</p>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-num">02</span>
				<h3 class="qw-h3">Water</h3>
				<p class="qw-small">Channels and pools that cool the air.</p>
			</div>
			<div class="qw-numbered-item">
				<span class="qw-num">03</span>
				<h3 class="qw-h3">Shade</h3>
				<p class="qw-small">Pergolas and canopies over the walkways.</p>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 29 & 30: COMFORT IN EVERY SEASON & AUTHENTICITY -->
<section class="qw-section qw-surface-white" aria-labelledby="serenity-climate-h">
	<div class="qw-container">
		<div class="qw-split qw-split--equal">
			<div data-reveal>
				<p class="qw-eyebrow">Comfort in Every Season</p>
				<h2 id="serenity-climate-h" class="qw-display">
					Inspired by Nature.<br />
					<em>Designed for Madinah.</em>
				</h2>
				<p class="qw-lead">
					Shade where you walk. Greenery where you gather. Water where you pause. Every element works with Madinah’s climate to soften the heat.
				</p>
				<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 2rem;">
					<div class="qw-numbered-item"><h3 class="qw-h3">Shade</h3><p class="qw-small">Sails and haseer canopies over every walkway.</p></div>
					<div class="qw-numbered-item"><h3 class="qw-h3">Mist</h3><p class="qw-small">Fine mist along the planted paths.</p></div>
					<div class="qw-numbered-item"><h3 class="qw-h3">Water</h3><p class="qw-small">A rill in the stone cools the air.</p></div>
					<div class="qw-numbered-item"><h3 class="qw-h3">Greenery</h3><p class="qw-small">Arid planting where families gather.</p></div>
				</div>
			</div>

			<div class="qw-photo-frame" style="aspect-ratio: 4 / 4;" data-reveal>
				<?php echo qinwan_img( 'serenity-mist-garden.jpg', 'Misted shaded walkway lined with desert flora and flowing water rill in Qinwan garden', '', false, '50vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 30 QUOTE BAND -->
<section class="qw-bleed-band" style="min-height: 540px;" aria-label="Authenticity statement">
	<?php echo qinwan_img( 'serenity-palm-ceiling.jpg', 'Traditional Madinah palm-trunk and woven frond ceiling craftsmanship', '', false, '100vw' ); ?>
	<div class="qw-bleed-scrim"></div>
	<div class="qw-container qw-bleed-content">
		<h2 class="qw-display qw-display--light" style="max-width: 14ch;">
			Authenticity Whispers.<br />
			<em>It Never Needs to Shout.</em>
		</h2>
	</div>
</section>

<!-- SLIDE 34: INSIDE YOUR RESIDENCE -->
<section class="qw-section qw-surface-ivory" aria-labelledby="serenity-inside-h">
	<div class="qw-container">
		<div class="qw-photo-frame" style="aspect-ratio: 16 / 10; margin-bottom: 3rem;" data-reveal>
			<?php echo qinwan_img( 'serenity-family-residence.jpg', 'Family sharing Arabic coffee and dates inside a bright Qinwan apartment', '', false, '100vw' ); ?>
		</div>

		<div class="qw-split qw-split--equal" style="margin-bottom: 3rem;" data-reveal>
			<div>
				<p class="qw-eyebrow">Inside Your Residence</p>
				<h2 id="serenity-inside-h" class="qw-display">
					A Feeling You Know.<br />
					<em>A Place You Can Call Yours.</em>
				</h2>
			</div>
			<div>
				<p class="qw-lead">Morning light across warm interiors. Spaces that welcome you back. Comfort that feels effortless.</p>
				<p class="qw-small">Every residence is an invitation to settle in, slow down, and stay a little longer.</p>
			</div>
		</div>

		<p class="qw-eyebrow">Delivered With</p>
		<div class="qw-list-grid-3" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));" data-reveal>
			<div class="qw-numbered-item"><h3 class="qw-h3">Smart home</h3><p class="qw-small">Lighting and climate at a touch.</p></div>
			<div class="qw-numbered-item"><h3 class="qw-h3">Fitted Amenities</h3><p class="qw-small">Ready from the first day.</p></div>
			<div class="qw-numbered-item"><h3 class="qw-h3">Mist Systems</h3><p class="qw-small">Cool, quiet comfort.</p></div>
			<div class="qw-numbered-item"><h3 class="qw-h3">Underground parking</h3><p class="qw-small">A space for every residence.</p></div>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>
<?php get_footer(); ?>
