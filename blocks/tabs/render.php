<?php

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
			echo render_block( $dk_child ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	<?php endforeach; ?>
</div>
