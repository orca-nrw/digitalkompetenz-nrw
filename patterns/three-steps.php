<?php
/**
 * Title: Drei Schritte
 * Slug: dk-theme/three-steps
 * Categories: dk-sections
 * Keywords: schritte, steps, ablauf, prozess
 * Description: Three equal columns, each an illustration, an arrow-prefixed title and a short paragraph.
 * Viewport Width: 1400
 */

$dk_steps = array(
	array(
		'image' => get_theme_file_uri( 'assets/images/step-einschaetzen.webp' ),
		'alt'   => __( 'Person zeigt auf ein Diagramm mit dem Kompetenz-Score.', 'dk-theme' ),
		'title' => __( 'Einschätzen', 'dk-theme' ),
		'text'  => __( '10 Minuten. Keine richtigen oder falschen Antworten. Am Ende ein ehrliches Bild Ihrer digitalen Kompetenzen.', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/step-verstehen.webp' ),
		'alt'   => __( 'Person vor einer Auswertung mit den vier stärksten Kompetenzen.', 'dk-theme' ),
		'title' => __( 'Verstehen', 'dk-theme' ),
		'text'  => __( 'Sie sehen sofort, wo Ihre Stärken liegen und wo gezieltes Weiterlernen Sinn ergibt.', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/step-weiterkommen.webp' ),
		'alt'   => __( 'Person geht mit einem Notebook unter dem Arm nach vorne.', 'dk-theme' ),
		'title' => __( 'Weiterkommen', 'dk-theme' ),
		'text'  => __( 'Passende Angebote aus dem Katalog, direkt auf Ihren Stand zugeschnitten. Kein Grundlagenkurs, den Sie längst kennen.', 'dk-theme' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"dk-steps","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-steps" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:heading {"level":2,"className":"screen-reader-text"} -->
	<h2 class="wp-block-heading screen-reader-text"><?php echo esc_html__( 'So funktioniert Digitalkompetenz.nrw', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"dk-steps__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-steps__grid">

		<?php foreach ( $dk_steps as $dk_step ) : ?>
		<!-- wp:group {"className":"dk-step","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-step">

			<!-- wp:image {"sizeSlug":"large"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_step['image'] ); ?>" alt="<?php echo esc_attr( $dk_step['alt'] ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"dk-step__body","layout":{"type":"default"}} -->
			<div class="wp-block-group dk-step__body">

				<!-- wp:heading {"level":3,"className":"dk-step__title dk-arrow","fontSize":"large"} -->
				<h3 class="wp-block-heading dk-step__title dk-arrow has-large-font-size"><?php echo esc_html( $dk_step['title'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"dk-step__text"} -->
				<p class="dk-step__text"><?php echo esc_html( $dk_step['text'] ); ?></p>
				<!-- /wp:paragraph -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
