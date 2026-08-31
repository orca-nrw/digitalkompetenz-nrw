<?php

$dk_post_id = $block->context['postId'] ?? get_the_ID();

if ( ! $dk_post_id ) {
	return;
}

$dk_raw = get_post_field( 'post_content', $dk_post_id );

$dk_text = wp_strip_all_tags( $dk_raw, true );
$dk_text = html_entity_decode( $dk_text, ENT_QUOTES, 'UTF-8' );

$dk_words = preg_split( '/\s+/u', trim( $dk_text ), -1, PREG_SPLIT_NO_EMPTY );
$dk_count = is_array( $dk_words ) ? count( $dk_words ) : 0;

$dk_wpm = max( 1, (int) $attributes['wordsPerMinute'] );

$dk_minutes = max( 1, (int) ceil( $dk_count / $dk_wpm ) );

$dk_label = sprintf(
	_n( '%d Min. Lesezeit', '%d Min. Lesezeit', $dk_minutes, 'dk-theme' ),
	$dk_minutes
);

if ( ! empty( $attributes['prefix'] ) ) {
	$dk_label = $attributes['prefix'] . ' ' . $dk_label;
}

$dk_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'dk-lesezeit',
	)
);
?>
<p <?php echo $dk_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped — already escaped by core ?>>
	<?php if ( ! empty( $attributes['showIcon'] ) ) : ?>
		<span class="dk-lesezeit__icon" aria-hidden="true">&#9201;</span>
	<?php endif; ?>
	<span class="dk-lesezeit__text"><?php echo esc_html( $dk_label ); ?></span>
</p>
