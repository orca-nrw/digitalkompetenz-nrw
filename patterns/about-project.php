<?php
/**
 * Title: Über das Projekt + Förderer
 * Slug: dk-theme/about-project
 * Categories: dk-sections
 * Keywords: über, projekt, förderer, mkw, ministerium
 * Description: Grey band with the project statement on the left and the funding note plus two funder logos on the right.
 * Viewport Width: 1400
 */

$dk_funders = array(
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-dh-nrw.png' ),
		'alt'   => __( 'Logo Digitale Hochschule NRW', 'dk-theme' ),
	),
	array(
		'image' => get_theme_file_uri( 'assets/images/logo-mkw-nrw.png' ),
		'alt'   => __( 'Logo Ministerium für Kultur und Wissenschaft des Landes Nordrhein-Westfalen', 'dk-theme' ),
	),
);
?>
<!-- wp:group {"align":"full","anchor":"ueber-das-projekt","className":"dk-band dk-about","layout":{"type":"constrained"}} -->
<div id="ueber-das-projekt" class="wp-block-group alignfull dk-band dk-about">

	<!-- wp:group {"className":"dk-about__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-about__grid">

		<!-- wp:group {"className":"dk-about__col","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-about__col">

			<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'Die zentrale Anlaufstelle für digitale Kompetenzen an Hochschulen in NRW.', 'dk-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Digitalkompetenz.nrw ist die zentrale Anlaufstelle für alle, die an Hochschulen in NRW arbeiten, lehren, forschen und studieren. Wissenschaftsbasiert, praxisnah, auf Ihren Stand.', 'dk-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-light"} -->
				<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="#ueber-das-projekt" title="<?php echo esc_attr__( 'Springt zum Abschnitt „Über das Projekt“', 'dk-theme' ); ?>"><?php echo esc_html__( 'Mehr über das Projekt', 'dk-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"dk-about__col","layout":{"type":"default"}} -->
		<div class="wp-block-group dk-about__col">

			<!-- wp:paragraph -->
			<p><?php
			printf(
				esc_html__( 'Digitalkompetenz.nrw wurde durch das %1$s gefördert und durch die %2$s empfohlen.', 'dk-theme' ),
				'<strong>' . esc_html__( 'Ministerium für Kultur und Wissenschaft des Landes Nordrhein-Westfalen (MKW NRW)', 'dk-theme' ) . '</strong>',
				'<strong>' . esc_html__( 'Digitale Hochschule NRW', 'dk-theme' ) . '</strong>'
			);
			?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"dk-logowall__grid","layout":{"type":"default"}} -->
			<div class="wp-block-group dk-logowall__grid">

				<?php foreach ( $dk_funders as $dk_funder ) : ?>
				<!-- wp:group {"className":"dk-logo-card","layout":{"type":"default"}} -->
				<div class="wp-block-group dk-logo-card">
					<!-- wp:image {"sizeSlug":"large"} -->
					<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_funder['image'] ); ?>" alt="<?php echo esc_attr( $dk_funder['alt'] ); ?>"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:group -->
				<?php endforeach; ?>

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
