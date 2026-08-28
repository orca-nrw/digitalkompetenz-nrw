<?php
/**
 * Title: Kennzeichnung KI-generierter Inhalte
 * Slug: dk-theme/ai-disclosure
 * Categories: dk-sections
 * Keywords: ki, ai, kennzeichnung, transparenz
 * Description: Narrow band below the footer disclosing that some illustrations are AI-generated.
 * Viewport Width: 1400
 */

$dk_icon = get_theme_file_uri( 'assets/images/label-ai-black.svg' );
?>
<!-- wp:group {"align":"full","className":"dk-ai-note","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dk-ai-note">

	<!-- wp:group {"className":"dk-ai-note__inner","layout":{"type":"default"}} -->
	<div class="wp-block-group dk-ai-note__inner">

		<!-- wp:image {"sizeSlug":"large"} -->
		<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $dk_icon ); ?>" alt=""/></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Einzelne Abbildungen sind KI-generiert.', 'dk-theme' ); ?></p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
