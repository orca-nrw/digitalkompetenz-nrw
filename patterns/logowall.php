<?php
/**
 * Title: Logowall — Initiative von
 * Slug: dk-theme/logowall
 * Categories: dk-sections
 * Keywords: logos, partner, initiative, hochschulen
 * Description: Heading plus a row of white logo cards for the initiating institutions.
 * Viewport Width: 1400
 */

$dk_logos = array(
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-uni-bonn.webp' ),
		'alt'   => __( 'Logo Universität Bonn', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-th-koeln.png' ),
		'alt'   => __( 'Logo Technology Arts Sciences TH Köln', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-hs-niederrhein.png' ),
		'alt'   => __( 'Logo Hochschule Niederrhein University of Applied Sciences', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-cls-rwth.png' ),
		'alt'   => __( 'Logo CLS Center für Lehr- und Lernservices, RWTH Aachen University', 'dk-theme' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"dk-band dk-logowall","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-band dk-logowall">

	<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Digitalkompetenz.nrw ist eine Initiative von', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"dk-logowall__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-logowall__grid">

		<?php foreach ( $dk_logos as $dk_logo ) : ?>
		<!-- wp:group {"metadata":{"name":"Logo-Karte"},"className":"dk-logo-card","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-logo-card">
			<!-- wp:image {"sizeSlug":"large"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_logo['image'] ); ?>" alt="<?php echo esc_attr( $dk_logo['alt'] ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
