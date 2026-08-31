<?php
/**
 * Title: Section: Features
 * Slug: dk-theme/section-features
 * Categories: dk-sections
 * Keywords: features, columns, grid, spalten
 * Description: Three-column feature grid on a full-width group.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div id="features" class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Drei Bausteine', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<?php  ?>
	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">

		<?php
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
			<?php  ?>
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
