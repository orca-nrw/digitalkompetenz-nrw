<?php
/**
 * Title: Section: Medien und Text
 * Slug: dk-theme/section-media-text
 * Categories: dk-sections
 * Keywords: medien, text, bild, zweispaltig, media
 * Description: Bild links, Überschrift und Fließtext rechts. Stapelt auf Mobil.
 * Viewport Width: 1400
 *
 * ---------------------------------------------------------------------------
 * WHY THIS IS A PATTERN AND NOT A BLOCK
 * ---------------------------------------------------------------------------
 * "Text next to an image" is core/media-text. It already ships mediaPosition,
 * isStackedOnMobile, verticalAlignment, imageFill, focalPoint and
 * useFeaturedImage. A custom block would reimplement all of that, worse, and
 * would then be ours to maintain.
 *
 * A pattern is also the answer to "I want to SEE the HTML structure". Below is
 * the literal markup — the same thing the editor writes when you build the
 * section by hand. Nothing is generated, nothing is compiled, nothing is hidden
 * inside a createElement() call. You can read the nesting straight down the
 * page, and you can copy any part of it into another pattern.
 *
 * The trade-off, and it is a real one: patterns are COPIED on insert. Editing
 * this file changes what gets inserted next time; pages already built from it
 * keep the old markup. If you need one source of truth that updates everywhere,
 * that is a synced pattern (see functions.php) or a block.
 * ---------------------------------------------------------------------------
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<?php
	/*
	 * mediaWidth is a PERCENTAGE, not a preset — core/media-text renders it as
	 * a grid-template-columns value, so there is no token to reference here.
	 *
	 * isStackedOnMobile:true is the default but is written out explicitly,
	 * because it is the single attribute that decides the mobile behaviour and
	 * it should be visible rather than implied.
	 */
	?>
	<!-- wp:media-text {"align":"wide","mediaType":"image","mediaWidth":50,"isStackedOnMobile":true,"verticalAlignment":"center","mediaLink":"","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:50% auto">

		<figure class="wp-block-media-text__media">
			<?php /* Patterns are PHP, so the asset URL is resolved at render
			         time instead of being hardcoded. This is the main practical
			         reason patterns are .php files and not .html. */ ?>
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
