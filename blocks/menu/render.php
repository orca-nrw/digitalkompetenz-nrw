<?php

$dk_location = isset( $attributes['location'] ) ? sanitize_key( $attributes['location'] ) : 'primary';

if ( ! has_nav_menu( $dk_location ) ) {
	return;
}

$dk_is_primary = 'primary' === $dk_location;
$dk_uid        = wp_unique_id( 'dk-menu-' );

$dk_items = wp_nav_menu(
	array(
		'theme_location' => $dk_location,
		'container'      => false,
		'echo'           => false,
		'depth'          => 1,
		'menu_class'     => 'dk-menu__list',
		'menu_id'        => $dk_uid . '-list',
		'fallback_cb'    => false,
	)
);

if ( ! $dk_items ) {
	return;
}

$dk_labels = array(
	'primary' => __( 'Hauptnavigation', 'dk-theme' ),
	'footer'  => __( 'Footer', 'dk-theme' ),
);

if ( $dk_is_primary ) {
	wp_interactivity_state(
		'dk/menu',
		array(
			'toggleLabel' => __( 'Menü öffnen', 'dk-theme' ),
			'labels'      => array(
				'open'  => __( 'Menü öffnen', 'dk-theme' ),
				'close' => __( 'Menü schließen', 'dk-theme' ),
			),
		)
	);
}

$dk_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'dk-menu dk-menu--' . $dk_location,
	)
);
?>
<nav
	<?php echo $dk_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	aria-label="<?php echo esc_attr( $dk_labels[ $dk_location ] ?? $dk_location ); ?>"
	<?php if ( $dk_is_primary ) : ?>
		data-wp-interactive="dk/menu"
		<?php echo wp_interactivity_data_wp_context( array( 'open' => false ) ); ?>
		data-wp-class--is-open="context.open"
		data-wp-on-window--keydown="actions.onKeydown"
	<?php endif; ?>
>
	<?php if ( $dk_is_primary ) : ?>
		<button
			type="button"
			class="dk-menu__toggle"
			aria-controls="<?php echo esc_attr( $dk_uid . '-list' ); ?>"
			aria-expanded="false"
			data-wp-bind--aria-expanded="context.open"
			data-wp-on--click="actions.toggle"
		>
			<span class="dk-menu__toggle-icon" aria-hidden="true"></span>
			<span class="screen-reader-text" data-wp-text="state.toggleLabel"></span>
		</button>
	<?php endif; ?>

	<?php echo $dk_items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu output. ?>
</nav>
