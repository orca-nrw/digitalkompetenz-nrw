<?php
/**
 * Title: Section: Features
 * Slug: dk-theme/section-features
 * Categories: dk-sections
 * Keywords: features, columns, grid, spalten
 * Description: Three-column feature grid on a full-width group.
 * Viewport Width: 1400
 *
 * ---------------------------------------------------------------------------
 * WHAT THIS ONE DEMONSTRATES: layout types.
 * ---------------------------------------------------------------------------
 * A group's "layout" attribute picks which layout engine renders its children:
 *
 *   {"type":"constrained"}  Children are centred at contentSize; children with
 *                           align:wide/full can break out. This is what you
 *                           want for a section wrapper.
 *   {"type":"default"}      "Flow" — children stack, no width constraint, no
 *                           breakout. Used inside columns.
 *   {"type":"flex"}         Flexbox row (or column via "orientation":"vertical").
 *   {"type":"grid"}         CSS grid; "columnCount" or "minimumColumnWidth".
 *
 * core/columns is its own block rather than a grid layout because it predates
 * the layout API. It stacks below 782px automatically unless
 * "isStackedOnMobile":false.
 * ---------------------------------------------------------------------------
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div id="features" class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Drei Bausteine', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<?php /* align:wide lets the columns reach wideSize (72rem) while the
	         heading above stays at contentSize (46rem). That contrast is only
	         possible because the parent group is layout type "constrained". */ ?>
	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">

		<?php
		/* The three cards are identical apart from their text, so we build them
		   in a loop. This is the real reason patterns are PHP and not HTML:
		   they are rendered, so you can loop, translate, and call core APIs.
		   The parser only ever sees the final output. */
		$dk_features = array(
			array(
				'title' => __( 'theme.json', 'dk-theme' ),
				'body'  => __( 'Design-Tokens an einem Ort: Farben, Abstände, Schriftgrößen. Erzeugt CSS-Custom-Properties und füllt die Editor-UI.', 'dk-theme' ),
			),
			array(
				'title' => __( 'Patterns', 'dk-theme' ),
				'body'  => __( 'Fertige Sektionen als PHP-Dateien. Werden beim Einfügen kopiert — kein Template-Zwang, aber wiederverwendbar.', 'dk-theme' ),
			),
			array(
				'title' => __( 'Templates', 'dk-theme' ),
				'body'  => __( 'HTML-Dateien mit Blockmarkup. Bestimmen, welche Bereiche eine Seite hat und wo Header und Footer sitzen.', 'dk-theme' ),
			),
		);

		foreach ( $dk_features as $dk_feature ) :
			?>
			<?php /* No border width or radius here: WordPress has no preset scale
			         for those, so a literal "1px" in the pattern would be exactly
			         the hardcoded value we are trying to avoid. The class
			         `dk-card` carries them instead, defined in
			         assets/blocks/columns.css and attached to core/columns via
			         wp_enqueue_block_style(). Padding stays inline because
			         spacing DOES have presets. */ ?>
			<!-- wp:column {"className":"dk-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
			<div class="wp-block-column dk-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3,"textColor":"primary","fontSize":"large"} -->
				<h3 class="wp-block-heading has-primary-color has-text-color has-large-font-size"><?php echo esc_html( $dk_feature['title'] ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php echo esc_html( $dk_feature['body'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
			<?php
		endforeach;
		?>

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
