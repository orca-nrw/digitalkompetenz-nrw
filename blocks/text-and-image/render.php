<?php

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
