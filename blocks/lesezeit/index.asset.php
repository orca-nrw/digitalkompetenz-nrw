<?php
/**
 * Hand-written asset manifest.
 *
 * With an npm setup, @wordpress/scripts generates this file by statically
 * analysing the imports in index.js. It has exactly two jobs:
 *
 *   dependencies  Script handles that must load BEFORE index.js. Each maps to
 *                 a global: wp-blocks -> wp.blocks, wp-element -> wp.element.
 *                 Get this wrong and you get "Cannot read properties of
 *                 undefined" in the console, because your code ran too early.
 *   version       Cache-busting string. The build uses a content hash; here the
 *                 theme version is enough, since we bump it by hand anyway.
 */

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-block-editor',
		'wp-components',
		'wp-data',
		'wp-element',
		'wp-i18n',
		'wp-server-side-render',
	),
	'version'      => '1.0.0',
);
