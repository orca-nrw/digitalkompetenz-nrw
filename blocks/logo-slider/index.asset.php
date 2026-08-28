<?php
/**
 * Editor script dependencies.
 *
 * TODO Add a handle here whenever index.js starts using a new wp.* global:
 *      wp.components  -> 'wp-components'
 *      wp.data        -> 'wp-data'
 *      wp.serverSideRender -> 'wp-server-side-render'
 *
 * TODO Bump 'version' after every index.js edit, or the browser serves stale JS.
 */

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-block-editor',
		'wp-element',
		'wp-i18n',
	),
	'version'      => '1.0.0',
);
