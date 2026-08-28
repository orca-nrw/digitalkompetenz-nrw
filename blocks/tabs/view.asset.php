<?php
/**
 * Asset manifest for a SCRIPT MODULE (not a classic script).
 *
 * Script modules are ES modules loaded via an import map that WordPress emits.
 * "@wordpress/interactivity" is not a URL here — WordPress rewrites it to the
 * real file through that import map, which is why view.js can `import` it with
 * no bundler and no build step.
 */

return array(
	'dependencies' => array( '@wordpress/interactivity' ),
	'version'      => '1.0.0',
);
