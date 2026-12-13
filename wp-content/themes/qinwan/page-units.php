<?php
/**
 * Template Name: Units & Craftsmanship
 * Covers Brochure Pages: 33, 32, 35, 36, 37.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();

$units = array(
	array(
		'cat'  => 'compact',
		'name' => 'Studio',
		'spec' => 'Kitchen, bath, balcony',
		'area' => '50',
		'plan' => 'floorplans/unit-studio.png',
	),
	array(
		'cat'  => 'compact',
		'name' => '1 Bedroom',
		'spec' => 'Living, kitchen, bath, balcony',
		'area' => '70',
		'plan' => 'floorplans/unit-1br.png',
	),
	array(
		'cat'  => 'family',
		'name' => '2 Bedroom',
		'spec' => 'Majlis, kitchen, 2 baths, balcony',
		'area' => '100',
		'plan' => 'floorplans/unit-2br.png',
	),
	array(
		'cat'  => 'family',
		'name' => '3 Bedroom',
		'spec' => 'Majlis, kitchen, 3 baths, balcony',
		'area' => '125',
		'plan' => 'floorplans/unit-3br.png',
	),
	array(
		'cat'  => 'penthouse',
		'name' => 'Penthouse',
		'spec' => 'Majlis, living, 2.5 baths, terrace',
		'area' => '130',
		'plan' => 'floorplans/unit-penthouse.png',
	),
);
?>

<?php echo qinwan_pillar_bar( 'qinwan' ); ?>

<!-- SLIDE 33: THE RESIDENCE COLLECTION -->
<section class="qw-section qw-surface-ivory" style="padding-top: calc(var(--qw-header-h) + 3rem);" aria-labelledby="units-h1">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">Units &amp; Floorplans</p>
				<h1 id="units-h1" class="qw-display">
					The Residence<br />
					<em>Collection.</em>
				</h1>
			</div>
			<p class="qw-lead">Five homes, from a 50 m&sup2; studio to a 130 m&sup2; penthouse with its own terrace—scaled for serene personal stays and multi-generational visits.</p>
		</div>

		<div class="qw-units-tabs" data-filter-group=".qw-unit-row" role="tablist" aria-label="Filter Residence Sizes">
			<button type="button" class="qw-tab-btn is-active" data-filter-val="all">All Residences (5)</button>
			<button type="button" class="qw-tab-btn" data-filter-val="compact">Studios &amp; 1 Bedroom</button>
			<button type="button" class="qw-tab-btn" data-filter-val="family">2 &amp; 3 Bedroom + Majlis</button>
			<button type="button" class="qw-tab-btn" data-filter-val="penthouse">Penthouse Terrace</button>
		</div>

		<div>
			<?php foreach ( $units as $u ) : ?>
				<article class="qw-unit-row" data-filter-cat="<?php echo esc_attr( $u['cat'] ); ?>" data-reveal>
					<div class="qw-unit-plan">
						<?php echo qinwan_img( $u['plan'], $u['name'] . ' indicative floorplan at Qinwan Madinah', '', false, '240px' ); ?>
					</div>
					<div>
						<h2 class="qw-h2" style="margin-bottom: 0.35rem;"><?php echo esc_html( $u['name'] ); ?></h2>
						<p class="qw-lead" style="margin-bottom: 1rem;"><?php echo esc_html( $u['spec'] ); ?></p>
						<button type="button" class="qw-btn qw-btn--outline qw-btn--sm" data-open-reserve data-unit="<?php echo esc_attr( $u['name'] ); ?>">
							Inquire About <?php echo esc_html( $u['name'] ); ?>
						</button>
					</div>
					<div class="qw-unit-area">
						<?php echo esc_html( $u['area'] ); ?> <span>m&sup2;</span>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="qw-small" style="margin-top: 1.5rem;">Indicative plans and sizes, drawn to one scale. Final layouts may change.</p>
	</div>
</section>

<!-- SLIDE 32: MATERIALS & CRAFTSMANSHIP -->
<section class="qw-section qw-surface-linen" aria-labelledby="units-materials-h">
	<div class="qw-container">
		<div class="qw-split">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Materials &amp; Craftsmanship</p>
				<h2 id="units-materials-h" class="qw-display">
					Made to Be Admired.<br />
					<em>Chosen to Last.</em>
				</h2>
				<p class="qw-lead">
					Rich textures. Earthy palettes. Refined finishes. Materials selected for how they feel today, how they perform tomorrow, and how beautifully they age. A quiet celebration of craftsmanship.
				</p>
				<p class="qw-eyebrow" style="margin-top: 2rem;">Fittings &amp; Finishes From</p>
				<div style="background: var(--qw-white); padding: 1.25rem; display: inline-block; border: 1px solid var(--qw-border-soft);">
					<?php echo qinwan_img( 'partners/tat-fittings.png', 'TAT architectural fittings and finishes partner', '', false, '220px' ); ?>
				</div>
			</div>

			<div class="qw-split-media qw-photo-frame" data-reveal>
				<?php echo qinwan_img( 'units-materials-palette.jpg', 'Tactile material palette of stone, carved oak, warm linen plaster, and bronze architectural fittings', '', false, '60vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 35: TECHNICAL SPECIFICATION -->
<section class="qw-section qw-surface-white" aria-labelledby="units-tech-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">Built to Last</p>
				<h2 id="units-tech-h" class="qw-display">
					Technical <em>Specification.</em>
				</h2>
			</div>
			<p class="qw-lead">
				Behind Qinwan’s architecture lies a commitment to sound engineering, reliable building systems, and enduring construction quality—for the day you receive your keys, and for all the years that follow.
			</p>
		</div>

		<div class="qw-list-grid-3" data-reveal>
			<div class="qw-numbered-item">
				<h3 class="qw-h3">Electrical</h3>
				<ul style="padding-left: 1.1rem; margin: 0.75rem 0 0; color: var(--qw-muted); font-size: 0.875rem; display: grid; gap: 0.35rem;">
					<li>Electrical distribution panels</li>
					<li>Intercom at every entrance</li>
					<li>Internet-ready wiring &amp; concealed cabling</li>
					<li>TV &amp; telephone points in living rooms</li>
					<li>Security in shared areas</li>
					<li>Energy-efficient lighting &amp; IP65 switches</li>
				</ul>
			</div>
			<div class="qw-numbered-item">
				<h3 class="qw-h3">Mechanical</h3>
				<ul style="padding-left: 1.1rem; margin: 0.75rem 0 0; color: var(--qw-muted); font-size: 0.875rem; display: grid; gap: 0.35rem;">
					<li>Drainage &amp; hot/cold supply pipework</li>
					<li>Water storage tanks &amp; automated irrigation</li>
					<li>Sanitary ware, mixer taps, kitchen &amp; bath sinks</li>
					<li>Kitchen and bathroom exhaust fans</li>
					<li>Air-conditioned communal amenities</li>
				</ul>
			</div>
			<div class="qw-numbered-item">
				<h3 class="qw-h3">Architecture</h3>
				<ul style="padding-left: 1.1rem; margin: 0.75rem 0 0; color: var(--qw-muted); font-size: 0.875rem; display: grid; gap: 0.35rem;">
					<li>High-grade thermal insulation</li>
					<li>Aluminium window frames</li>
					<li>Covered shaded courtyard gardens</li>
					<li>Electronic access control</li>
					<li>Emergency stairs &amp; solid entrance doors</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 36: PEACE OF MIND WARRANTIES -->
<section class="qw-section qw-surface-ivory" aria-labelledby="units-warranty-h">
	<div class="qw-container">
		<div class="qw-split">
			<div data-reveal>
				<p class="qw-eyebrow">Peace of Mind</p>
				<h2 id="units-warranty-h" class="qw-display">
					Your Home. Cared For,<br />
					<em>Even When You’re Away.</em>
				</h2>
				<p class="qw-lead">
					Clearly defined maintenance, building management, and warranties let you enjoy ownership with confidence.
				</p>

				<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; margin-top: 2rem;">
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">25 yrs</strong><span class="qw-small">Electric panels</span></div>
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">10 yrs</strong><span class="qw-small">Structure &amp; Insulation</span></div>
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">5 yrs</strong><span class="qw-small">Electric &amp; plumbing</span></div>
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">3 yrs</strong><span class="qw-small">Aluminium</span></div>
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">2 yrs</strong><span class="qw-small">Full warranty, elevators &amp; lights</span></div>
					<div class="qw-numbered-item"><strong class="qw-h2" style="display:block;">1 yr</strong><span class="qw-small">Doors &amp; paint</span></div>
				</div>
			</div>

			<div style="display: grid; gap: 1rem;" data-reveal>
				<div class="qw-photo-frame" style="aspect-ratio: 16 / 9;">
					<?php echo qinwan_img( 'units-warranty-facade.jpg', 'Stone facade craftsmanship at Qinwan', '', false, '48vw' ); ?>
				</div>
				<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
					<div class="qw-photo-frame" style="aspect-ratio: 1 / 1;"><?php echo qinwan_img( 'units-warranty-stone.jpg', 'Natural travertine masonry finish', '', false, '24vw' ); ?></div>
					<div class="qw-photo-frame" style="aspect-ratio: 1 / 1;"><?php echo qinwan_img( 'units-warranty-interior.jpg', 'Warm timber and brass interior finish', '', false, '24vw' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SLIDE 37: THE PEOPLE BEHIND QINWAN -->
<section class="qw-section qw-surface-linen" aria-labelledby="units-team-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">The People Behind Qinwan</p>
				<h2 id="units-team-h" class="qw-display">
					Great Places Begin<br />
					<em>with Great Minds.</em>
				</h2>
			</div>
			<p class="qw-lead">
				Specialists in architecture, development, engineering, and investment management working toward one ambition—to create something worthy of Madinah.
			</p>
		</div>

		<div class="qw-photo-frame" style="aspect-ratio: 16 / 8;" data-reveal>
			<?php echo qinwan_img( 'units-model-table.jpg', 'Architectural scale model of Qinwan arched facade on wooden studio table', '', false, '100vw' ); ?>
		</div>

		<div class="qw-partner-grid" data-reveal>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/alramz.png', 'Alramz Developer', '', false, '180px' ); ?><span>Developer</span></div>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/oud-capital.png', 'Oud Capital Fund Manager', '', false, '180px' ); ?><span>Fund Manager</span></div>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/notions.png', 'Notions Brand Owner', '', false, '180px' ); ?><span>Brand Owner</span></div>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/sa-atelier.png', 'SA Atelier Architecture', '', false, '180px' ); ?><span>Architecture</span></div>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/euro-group.png', 'Euro Group Engineering', '', false, '180px' ); ?><span>Engineering</span></div>
			<div class="qw-partner-cell"><?php echo qinwan_img( 'partners/aqarmap.png', 'Aqarmap Exclusive Broker', '', false, '180px' ); ?><span>Exclusive Broker</span></div>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>
<?php get_footer(); ?>
