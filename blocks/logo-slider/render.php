<?php
/**
 * Front-end output for dk/logo-slider.
 *
 * Available automatically:
 *   $attributes (array)    merged with the defaults from block.json
 *   $content    (string)   inner blocks — empty unless the block uses InnerBlocks
 *   $block      (WP_Block) instance; $block->context holds "usesContext" values
 *
 * Whatever this file ECHOES becomes the output.
 */

$dk_message = trim( (string) $attributes['message'] );

/* Render nothing rather than an empty shell. */
if ( '' === $dk_message ) {
	return;
}

/*
 * Required. Turns everything under "supports" in block.json into real classes
 * and inline styles, and merges whatever the user typed into Advanced. Without
 * it the colour, spacing and typography panels silently do nothing.
 */
$dk_wrapper = get_block_wrapper_attributes( array( 'class' => 'dk-logo-slider' ) );
?>
<p <?php echo $dk_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo wp_kses_post( $dk_message ); ?>
</p>
