<?php
/**
 * Server render for dk/tabs.
 *
 * The parent renders EVERYTHING — the tab buttons and the panels — instead of
 * just echoing $content. Two reasons:
 *
 *   1. The button labels live on the CHILD blocks, but the buttons themselves
 *      belong in the parent's <div role="tablist">. $block->parsed_block gives
 *      us the raw inner-block tree, attributes included, before rendering.
 *   2. Buttons and panels must reference each other by id (aria-controls /
 *      aria-labelledby). Only the parent knows every index, so only the parent
 *      can mint matching ids.
 *
 * $content is therefore deliberately unused.
 */

$dk_inner = $block->parsed_block['innerBlocks'] ?? array();

if ( empty( $dk_inner ) ) {
	return;
}

$dk_uid   = wp_unique_id( 'dk-tabs-' );
$dk_count = count( $dk_inner );

$dk_labels = array();
foreach ( $dk_inner as $dk_i => $dk_child ) {
	$dk_label = isset( $dk_child['attrs']['label'] ) ? wp_strip_all_tags( $dk_child['attrs']['label'] ) : '';
	$dk_short = isset( $dk_child['attrs']['shortLabel'] ) ? wp_strip_all_tags( $dk_child['attrs']['shortLabel'] ) : '';
	/* translators: %d: tab number */
	$dk_labels[ $dk_i ] = array(
		'long'  => '' !== trim( $dk_label ) ? $dk_label : sprintf( __( 'Tab %d', 'dk-theme' ), $dk_i + 1 ),
		'short' => trim( $dk_short ),
	);
}

$dk_wrapper = get_block_wrapper_attributes( array( 'class' => 'dk-tabs' ) );
?>
<div
	<?php echo $dk_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	data-wp-interactive="dk/tabs"
	data-wp-class--is-ready="state.ready"
	<?php
	/*
	 * wp_interactivity_data_wp_context() emits a correctly escaped
	 * data-wp-context attribute. Only the ROOT carries state: the buttons and
	 * panels below deliberately have no context of their own, so that
	 * getContext() inside the store always resolves to this object and a write
	 * can never land on a shadowed child copy.
	 */
	echo wp_interactivity_data_wp_context(
		array(
			'active' => null,
			'count'  => $dk_count,
		)
	);
	?>
	data-wp-init="callbacks.activateFirst"
>
	<div class="dk-tabs__list" role="tablist" aria-label="<?php echo esc_attr( $attributes['tablistLabel'] ); ?>">
		<?php foreach ( $dk_labels as $dk_i => $dk_label ) : ?>
			<button
				type="button"
				class="dk-tabs__tab"
				id="<?php echo esc_attr( $dk_uid . '-tab-' . $dk_i ); ?>"
				role="tab"
				aria-controls="<?php echo esc_attr( $dk_uid . '-panel-' . $dk_i ); ?>"
				data-index="<?php echo esc_attr( $dk_i ); ?>"
				<?php
				/*
				 * Deliberately NO static aria-selected / tabindex here.
				 *
				 * Because supports.interactivity is true, WordPress runs
				 * wp_interactivity_process_directives() over this markup on the
				 * server. Any data-wp-bind--X whose expression it cannot resolve
				 * — and it cannot resolve these, since the getters live only in
				 * view.js — causes attribute X to be REMOVED from the output.
				 * A hand-written fallback here would be silently deleted.
				 *
				 * The progressive-enhancement story instead lives in CSS: the
				 * root only gets the is-ready class once the JS store hydrates
				 * (state.ready exists in view.js and nowhere in PHP). Until then
				 * the tab strip is hidden and every panel is visible, so a
				 * no-JS reader gets all of the content rather than one third of
				 * it behind controls that do nothing.
				 */
				?>
				data-wp-bind--aria-selected="state.isActive"
				data-wp-bind--tabindex="state.tabIndex"
				data-wp-class--is-active="state.isActive"
				data-wp-on--click="actions.select"
				data-wp-on--keydown="actions.onKeydown"
			><?php if ( '' !== $dk_label['short'] ) : ?>
				<span class="dk-tabs__tab-long"><?php echo esc_html( $dk_label['long'] ); ?></span><span class="dk-tabs__tab-short"><?php echo esc_html( $dk_label['short'] ); ?></span>
			<?php else : ?>
				<?php echo esc_html( $dk_label['long'] ); ?>
			<?php endif; ?></button>
		<?php endforeach; ?>
	</div>

	<?php foreach ( $dk_inner as $dk_i => $dk_child ) : ?>
		<div
			class="dk-tabs__panel"
			id="<?php echo esc_attr( $dk_uid . '-panel-' . $dk_i ); ?>"
			role="tabpanel"
			aria-labelledby="<?php echo esc_attr( $dk_uid . '-tab-' . $dk_i ); ?>"
			data-index="<?php echo esc_attr( $dk_i ); ?>"
			tabindex="0"
			data-wp-bind--hidden="state.isHidden"
		>
			<?php
			/*
			 * render_block() runs the child through its own render.php, which
			 * simply returns the child's inner blocks. The panel wrapper is
			 * ours, not the child's.
			 */
			echo render_block( $dk_child ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	<?php endforeach; ?>
</div>
