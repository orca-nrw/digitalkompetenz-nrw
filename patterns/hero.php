<?php
/**
 * Title: Hero
 * Slug: dk-theme/hero
 * Categories: dk-sections
 * Keywords: hero, intro, start, einstieg
 * Description: Full-bleed intro with headline, lead and the two primary calls to action.
 * Viewport Width: 1400
 */

$dk_hero_bg = get_theme_file_uri( 'assets/images/hero-bg.webp' );
$dk_ai_icon = get_theme_file_uri( 'assets/images/label-ai-white.svg' );
?>
<!-- wp:group {"align":"full","className":"dk-hero","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( $dk_hero_bg ); ?>","source":"file"},"backgroundSize":"cover","backgroundPosition":"50% 50%"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-hero">

	<!-- wp:group {"className":"dk-hero__text","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-hero__text">

		<!-- wp:heading {"level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-xxx-large-font-size"><?php echo esc_html__( 'Digital weiterkommen', 'dk-theme' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:heading {"level":2,"className":"dk-hero__lead"} -->
		<h2 class="wp-block-heading dk-hero__lead"><?php echo esc_html__( 'Ein Angebot speziell für Hochschulen in NRW.', 'dk-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://digitalkompetenz.nrw/moodle/mod/testmaker5/view.php/3/" title="<?php echo esc_attr__( 'Öffnet den Kompetenz-Check auf digitalkompetenz.nrw', 'dk-theme' ); ?>"><?php echo esc_html__( 'Kompetenz-Check starten', 'dk-theme' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://digitalkompetenz.nrw/einstellungen" title="<?php echo esc_attr__( 'Öffnet den Weiterbildungskatalog auf digitalkompetenz.nrw', 'dk-theme' ); ?>"><?php echo esc_html__( 'Zum Weiterbildungskatalog', 'dk-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:group -->

	<!-- wp:image {"className":"dk-ai-badge","style":{"color":{"duotone":"unset"}}} -->
	<figure class="wp-block-image dk-ai-badge"><img src="<?php echo esc_url( $dk_ai_icon ); ?>" alt="<?php echo esc_attr__( 'Hinweis: Einzelne Abbildungen sind KI-generiert.', 'dk-theme' ); ?>"/></figure>
	<!-- /wp:image -->

</div>
<!-- /wp:group -->
