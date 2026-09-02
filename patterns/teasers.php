<?php
/**
 * Title: Teaser-Paar
 * Slug: dk-theme/teasers
 * Categories: dk-sections
 * Keywords: teaser, kompetenz-check, angebote, katalog
 * Description: Two side-by-side teasers, each an illustration next to a heading, paragraph and button.
 * Viewport Width: 1400
 */

$dk_teasers = array(
	array(
		'anchor' => 'kompetenz-check',
		'image'  => get_theme_file_uri( 'assets/images/teaser-kompetenz-check.webp' ),
		'alt'    => __( 'Roboter-Maskottchen mit einem Tablet, auf dem eine Checkliste zu sehen ist.', 'dk-theme' ),
		'title'  => __( 'Kompetenz-Check', 'dk-theme' ),
		'text'   => __( 'In rund 10 Minuten ein ehrliches Bild Ihrer digitalen Kompetenzen, differenziert nach Themenbereichen. Auf Augenhöhe, mit Fokus auf Ihre Stärken und Entwicklungspotential.', 'dk-theme' ),
		'cta'    => __( 'Kompetenz-Check starten', 'dk-theme' ),
		'href'   => 'https://digitalkompetenz.nrw/moodle/mod/testmaker5/view.php/3/',
		'target' => __( 'Öffnet den Kompetenz-Check auf digitalkompetenz.nrw', 'dk-theme' ),
	),
	array(
		'anchor' => 'weiterbildungsangebote',
		'image'  => get_theme_file_uri( 'assets/images/teaser-weiterbildung.webp' ),
		'alt'    => __( 'Roboter-Maskottchen mit Doktorhut.', 'dk-theme' ),
		'title'  => __( 'Weiterbildungsangebote', 'dk-theme' ),
		'text'   => __( 'Hunderte Angebote aus NRW und darüber hinaus, gefiltert auf das, was zu Ihrem Ergebnis und Ihrem Hochschulkontext passt.', 'dk-theme' ),
		'cta'    => __( 'Angebote entdecken', 'dk-theme' ),
		'href'   => 'https://digitalkompetenz.nrw/einstellungen',
		'target' => __( 'Öffnet den Weiterbildungskatalog auf digitalkompetenz.nrw', 'dk-theme' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"dk-teasers","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-teasers">

	<!-- wp:heading {"level":2,"className":"screen-reader-text"} -->
	<h2 class="wp-block-heading screen-reader-text"><?php echo esc_html__( 'Unsere Angebote', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"dk-teasers__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-teasers__grid">

		<?php foreach ( $dk_teasers as $dk_teaser ) : ?>
		<!-- wp:group {"className":"dk-teaser","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-teaser" id="<?php echo esc_attr( $dk_teaser['anchor'] ); ?>">

			<!-- wp:image {"sizeSlug":"large"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_teaser['image'] ); ?>" alt="<?php echo esc_attr( $dk_teaser['alt'] ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"dk-teaser__body","layout":{"type":"default"}} -->
			<div class="wp-block-group dk-teaser__body">

				<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
				<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $dk_teaser['title'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $dk_teaser['text'] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-arrow"} -->
					<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $dk_teaser['href'] ); ?>" title="<?php echo esc_attr( $dk_teaser['target'] ); ?>"><?php echo esc_html( $dk_teaser['cta'] ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
