<?php
/**
 * Title: Zielgruppen (Pill-Toggle)
 * Slug: dk-theme/audience-tabs
 * Categories: dk-sections
 * Keywords: zielgruppen, tabs, studierende, lehrende, verwaltung
 * Description: Media card with a segmented pill control that switches between the three audience panels.
 * Viewport Width: 1400
 */

$dk_audiences = array(
	array(
		'label' => __( 'Für Studierende', 'dk-theme' ),
		'short' => __( 'Studierende', 'dk-theme' ),
		'slug'  => 'studierende',
		'image' => get_theme_file_uri( 'assets/images/audience-studierende.webp' ),
		'title' => __( 'Digitale Kompetenzen sichtbar machen', 'dk-theme' ),
		'lead'  => __( 'Sie nutzen täglich digitale Tools. Aber welche digitalen Kompetenzen zählen wirklich im Job und bei Bewerbungen?', 'dk-theme' ),
		'text'  => __( 'Digitalkompetenz.nrw zeigt Ihnen konkret, wo Sie stark sind, und liefert passende Angebote direkt für Ihre Situation. Praxisnah, niedrigschwellig und direkt im Studium anwendbar.', 'dk-theme' ),
	),
	array(
		'label' => __( 'Für Lehrende und Forschende', 'dk-theme' ),
		'short' => __( 'Lehrende', 'dk-theme' ),
		'slug'  => 'lehrende',
		'image' => get_theme_file_uri( 'assets/images/audience-lehrende.webp' ),
		'title' => __( 'Digitale Kompetenzen sichtbar machen', 'dk-theme' ),
		'lead'  => __( 'Lehre und Forschung verändern sich digital. Welche Kompetenzen brauchen Sie dafür konkret?', 'dk-theme' ),
		'text'  => __( 'Digitalkompetenz.nrw zeigt Ihnen konkret, wo Sie stark sind, und liefert passende Angebote direkt für Ihre Situation. Wissenschaftsbasiert, praxisnah, auf Ihren Stand.', 'dk-theme' ),
	),
	array(
		'label' => __( 'Für Verwaltung', 'dk-theme' ),
		'short' => __( 'Verwaltung', 'dk-theme' ),
		'slug'  => 'verwaltung',
		'image' => get_theme_file_uri( 'assets/images/audience-verwaltung.webp' ),
		'title' => __( 'Digitale Kompetenzen sichtbar machen', 'dk-theme' ),
		'lead'  => __( 'Verwaltungsprozesse an Hochschulen werden digitaler. Wo stehen Sie dabei?', 'dk-theme' ),
		'text'  => __( 'Digitalkompetenz.nrw zeigt Ihnen konkret, wo Sie stark sind, und liefert passende Angebote direkt für Ihre Situation. Praxisnah, niedrigschwellig und direkt im Arbeitsalltag anwendbar.', 'dk-theme' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"dk-audience","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-audience">

	<!-- wp:heading {"level":2,"className":"screen-reader-text"} -->
	<h2 class="wp-block-heading screen-reader-text"><?php echo esc_html__( 'Angebote für Ihre Zielgruppe', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"dk-audience__card","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-audience__card">

		<!-- wp:dk/tabs {"tablistLabel":"<?php echo esc_attr__( 'Zielgruppen', 'dk-theme' ); ?>"} -->
		<?php foreach ( $dk_audiences as $dk_audience ) : ?>
		<!-- wp:dk/tab {"label":"<?php echo esc_attr( $dk_audience['label'] ); ?>","shortLabel":"<?php echo esc_attr( $dk_audience['short'] ); ?>"} -->

		<!-- wp:group {"className":"dk-audience__panel dk-audience__panel--<?php echo esc_attr( $dk_audience['slug'] ); ?> dk-on-dark","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( $dk_audience['image'] ); ?>","source":"file"},"backgroundSize":"cover","backgroundPosition":"50% 50%"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group dk-audience__panel dk-audience__panel--<?php echo esc_attr( $dk_audience['slug'] ); ?> dk-on-dark">

			<!-- wp:group {"className":"dk-audience__text","layout":{"type":"default"}} -->
			<div class="wp-block-group dk-audience__text">

				<!-- wp:heading {"level":3,"fontSize":"xx-large"} -->
				<h3 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html( $dk_audience['title'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $dk_audience['lead'] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $dk_audience['text'] ); ?></p>
				<!-- /wp:paragraph -->

			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

		<!-- /wp:dk/tab -->
		<?php endforeach; ?>
		<!-- /wp:dk/tabs -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
