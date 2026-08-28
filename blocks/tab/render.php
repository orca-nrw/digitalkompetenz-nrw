<?php
/**
 * Server render for dk/tab.
 *
 * Intentionally minimal: the child emits only its own inner blocks. The panel
 * wrapper, its id, and its ARIA wiring are produced by the parent dk/tabs,
 * which is the only block that knows this tab's index.
 */

echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already-rendered inner blocks.
