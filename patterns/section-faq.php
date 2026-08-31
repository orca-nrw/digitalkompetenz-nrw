<?php
/**
 * Title: Section: FAQ (gesperrte Struktur)
 * Slug: dk-theme/section-faq
 * Categories: dk-sections
 * Keywords: faq, fragen, accordion, details, locking
 * Description: FAQ accordion whose structure is locked while all text stays editable.
 * Viewport Width: 1400
 */
?>
<?php  ?>
<!-- wp:group {"align":"full","templateLock":"contentOnly","lock":{"move":false,"remove":false},"metadata":{"name":"FAQ-Sektion"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div id="faq" class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center","metadata":{"name":"Sektionstitel"}} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Häufige Fragen', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<?php
	$dk_faqs = array(
		array(
			'q' => __( 'Warum ein Blocktheme und kein Child-Theme?', 'dk-theme' ),
			'a' => __( 'Ein eigenständiges Blocktheme zeigt die vollständige Anatomie: theme.json, templates/, parts/ und patterns/. Bei einem Child-Theme erbt man das meiste und sieht nicht, woher es kommt.', 'dk-theme' ),
		),
		array(
			'q' => __( 'Wo ändere ich eine Farbe?', 'dk-theme' ),
			'a' => __( 'In theme.json unter settings.color.palette. Weil custom colors deaktiviert sind, wirkt die Änderung überall dort, wo der Token verwendet wird — und niemand kann daneben einen Hex-Wert setzen.', 'dk-theme' ),
		),
		array(
			'q' => __( 'Warum kann ich in dieser Sektion nichts verschieben?', 'dk-theme' ),
			'a' => __( 'Die Gruppe verwendet templateLock: contentOnly. Texte lassen sich bearbeiten, die Struktur nicht. Administratoren können die Sperre über das Blockmenü aufheben.', 'dk-theme' ),
		),
	);

	foreach ( $dk_faqs as $dk_index => $dk_faq ) :
		$dk_number = $dk_index + 1;
		?>
		<?php  ?>
		<!-- wp:details {"metadata":{"name":<?php echo wp_json_encode( sprintf(  __( 'Frage %d', 'dk-theme' ), $dk_number ) ); ?>},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}}},"summary":<?php echo wp_json_encode( $dk_faq['q'] ); ?>} -->
		<details class="wp-block-details" style="margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><summary><?php echo esc_html( $dk_faq['q'] ); ?></summary>
			<!-- wp:paragraph {"metadata":{"name":<?php echo wp_json_encode( sprintf(  __( 'Antwort %d', 'dk-theme' ), $dk_number ) ); ?>},"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $dk_faq['a'] ); ?></p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->
		<?php
	endforeach;
	?>

	<?php  ?>
	<!-- wp:paragraph {"align":"center","metadata":{"name":"Schlusshinweis"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"fontSize":"small"} -->
	<p class="has-text-align-center has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Noch offene Fragen? Schreib uns.', 'dk-theme' ); ?></p>
	<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
