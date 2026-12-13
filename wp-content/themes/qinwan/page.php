<?php
/**
 * Default Page Template (supports future Phase-2 pages created via wp-admin).
 *
 * @package Qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="qw-interior-hero">
	<div class="qw-container qw-container--narrow">
		<p class="qw-eyebrow">Qinwan Signature Heritage Residences</p>
		<h1 class="qw-display"><?php the_title(); ?></h1>
	</div>
</section>

<section class="qw-section qw-surface-white">
	<div class="qw-container qw-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>

<?php echo qinwan_cta_band(); ?>
<?php get_footer(); ?>
