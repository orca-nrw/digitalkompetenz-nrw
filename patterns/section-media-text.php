<?php
/**
 * Title: Section: Medien und Text
 * Slug: dk-theme/section-media-text
 * Categories: dk-sections
 * Keywords: medien, text, bild, zweispaltig, media
 * Description: Bild links, Überschrift und Fließtext rechts. Stapelt auf Mobil.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<?php
	?>
	<!-- wp:media-text {"align":"wide","mediaType":"image","mediaWidth":50,"isStackedOnMobile":true,"verticalAlignment":"center","mediaLink":"","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:50% auto">

		<figure class="wp-block-media-text__media">
			<?php  ?>
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" />
		</figure>

		<div class="wp-block-media-text__content">

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php echo esc_html__( 'Digitale Kompetenzen sichtbar machen', 'dk-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Sie nutzen täglich digitale Tools. Aber welche digitalen Kompetenzen zählen wirklich im Job und bei Bewerbungen?', 'dk-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Digitalkompetenz.NRW zeigt Ihnen konkret, wo Sie stark sind, und liefert passende Angebote direkt für Ihre Situation. Praxisnah, niedrigschwellig und direkt im Studium anwendbar.', 'dk-theme' ); ?></p>
			<!-- /wp:paragraph -->

		</div>

	</div>
	<!-- /wp:media-text -->

</div>
<!-- /wp:group -->
