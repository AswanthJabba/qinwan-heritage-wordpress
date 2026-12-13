<?php
/**
 * Site footer, Reservation modal, and Video Storyboard modal.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="qw-footer qw-surface-olive qw-weave-bg">
	<div class="qw-container">
		<div class="qw-footer-top">
			<div class="qw-footer-brand">
				<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-white-sm.png' ) ); ?>"
				     alt="Qinwan Signature Heritage Residences"
				     class="qw-footer-logo"
				     width="147"
				     height="200"
				     loading="lazy" />
				<p class="qw-footer-tagline">
					A Place in Madinah.<br />
					<em>A Legacy for Generations.</em>
				</p>
			</div>

			<div class="qw-footer-cols">
				<div>
					<h3 class="qw-footer-heading"><?php esc_html_e( 'The Narrative', 'qinwan' ); ?></h3>
					<ul class="qw-footer-links">
						<li><a href="<?php echo esc_url( qinwan_page_url( '' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( qinwan_page_url( 'madinah' ) ); ?>">Madinah</a></li>
						<li><a href="<?php echo esc_url( qinwan_page_url( 'qinwan' ) ); ?>">Qinwan</a></li>
						<li><a href="<?php echo esc_url( qinwan_page_url( 'serenity' ) ); ?>">Serenity</a></li>
					</ul>
				</div>

				<div>
					<h3 class="qw-footer-heading"><?php esc_html_e( 'Residences', 'qinwan' ); ?></h3>
					<ul class="qw-footer-links">
						<li><a href="<?php echo esc_url( qinwan_page_url( 'units' ) ); ?>">Units Collection</a></li>
						<li><a href="<?php echo esc_url( qinwan_page_url( 'location' ) ); ?>">Location &amp; Transit</a></li>
						<li><a href="<?php echo esc_url( qinwan_page_url( 'ownership' ) ); ?>">Ownership &amp; Plan</a></li>
						<li><a href="<?php echo esc_url( qinwan_brochure_url() ); ?>" download="Qinwan-Digital-Brochure.pdf">Download Brochure</a></li>
					</ul>
				</div>

				<div>
					<h3 class="qw-footer-heading"><?php esc_html_e( 'Advisory', 'qinwan' ); ?></h3>
					<ul class="qw-footer-links">
						<li><a href="<?php echo esc_url( qinwan_page_url( 'contact-us' ) ); ?>">Contact Us</a></li>
						<li><button type="button" class="qw-link-btn" data-open-reserve>Reserve Now</button></li>
						<li><a href="mailto:<?php echo esc_attr( get_theme_mod( 'qinwan_email', 'sales@qinwan.sa' ) ); ?>"><?php echo esc_html( get_theme_mod( 'qinwan_email', 'sales@qinwan.sa' ) ); ?></a></li>
						<li><span><?php echo esc_html( get_theme_mod( 'qinwan_experience_center', 'Aqarmap Experience Center' ) ); ?></span></li>
					</ul>
				</div>
			</div>
		</div>

		<div class="qw-footer-bottom">
			<p class="qw-footer-legal">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Qinwan Signature Heritage Residences &middot; Islamic World District, Madinah &middot; Delivery <?php echo esc_html( get_theme_mod( 'qinwan_delivery_year', '2030' ) ); ?>
			</p>
			<div class="qw-footer-utility">
				<span class="qw-lang-pill is-active">English</span>
				<span class="qw-lang-pill" title="Arabic RTL edition follows in Phase 2">العربية · Phase 2</span>
				<a href="<?php echo esc_url( home_url( '/sitemap.xml' ) ); ?>">Sitemap</a>
				<a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>">AI / LLMs.txt</a>
			</div>
		</div>
	</div>
</footer>

<!-- Reserve Now Modal -->
<div class="qw-modal" id="qw-reserve-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="qw-reserve-title">
	<div class="qw-modal-backdrop" data-close-modal></div>
	<div class="qw-modal-panel">
		<button type="button" class="qw-modal-close" data-close-modal aria-label="<?php esc_attr_e( 'Close reservation form', 'qinwan' ); ?>">&times;</button>
		<div class="qw-modal-head">
			<p class="qw-eyebrow">Private Registration</p>
			<h2 id="qw-reserve-title" class="qw-h2">Reserve Your Place in <em>Madinah</em>.</h2>
			<p class="qw-small">20% upon booking &middot; Delivery 2030 &middot; Freehold inside a REGA-approved zone.</p>
		</div>

		<form class="qw-form" id="qw-reserve-form" data-qinwan-form>
			<input type="hidden" name="source" value="Reserve Now Modal" />
			<div class="qw-form-grid">
				<div class="qw-field">
					<label for="qw-m-name">Full Name *</label>
					<input type="text" id="qw-m-name" name="full_name" required placeholder="e.g. Abdullah Al-Harbi" />
				</div>
				<div class="qw-field">
					<label for="qw-m-email">Email Address *</label>
					<input type="email" id="qw-m-email" name="email" required placeholder="name@example.com" />
				</div>
				<div class="qw-field">
					<label for="qw-m-phone">Phone / WhatsApp</label>
					<input type="tel" id="qw-m-phone" name="phone" placeholder="+966 5X XXX XXXX" />
				</div>
				<div class="qw-field">
					<label for="qw-m-unit">Preferred Residence</label>
					<select id="qw-m-unit" name="unit_type">
						<option value="Studio (50 m²)">Studio — 50 m²</option>
						<option value="1 Bedroom (70 m²)">1 Bedroom — 70 m²</option>
						<option value="2 Bedroom (100 m²)" selected>2 Bedroom — 100 m²</option>
						<option value="3 Bedroom (125 m²)">3 Bedroom — 125 m²</option>
						<option value="Penthouse (130 m²)">Penthouse — 130 m²</option>
					</select>
				</div>
				<div class="qw-field qw-field--full">
					<label for="qw-m-purpose">Ownership Intent</label>
					<select id="qw-m-purpose" name="purpose">
						<option value="Family Sanctuary / Regular Visits">Family Sanctuary &amp; Regular Visits</option>
						<option value="Retirement in Madinah">Retirement in Madinah</option>
						<option value="Long-Term Investment & Rental">Long-Term Investment &amp; Rental</option>
					</select>
				</div>
				<div class="qw-field qw-field--full">
					<label for="qw-m-msg">Notes (Optional)</label>
					<textarea id="qw-m-msg" name="message" rows="2" placeholder="Preferred floor, viewing at Aqarmap Experience Center, or digital ID questions..."></textarea>
				</div>
			</div>
			<button type="submit" class="qw-btn qw-btn--olive qw-btn--full">
				<span class="qw-btn-label">Request Priority Reservation</span>
			</button>
			<p class="qw-form-note">Submissions go directly to the Qinwan advisory desk.</p>
			<div class="qw-form-status" role="status" aria-live="polite"></div>
		</form>
	</div>
</div>

<!-- Video Story Preview Modal (Slide 43 Interactive Showcase) -->
<div class="qw-modal" id="qw-video-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="qw-video-title">
	<div class="qw-modal-backdrop" data-close-modal></div>
	<div class="qw-modal-panel qw-modal-panel--wide">
		<button type="button" class="qw-modal-close" data-close-modal aria-label="<?php esc_attr_e( 'Close story film', 'qinwan' ); ?>">&times;</button>
		<div class="qw-video-stage" id="qw-video-stage">
			<img src="<?php echo esc_url( qinwan_asset( 'images/video-qinwan-story.jpg' ) ); ?>" alt="Qinwan Film Preview" id="qw-video-frame" class="qw-video-frame" />
			<div class="qw-video-scrim"></div>
			<div class="qw-video-overlay-caption">
				<p class="qw-eyebrow qw-eyebrow--light" id="qw-video-eyebrow">QINWAN FILM</p>
				<h2 id="qw-video-title" class="qw-display qw-display--light"></h2>
				<p id="qw-video-desc" class="qw-lead qw-lead--light"></p>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
