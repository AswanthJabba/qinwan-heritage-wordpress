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
	<?php echo qinwan_img( 'contact-sunlit-wall.jpg', 'Warm golden palm-frond shadows across a sunlit earthen plaster wall in Madinah', 'qw-contact-bg', true, '100vw' ); ?>
	<div class="qw-contact-scrim"></div>

	<div class="qw-container qw-bleed-content">
		<img src="<?php echo esc_url( qinwan_asset( 'images/logo-qinwan-white-sm.png' ) ); ?>"
		     alt="Qinwan Signature Heritage Residences"
		     class="qw-contact-mark"
		     width="147"
		     height="200" />

		<div style="max-width: 660px;">
			<p class="qw-eyebrow qw-eyebrow--light">Advisory &amp; Reservations</p>
			<h1 id="qw-contact-title" class="qw-display qw-display--light">
				Your Place in Madinah<br />
				<em>Is Closer Than You Think.</em>
			</h1>
			<p class="qw-lead qw-lead--light">
				Choose the residence that speaks to you. Explore a clear payment plan. Take the first step toward making Madinah part of your family’s future&mdash;our team guides you from selection to handover.
			</p>
		</div>

		<!-- Slide 44 footer metadata -->
		<div class="qw-contact-meta" aria-label="Official contact details">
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
				<span class="qw-meta-val">Aqarmap Experience Center</span>
			</div>
			<div>
				<span class="qw-meta-label">Delivery</span>
				<span class="qw-meta-val">2030</span>
			</div>
		</div>
	</div>
</section>

<!-- PRIVATE RESERVATION & CONSULTATION FORM -->
<section id="reserve-now" class="qw-section qw-surface-linen" aria-labelledby="qw-form-heading">
	<div class="qw-container">
		<div class="qw-split qw-split--equal" style="align-items: start;">
			<div data-reveal>
				<p class="qw-eyebrow">Direct Registration</p>
				<h2 id="qw-form-heading" class="qw-display">
					Speak With Our<br />
					<em>Madinah Specialists.</em>
				</h2>
				<p class="qw-lead">
					Whether you are reserving from Saudi Arabia or overseas under the REGA-approved freehold framework, our advisors walk you through floorplan availability, digital ID issuance, and milestone schedules.
				</p>
				<p class="qw-quote">Select your home. Secure your place. Begin your legacy.</p>

				<ul class="qw-contact-list">
					<li><span>Email</span><a href="mailto:sales@qinwan.sa">sales@qinwan.sa</a></li>
					<li><span>Visit</span><strong>Aqarmap Experience Center</strong></li>
					<li><span>Location</span><strong>Islamic World District, Madinah</strong></li>
					<li><span>Brochure</span><a href="<?php echo esc_url( qinwan_brochure_url() ); ?>" download="Qinwan-Digital-Brochure.pdf">Download PDF &darr;</a></li>
				</ul>

				<div class="qw-arch-frame qw-contact-photo" style="aspect-ratio: 4 / 5; max-width: 360px; margin-top: clamp(2.5rem, 5vw, 4rem);">
					<?php echo qinwan_img( 'ownership-hands-key.jpg', 'Elder and grandchild hands turning a brass key together in a carved wooden door', '', false, '(max-width: 900px) 90vw, 360px' ); ?>
				</div>
			</div>

			<div class="qw-form-card qw-form-card--sticky" data-reveal>
				<div class="qw-form-card-head">
					<p class="qw-eyebrow">Private Presentation</p>
					<h3 class="qw-h2">Request a consultation</h3>
					<p class="qw-small">Complete your details below&mdash;submissions are recorded directly for our advisory desk.</p>
				</div>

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
							<label for="qw-c-country">Country</label>
							<input type="text" id="qw-c-country" name="country" placeholder="Country of residence" />
						</div>
						<div class="qw-field">
							<label for="qw-c-unit">Residence</label>
							<select id="qw-c-unit" name="unit_type">
								<option value="Studio (50 m²)">Studio — 50 m&sup2;</option>
								<option value="1 Bedroom (70 m²)">1 Bedroom — 70 m&sup2;</option>
								<option value="2 Bedroom (100 m²)" selected>2 Bedroom — 100 m&sup2;</option>
								<option value="3 Bedroom (125 m²)">3 Bedroom — 125 m&sup2;</option>
								<option value="Penthouse (130 m²)">Penthouse — 130 m&sup2;</option>
							</select>
						</div>
						<div class="qw-field">
							<label for="qw-c-purpose">Purpose</label>
							<select id="qw-c-purpose" name="purpose">
								<option value="Personal / Family Residence">Personal &amp; Family Visits</option>
								<option value="Retirement in Madinah">Retirement in Madinah</option>
								<option value="Investment & Rental">Investment &amp; Managed Rental</option>
								<option value="Aqarmap Experience Center Visit">Book Experience Center Visit</option>
							</select>
						</div>
						<div class="qw-field qw-field--full">
							<label for="qw-c-msg">Message or Questions</label>
							<textarea id="qw-c-msg" name="message" rows="4" placeholder="Preferred unit, timeline, or questions on freehold ownership"></textarea>
						</div>
					</div>
					<button type="submit" class="qw-btn qw-btn--olive qw-btn--full">
						<span class="qw-btn-label">Send Request</span>
					</button>
					<div class="qw-form-status" role="status" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
