<?php
/**
 * Template Name: Madinah Story
 * Phase 1 Core Page: Complete 10-Chapter Experience (Brochure Pages 2–11).
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<?php echo qinwan_pillar_bar( 'madinah' ); ?>

<!-- STICKY CHAPTER NAVIGATOR -->
<nav class="qw-chapter-nav" aria-label="<?php esc_attr_e( 'Madinah Chapters', 'qinwan' ); ?>">
	<div class="qw-container qw-chapter-scroll">
		<a href="#city-unlike-any-other">01 &middot; City Unlike Any Other</a>
		<a href="#peace-beyond-words">02 &middot; Peace Beyond Words</a>
		<a href="#blessings-of-madinah">03 &middot; Blessings</a>
		<a href="#pathways-history">04 &middot; Pathways</a>
		<a href="#stones-basalt">05 &middot; Basalt</a>
		<a href="#ancient-oasis">06 &middot; Yathrib Oasis</a>
		<a href="#wells-groves">07 &middot; Palms &amp; Wells</a>
		<a href="#discover-madinah">08 &middot; Discover</a>
		<a href="#mount-uhud">09 &middot; Mount Uhud</a>
		<a href="#welcoming-city">10 &middot; Welcoming Heart</a>
	</div>
</nav>

<!-- 01 · SLIDE 2: MADINAH, A CITY UNLIKE ANY OTHER -->
<section id="city-unlike-any-other" class="qw-bleed-band qw-bleed-band--top" style="min-height: 82svh;" aria-labelledby="madinah-h1">
	<?php echo qinwan_img( 'madinah-mist-skyline.jpg', 'Twilight mist settling across the mountains of Madinah with Al-Masjid an-Nabawi glowing in the valley', '', true, '100vw' ); ?>
	<div class="qw-bleed-scrim qw-bleed-scrim--top"></div>
	<div class="qw-container qw-bleed-content" style="padding-top: clamp(2.5rem, 6vw, 4.5rem);">
		<div style="max-width: 680px; margin-inline: auto; text-align: center;">
			<p class="qw-eyebrow qw-eyebrow--center qw-eyebrow--light">Madinah, A City Unlike Any Other</p>
			<h1 id="madinah-h1" class="qw-display qw-display--light">
				There are places you visit.<br />
				<em>And places your soul longs for.</em>
			</h1>
			<p class="qw-lead qw-lead--light" style="margin-inline: auto;">
				Madinah is no ordinary city. It is where faith finds peace, where hearts find belonging, and where every farewell carries the hope of returning. A city loved by millions. A city unlike any other.
			</p>
		</div>
	</div>
</section>

<!-- 02 · SLIDE 3: A PEACE BEYOND WORDS -->
<section id="peace-beyond-words" class="qw-section qw-surface-ivory" aria-labelledby="madinah-peace-h">
	<div class="qw-container">
		<div class="qw-split qw-split--reverse">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Serenity</p>
				<h2 id="madinah-peace-h" class="qw-display">
					A Peace<br />
					<em>Beyond Words.</em>
				</h2>
				<hr class="qw-rule" />
				<p class="qw-lead">
					There is a peace in Madinah that words cannot explain. You feel it before you understand it. A stillness that settles in the heart. A quiet that stays long after you leave.
				</p>
				<p class="qw-small">Some cities are remembered. Madinah is felt.</p>
			</div>

			<div class="qw-split-media qw-photo-frame qw-split-media--tall" style="max-height: 620px;" data-reveal>
				<?php echo qinwan_img( 'madinah-palm-trunk.jpg', 'Sunlit textured trunk and fronds of an ancient Madinah date palm', '', false, '(max-width: 900px) 100vw, 52vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- 03 · SLIDE 4: THE BLESSINGS OF MADINAH -->
<section id="blessings-of-madinah" class="qw-section qw-surface-linen" aria-labelledby="madinah-blessing-h">
	<div class="qw-container">
		<div class="qw-photo-frame" style="aspect-ratio: 16 / 9; margin-bottom: clamp(2.5rem, 5vw, 4.5rem);" data-reveal>
			<?php echo qinwan_img( 'madinah-aerial-haram.jpg', 'Aerial view across palm groves and historic neighborhoods of Madinah toward Al-Masjid an-Nabawi', '', false, '100vw' ); ?>
		</div>

		<div class="qw-hadith-block" data-reveal>
			<p class="qw-eyebrow" id="madinah-blessing-h">The Blessings of Madinah</p>
			<p class="qw-arabic qw-hadith-arabic">
				الْمَدِينَةُ خَيْرٌ لَهُمْ لَوْ كَانُوا يَعْلَمُونَ
			</p>
			<h3 class="qw-h2" style="font-style: italic; margin-bottom: 0.5rem;">
				Madinah is better for them, if only they knew.
			</h3>
			<p class="qw-small">Prophet Muhammad &#xFDFA; &middot; Sahih Muslim</p>

			<div class="qw-hadith-cols">
				<p class="qw-lead" style="margin: 0;">
					The city that welcomed the Prophet &#xFDFA;. The home of his Mosque. A place of extraordinary virtue and blessing.
				</p>
				<p class="qw-lead" style="margin: 0;">
					For fourteen centuries, Madinah has held a place in the hearts of believers that no other city can replace.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 04 · SLIDE 5: PATHWAYS THROUGH HISTORY -->
<section id="pathways-history" class="qw-section qw-surface-white" aria-labelledby="madinah-steps-h">
	<div class="qw-container">
		<div class="qw-split">
			<div class="qw-split-copy" data-reveal>
				<p class="qw-eyebrow">Pathways Through History</p>
				<h2 id="madinah-steps-h" class="qw-display">
					Every Step<br />
					<em>Holds a Story.</em>
				</h2>
				<hr class="qw-rule" />
				<p class="qw-lead">
					To walk through Madinah is to walk through layers of history. These neighborhoods recall the journeys of the Prophet Muhammad &#xFDFA; and his companions—footsteps that changed the course of history.
				</p>
				<p style="font-family: var(--qw-font-serif); font-style: italic; font-size: 1.3rem; color: var(--qw-gold); margin-top: 2rem;">
					Here, even an ordinary walk can feel extraordinary.
				</p>
			</div>

			<div class="qw-split-media qw-photo-frame qw-split-media--tall" style="max-height: 680px;" data-reveal>
				<?php echo qinwan_img( 'madinah-alley-walker.jpg', 'Man walking down an ancient Madinah cobblestone lane lined with carved wooden Roshan windows and basalt stone doors', '', false, '(max-width: 900px) 100vw, 55vw' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- 05 · SLIDE 6: STONES THAT REMEMBER (BLACK BASALT) -->
<section id="stones-basalt" class="qw-section qw-surface-ivory" aria-labelledby="madinah-basalt-h">
	<div class="qw-container">
		<div class="qw-bleed-band" style="min-height: 520px; border-radius: 2px; margin-bottom: 2.5rem;" data-reveal>
			<?php echo qinwan_img( 'madinah-basalt-earth.jpg', 'Volcanic black basalt terrain surrounding Madinah beneath golden sunlight', '', false, '100vw' ); ?>
			<div class="qw-bleed-scrim"></div>
			<div class="qw-container qw-bleed-content">
				<p class="qw-eyebrow qw-eyebrow--light">Stones That Remember</p>
				<h2 id="madinah-basalt-h" class="qw-display qw-display--light" style="margin: 0;">
					The Earth Keeps<br />
					<em>Its History.</em>
				</h2>
			</div>
		</div>

		<div class="qw-hadith-cols" style="margin-top: 0; padding-top: 1.5rem; border-top: 0;" data-reveal>
			<p class="qw-lead" style="margin: 0;">
				Madinah’s black basalt has shaped its landscape and architecture for centuries. From volcanic ground to historic walls and landmarks, stone has carried the city’s character across generations.
			</p>
			<p class="qw-lead" style="margin: 0;">
				At Qinwan, its enduring strength becomes part of our architectural language—a material remembered, not imitated.
			</p>
		</div>
	</div>
</section>

<!-- 06 · SLIDE 7: MADINAH, THE ANCIENT OASIS (YATHRIB) -->
<section id="ancient-oasis" class="qw-bleed-band qw-bleed-band--top" style="min-height: 76svh;" aria-labelledby="madinah-yathrib-h">
	<?php echo qinwan_img( 'madinah-yathrib-oasis.jpg', 'Lush aerial view of historic Yathrib date palm groves, earthen walls, and stone irrigation stream', '', false, '100vw' ); ?>
	<div class="qw-bleed-scrim qw-bleed-scrim--top"></div>
	<div class="qw-container qw-bleed-content" style="display: grid; gap: 2rem; align-content: space-between; min-height: 60svh;">
		<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1.5rem;">
			<div>
				<p class="qw-eyebrow qw-eyebrow--light">Madinah, The Ancient Oasis</p>
				<h2 id="madinah-yathrib-h" class="qw-display qw-display--light">
					Where the Desert<br />
					<em>Found Life.</em>
				</h2>
			</div>
			<div style="text-align: right;">
				<p class="qw-arabic qw-arabic--light" style="font-size: clamp(2.2rem, 4vw, 3.25rem); margin: 0;">يَثْرِب</p>
				<p class="qw-eyebrow qw-eyebrow--light qw-eyebrow--plain" style="margin: 0.25rem 0 0; justify-content: flex-end;">Yathrib</p>
			</div>
		</div>

		<div class="qw-hadith-cols" style="border-top-color: rgba(251,249,245,0.22); max-width: none;">
			<p class="qw-lead qw-lead--light" style="margin: 0;">
				Long before Islam, Madinah—then known as Yathrib—was an oasis of palms, gardens, and wells. Water gave life to the land; the land welcomed generations.
			</p>
			<p class="qw-lead qw-lead--light" style="margin: 0; font-family: var(--qw-font-serif); font-style: italic; font-size: 1.35rem; color: var(--qw-champagne-soft);">
				That bond between people and nature still shapes the spirit of Madinah.
			</p>
		</div>
	</div>
</section>

<!-- 07 · SLIDE 8: THE PALM GROVES & WELLS OF MADINAH -->
<section id="wells-groves" class="qw-section qw-surface-linen" aria-labelledby="madinah-wells-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">A Heritage Still Alive</p>
				<h2 id="madinah-wells-h" class="qw-display">
					<em>The Palm Groves</em><br />
					&amp; Wells of Madinah.
				</h2>
			</div>
			<p class="qw-lead">
				Some of Madinah’s most treasured stories are written in palms and water. Historic wells and groves preserve the city’s legacy of cultivation, generosity, and devotion—living reminders of the lives that shaped it.
			</p>
		</div>

		<div class="qw-photo-frame" style="aspect-ratio: 16 / 9;" data-reveal>
			<?php echo qinwan_img( 'madinah-palm-groves.jpg', 'Morning sunlight filtering through date palm trees beside a flowing stone irrigation stream and earthen garden wall', '', false, '100vw' ); ?>
		</div>

		<div class="qw-wells-grid">
			<article class="qw-well-card" data-reveal>
				<figure>
					<div class="qw-arch-frame">
						<?php echo qinwan_img( 'madinah-well-ruma.jpg', 'Historic stone circle of Bi’r Rumah, Uthman’s Well, framed by date palms in Madinah', '', false, '(max-width: 768px) 100vw, 30vw' ); ?>
					</div>
					<figcaption>
						<h3>Bi’r Rūmah</h3>
						<p class="qw-small">Uthman’s Well</p>
					</figcaption>
				</figure>
			</article>

			<article class="qw-well-card" data-reveal>
				<figure>
					<div class="qw-arch-frame">
						<?php echo qinwan_img( 'madinah-well-ghars.jpg', 'Restored black basalt stone masonry of Bi’r Ghars in Madinah', '', false, '(max-width: 768px) 100vw, 30vw' ); ?>
					</div>
					<figcaption>
						<h3>Bi’r Ghars</h3>
						<p class="qw-small">Restored basalt well head</p>
					</figcaption>
				</figure>
			</article>

			<article class="qw-well-card" data-reveal>
				<figure>
					<div class="qw-arch-frame">
						<?php echo qinwan_img( 'madinah-well-faqir.jpg', 'Ancient basalt steps descending to Bi’r Al-Faqir, Salman Al-Farsi Well, in Madinah', '', false, '(max-width: 768px) 100vw, 30vw' ); ?>
					</div>
					<figcaption>
						<h3>Bi’r Al-Faqīr</h3>
						<p class="qw-small">Salman Al-Farsi Well</p>
					</figcaption>
				</figure>
			</article>
		</div>

		<p class="qw-small" style="margin-top: 2rem; opacity: 0.72; font-size: 0.72rem;">
			Well photographs: Wikimedia Commons, CC BY-SA 4.0 &mdash; Imam Khairul Annas; Ayman dhū alghiná; Ashashyou
		</p>
	</div>
</section>

<!-- 08 · SLIDE 9: DISCOVER MADINAH (5 LANDMARKS) -->
<section id="discover-madinah" class="qw-section qw-surface-ivory" aria-labelledby="madinah-discover-h">
	<div class="qw-container">
		<div style="text-align: center; max-width: 620px; margin-inline: auto; margin-bottom: clamp(2.5rem, 5vw, 4rem);" data-reveal>
			<p class="qw-eyebrow qw-eyebrow--center">Discover Madinah</p>
			<h2 id="madinah-discover-h" class="qw-display">
				A City You Can Never <em>Finish Discovering.</em>
			</h2>
			<p class="qw-lead" style="margin-inline: auto;">
				From the tranquility of Quba to the majesty of Uhud, every corner of Madinah holds a story. And when you have a home here, every visit becomes another chapter.
			</p>
		</div>

		<div class="qw-discover-strip">
			<article class="qw-discover-card" data-reveal>
				<div class="qw-discover-img">
					<?php echo qinwan_img( 'madinah-discover-uhud.jpg', 'Mount Uhud rising above whitewashed minarets north of Madinah', '', false, '(max-width: 960px) 74vw, 20vw' ); ?>
				</div>
				<h3>Mount Uhud</h3>
				<p>Rising to the north of the city</p>
			</article>

			<article class="qw-discover-card" data-reveal>
				<div class="qw-discover-img">
					<?php echo qinwan_img( 'madinah-discover-souq.jpg', 'Visitor walking through the old Madinah souq past carved timber shutters and weathered earthen arches', '', false, '(max-width: 960px) 74vw, 20vw' ); ?>
				</div>
				<h3>The old souq</h3>
				<p>Lanes of carved timber and weathered stone</p>
			</article>

			<article class="qw-discover-card" data-reveal>
				<div class="qw-discover-img">
					<?php echo qinwan_img( 'madinah-discover-quba.jpg', 'White domes and tranquil courtyard of Quba Mosque in Madinah', '', false, '(max-width: 960px) 74vw, 20vw' ); ?>
				</div>
				<h3>Quba Mosque</h3>
				<p>The first mosque in Islam</p>
			</article>

			<article class="qw-discover-card" data-reveal>
				<div class="qw-discover-img">
					<?php echo qinwan_img( 'madinah-discover-hejaz.jpg', 'Historic stone arches and locomotive at the 1908 Ottoman Hejaz Railway Station in Madinah', '', false, '(max-width: 960px) 74vw, 20vw' ); ?>
				</div>
				<h3>Hejaz Railway Station</h3>
				<p>Ottoman era, 1908</p>
			</article>

			<article class="qw-discover-card" data-reveal>
				<div class="qw-discover-img">
					<?php echo qinwan_img( 'madinah-discover-farms.jpg', 'Pathway lined by tall date palms across Madinah farms with mountain silhouette', '', false, '(max-width: 960px) 74vw, 20vw' ); ?>
				</div>
				<h3>The date farms</h3>
				<p>Madinah’s palms, in season</p>
			</article>
		</div>
	</div>
</section>

<!-- 09 · SLIDE 10: MOUNT UHUD BACKDROP -->
<section id="mount-uhud" class="qw-section qw-surface-stone" style="padding-bottom: 0;" aria-labelledby="madinah-uhud-h">
	<div class="qw-container">
		<div class="qw-hadith-block" style="margin-bottom: clamp(2.5rem, 5vw, 4rem);" data-reveal>
			<p class="qw-eyebrow">Uhud Mountain Backdrop</p>
			<h2 id="madinah-uhud-h" class="qw-display">
				<em>A Mountain Loved Through Generations.</em>
			</h2>
			<p class="qw-arabic qw-hadith-arabic" style="color: var(--qw-olive);">
				«هَذِهِ طَابَةُ، وَهَذَا أُحُدٌ، وَهُوَ جَبَلٌ يُحِبُّنَا وَنُحِبُّهُ»
			</p>
			<p style="font-family: var(--qw-font-serif); font-style: italic; font-size: 1.25rem; color: var(--qw-ink); margin: 0 0 0.5rem;">
				“This is Taybah, and this is Uhud — a mountain that loves us, and we love it.”
			</p>
			<p class="qw-small" style="color: var(--qw-gold); margin-bottom: 1.5rem;">Prophet Muhammad &#xFDFA; &middot; Sahih Al-Bukhari</p>
			<p class="qw-lead" style="margin-inline: auto;">
				Few landmarks hold such presence in the story and spirit of Madinah as Mount Uhud. Majestic, enduring, and deeply beloved, it has stood for centuries on the horizon of the city—a constant witness to its history and a timeless symbol of strength, beauty, and presence.
			</p>
		</div>
	</div>
	<div class="qw-photo-frame qw-uhud-photo" data-reveal>
		<?php echo qinwan_img( 'madinah-uhud-mountain.jpg', 'Golden morning sunlight illuminating the rugged cliffs of Mount Uhud in Madinah', '', false, '100vw' ); ?>
	</div>
</section>

<!-- 10 · SLIDE 11: A WELCOMING CITY (PEOPLE BRINGING LIFE TO THE SITE) -->
<section id="welcoming-city" class="qw-section qw-surface-ivory" aria-labelledby="madinah-welcome-h">
	<div class="qw-container">
		<div class="qw-section-head qw-section-head--split" data-reveal>
			<div>
				<p class="qw-eyebrow">A Welcoming City</p>
				<h2 id="madinah-welcome-h" class="qw-display">
					A City That<br />
					<em>Welcomes the Heart.</em>
				</h2>
			</div>
			<div>
				<p class="qw-lead">
					Madinah is a city remembered not only for its holiness, but for its welcome. It was here that the Prophet Muhammad &#xFDFA; found refuge, acceptance, and the embrace of a people who opened their hearts to him.
				</p>
				<p class="qw-small">
					That spirit still lives on today—in the warmth of its people, the gentleness of its character, and the grace with which it receives visitors from around the world.
				</p>
			</div>
		</div>

		<div class="qw-people-mosaic">
			<div class="qw-photo-frame qw-mosaic-tall" data-reveal>
				<?php echo qinwan_img( 'madinah-welcome-coffee.jpg', 'Smiling Madinah elder offering traditional Arabic coffee from a brass dallah beside fresh dates', '', false, '(max-width: 820px) 100vw, 48vw' ); ?>
			</div>
			<div class="qw-mosaic-right">
				<div class="qw-photo-frame qw-mosaic-wide" data-reveal>
					<?php echo qinwan_img( 'madinah-welcome-door.jpg', 'Father and young son standing in welcome beside a carved traditional Madinah wooden door', '', false, '(max-width: 820px) 100vw, 48vw' ); ?>
				</div>
				<div class="qw-mosaic-sub">
					<div class="qw-photo-frame qw-mosaic-portrait" data-reveal>
						<?php echo qinwan_img( 'madinah-welcome-dates.jpg', 'Warm-hearted Madinah date merchant displaying baskets of ripe local dates in the souq', '', false, '(max-width: 820px) 50vw, 24vw' ); ?>
					</div>
					<div class="qw-photo-frame qw-mosaic-portrait" data-reveal>
						<?php echo qinwan_img( 'madinah-welcome-hospitality.jpg', 'Young Saudi man serving coffee and dates to visitors beneath shaded mosque arches', '', false, '(max-width: 820px) 50vw, 24vw' ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php echo qinwan_cta_band( 'Continue the Journey', 'Step Into the World of Qinwan.', 'Having felt the heritage of Madinah, explore our architectural philosophy, residences, and flexible ownership pathway.' ); ?>

<?php get_footer(); ?>
