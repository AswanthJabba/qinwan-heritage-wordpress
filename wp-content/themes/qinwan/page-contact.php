<?php
/**
 * Template Name: Contact Us
 * Phase 1 Core Page: Slide 44 Visual Experience + Live Consultation & Reservation Form.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<!-- HERO (Slide 44) -->
<section class="qw-contact-hero" aria-labelledby="qw-contact-title">
	<?php echo qinwan_img( 'contact-sunlit-wall.jpg', 'Warm golden palm frond shadows cast across a sunlit earthen plaster wall in Madinah', 'qw-contact-bg', true, '100vw' ); ?>
	<div class="qw-contact-scrim"></div>

	<div class="qw-container qw-bleed-content">
		<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-white.png' ) ); ?>"
		     alt="Qinwan Signature Heritage Residences"
		     width="105"
		     height="142"
		     style="margin-bottom: 2rem; width: 92px; height: auto;" />

		<div style="max-width: 680px;">
			<p class="qw-eyebrow qw-eyebrow--light">Advisory &amp; Reservations</p>
			<h1 id="qw-contact-title" class="qw-display qw-display--light">
				Your Place in Madinah<br />
				<em>Is Closer Than You Think.</em>
			</h1>
			<p class="qw-lead qw-lead--light">
				Choose the residence that speaks to you. Explore a clear payment plan. Take the first step toward making Madinah part of your family’s future. Our team is here to guide you from selection to handover.
			</p>
			<p style="font-size: 0.95rem; font-weight: 500; color: var(--qw-champagne); margin: 0;">
				Select your home. Secure your place. Begin your legacy.
			</p>
		</div>
	</div>
</section>

<!-- 4 KEY DETAILS BAR (Slide 44 Bottom Metadata) -->
<section class="qw-section qw-section--compact qw-surface-olive" aria-label="Official Contact Details">
	<div class="qw-container">
		<div class="qw-meta-grid" style="border: 0; padding: 0; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
			<div>
				<span class="qw-meta-label">Website</span>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="qw-meta-val">qinwan.sa</a>
			</div>
			<div>
				<span class="qw-meta-label">Write</span>
				<a href="mailto:sales@qinwan.sa" class="qw-meta-val">sales@qinwan.sa</a>
			</div>
			<div>
				<span class="qw-meta-label">Visit</span>
				<strong class="qw-meta-val">Aqarmap Experience Center</strong>
			</div>
			<div>
				<span class="qw-meta-label">Delivery</span>
				<strong class="qw-meta-val">2030</strong>
			</div>
		</div>
	</div>
</section>

<!-- PRIVATE RESERVATION & CONSULTATION FORM -->
<section id="reserve-now" class="qw-section qw-surface-ivory" aria-labelledby="qw-form-heading">
	<div class="qw-container">
		<div class="qw-split qw-split--equal" style="align-items: start;">
			<div data-reveal>
				<p class="qw-eyebrow">Direct Registration</p>
				<h2 id="qw-form-heading" class="qw-display">
					Speak With Our<br />
					<em>Madinah Specialists.</em>
				</h2>
				<hr class="qw-rule" />
				<p class="qw-lead">
					Whether you are reserving from Saudi Arabia or overseas under the REGA-approved freehold framework, our advisors walk you through floorplan availability, digital ID issuance, and milestone schedules.
				</p>

				<div class="qw-photo-frame" style="aspect-ratio: 16 / 11; margin-top: 2rem;">
					<?php echo qinwan_img( 'ownership-hands-key.jpg', 'Elder and grandchild hands turning a brass key together in an ancient carved wooden door', '', false, '(max-width: 900px) 100vw, 45vw' ); ?>
				</div>

				<div class="qw-btn-row">
					<a href="<?php echo esc_url( qinwan_brochure_url() ); ?>" class="qw-btn qw-btn--outline" download="Qinwan-Digital-Brochure.pdf">
						Download Brochure (PDF)
					</a>
					<a href="<?php echo esc_url( qinwan_page_url( 'ownership' ) ); ?>" class="qw-link-inline">
						View Ownership Steps &rarr;
					</a>
				</div>
			</div>

			<div class="qw-form-card" data-reveal>
				<h3 class="qw-h2" style="margin-bottom: 0.4rem;">Request a Private Presentation</h3>
				<p class="qw-small" style="margin-bottom: 1.75rem;">Complete your details below—submissions are recorded directly for our advisory desk.</p>

				<form class="qw-form" id="qw-contact-form" data-qinwan-form>
					<input type="hidden" name="source" value="Contact Us Page" />
					<div class="qw-form-grid">
						<div class="qw-field">
							<label for="qw-c-name">Full Name *</label>
							<input type="text" id="qw-c-name" name="full_name" required placeholder="Your full name" />
						</div>
						<div class="qw-field">
							<label for="qw-c-email">Email Address *</label>
							<input type="email" id="qw-c-email" name="email" required placeholder="you@domain.com" />
						</div>
						<div class="qw-field">
							<label for="qw-c-phone">Phone / WhatsApp</label>
							<input type="tel" id="qw-c-phone" name="phone" placeholder="+966 5X XXX XXXX" />
						</div>
						<div class="qw-field">
							<label for="qw-c-country">Country of Residence</label>
							<input type="text" id="qw-c-country" name="country" placeholder="e.g. Saudi Arabia, UAE, UK, Malaysia" />
						</div>
						<div class="qw-field">
							<label for="qw-c-unit">Residence Collection Interest</label>
							<select id="qw-c-unit" name="unit_type">
								<option value="Studio (50 m²)">Studio — 50 m&sup2; (Kitchen, bath, balcony)</option>
								<option value="1 Bedroom (70 m²)">1 Bedroom — 70 m&sup2; (Living, kitchen, balcony)</option>
								<option value="2 Bedroom (100 m²)" selected>2 Bedroom — 100 m&sup2; (Majlis, 2 baths, balcony)</option>
								<option value="3 Bedroom (125 m²)">3 Bedroom — 125 m&sup2; (Majlis, 3 baths, balcony)</option>
								<option value="Penthouse (130 m²)">Penthouse — 130 m&sup2; (Majlis, living, terrace)</option>
							</select>
						</div>
						<div class="qw-field">
							<label for="qw-c-purpose">Ownership Purpose</label>
							<select id="qw-c-purpose" name="purpose">
								<option value="Personal / Family Residence">Personal &amp; Family Visits</option>
								<option value="Retirement in Madinah">Retirement in Madinah</option>
								<option value="Investment & Rental">Investment &amp; Managed Rental</option>
								<option value="Aqarmap Experience Center Visit">Book Experience Center Visit</option>
							</select>
						</div>
						<div class="qw-field qw-field--full">
							<label for="qw-c-msg">Message or Questions</label>
							<textarea id="qw-c-msg" name="message" rows="4" placeholder="Tell us about your preferred unit, timeline, or questions on REGA-approved freehold ownership..."></textarea>
						</div>
					</div>
					<button type="submit" class="qw-btn qw-btn--olive qw-btn--full">
						<span class="qw-btn-label">Submit Consultation &amp; Reservation Request</span>
					</button>
					<div class="qw-form-status" role="status" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
