<?php
/**
 * Fallback Index Template.
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="qw-interior-hero">
	<div class="qw-container qw-container--narrow">
		<p class="qw-eyebrow">Qinwan Journal</p>
		<h1 class="qw-display"><?php bloginfo( 'name' ); ?></h1>
	</div>
</section>

<section class="qw-section qw-surface-white">
	<div class="qw-container qw-container--narrow">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				echo '<article style="margin-bottom: 3rem;">';
				echo '<h2 class="qw-h2"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
				the_excerpt();
				echo '</article>';
			endwhile;
		endif;
		?>
	</div>
</section>

<?php get_footer(); ?>
