<?php
/**
 * Dynamic render callback for dk/lesezeit.
 *
 * WordPress passes three variables into this file automatically. They are not
 * globals you declare — they are extracted into scope before the include:
 *
 *   $attributes (array)    Block attributes, already merged with the defaults
 *                          from block.json. Keys you never set still exist.
 *   $content    (string)   Saved inner HTML. Empty for a block whose save()
 *                          returns null, which is the case here.
 *   $block      (WP_Block) The block instance. $block->context holds the values
 *                          requested via "usesContext" in block.json.
 *
 * Whatever this file ECHOES is the block's front-end output. A `return` value
 * is ignored — this is an include, not a callback with a return contract.
 */

$dk_post_id = $block->context['postId'] ?? get_the_ID();

if ( ! $dk_post_id ) {
	return;
}

$dk_raw = get_post_field( 'post_content', $dk_post_id );

/*
 * DO NOT call do_blocks() on $dk_raw here.
 *
 * This block lives inside the very content it is measuring, so do_blocks()
 * would re-enter this render callback, which would call do_blocks() again, and
 * so on until PHP dies with "Allowed memory size exhausted" — taking the whole
 * page with it. A render callback must never re-render the content it is
 * inspecting.
 *
 * It is also unnecessary: strip_tags() removes HTML comments, and block
 * delimiters ARE HTML comments, so the markup falls away on its own. The
 * trade-off is that purely dynamic inner blocks (a Query Loop, say) contribute
 * no words — which is the honest answer anyway, since their text is not part of
 * this post.
 *
 * html_entity_decode() runs after, so "&amp;" counts as one word, not two.
 */
$dk_text = wp_strip_all_tags( $dk_raw, true );
$dk_text = html_entity_decode( $dk_text, ENT_QUOTES, 'UTF-8' );

/*
 * NOT str_word_count(): it is locale- and byte-oriented, so "Größe" counts as
 * two words and CJK text counts as zero. Splitting on Unicode whitespace with
 * the /u flag is the portable way.
 */
$dk_words = preg_split( '/\s+/u', trim( $dk_text ), -1, PREG_SPLIT_NO_EMPTY );
$dk_count = is_array( $dk_words ) ? count( $dk_words ) : 0;

$dk_wpm = max( 1, (int) $attributes['wordsPerMinute'] );

/* A 20-word intro should read "1 Min.", never "0 Min." */
$dk_minutes = max( 1, (int) ceil( $dk_count / $dk_wpm ) );

$dk_label = sprintf(
	/* translators: %d: estimated reading time in minutes */
	_n( '%d Min. Lesezeit', '%d Min. Lesezeit', $dk_minutes, 'dk-theme' ),
	$dk_minutes
);

if ( ! empty( $attributes['prefix'] ) ) {
	$dk_label = $attributes['prefix'] . ' ' . $dk_label;
}

/*
 * get_block_wrapper_attributes() is the single most important call in any
 * dynamic block. It turns everything declared under "supports" in block.json
 * into real class names and inline styles:
 *
 *   color.background  -> class="has-primary-background-color has-background"
 *   spacing.padding   -> style="padding-top:var(--wp--preset--spacing--30)"
 *   align             -> class="alignleft"
 *   anchor            -> id="..."
 *
 * Skip it and every one of those editor controls silently does nothing. It
 * also merges in the class/style the user typed in Advanced, so never
 * hand-build the wrapper attributes yourself.
 */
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
