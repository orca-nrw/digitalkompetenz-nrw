<?php
/**
 * Front-end output for dk/text-and-image.
 *
 * THIS FILE IS THE HTML TEMPLATE.
 *
 * Everything below the `?>` is ordinary HTML with small <?php ?> holes punched
 * in it for values. That is the answer to "where do I write readable markup for
 * a block": right here. You can read the nesting top to bottom, and the only
 * PHP in the structure is escaping and one if/else.
 *
 * The text side is NOT written here — `$content` is whatever inner blocks the
 * editor put inside (heading, paragraphs, buttons, anything). That keeps this
 * template about STRUCTURE and leaves content to the editor.
 */

$dk_position = 'right' === $attributes['mediaPosition'] ? 'right' : 'left';

$dk_url = $attributes['mediaUrl'];
if ( '' === $dk_url ) {
	$dk_url = get_theme_file_uri( 'assets/images/placeholder.svg' );
}

$dk_wrapper = get_block_wrapper_attributes(
	array( 'class' => 'dk-text-and-image is-media-' . $dk_position )
);
?>
<div <?php echo $dk_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<figure class="dk-text-and-image__media">
		<img
			class="dk-text-and-image__image"
			src="<?php echo esc_url( $dk_url ); ?>"
			alt="<?php echo esc_attr( $attributes['mediaAlt'] ); ?>"
			loading="lazy"
			decoding="async"
		/>
	</figure>

	<div class="dk-text-and-image__body">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
	</div>

</div>
