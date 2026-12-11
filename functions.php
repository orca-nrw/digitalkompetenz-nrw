<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DK_THEME_VERSION', wp_get_theme( 'dk-theme' )->get( 'Version' ) );
define( 'DK_THEME_SYNCED_PATTERN_OPTION', 'dk_theme_testimonial_pattern_id' );
define( 'DK_THEME_CONTENT_VERSION_OPTION', 'dk_theme_content_version' );

function dk_theme_setup() {
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
	add_editor_style( array( 'assets/editor.css', 'assets/dk.css' ) );
	load_theme_textdomain( 'dk-theme', get_template_directory() . '/languages' );
	register_nav_menus(
		array(
			'primary' => __( 'Hauptnavigation', 'dk-theme' ),
			'footer'  => __( 'Footer', 'dk-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'dk_theme_setup' );

function dk_theme_add_favicon() {
	echo '<link rel="icon" type="image/x-icon" href="' . esc_url( get_theme_file_uri( 'favicon.ico' ) ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( get_theme_file_uri( 'favicon-32x32.png' ) ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( get_theme_file_uri( 'favicon-16x16.png' ) ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( get_theme_file_uri( 'apple-touch-icon.png' ) ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( get_theme_file_uri( 'site.webmanifest' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'dk_theme_add_favicon' );

function dk_theme_register_pattern_category() {
	register_block_pattern_category(
		'dk-sections',
		array(
			'label'       => __( 'DK Sektionen', 'dk-theme' ),
			'description' => __( 'Ganzflächige Sektionen aus dem DK Theme.', 'dk-theme' ),
		)
	);
}
add_action( 'init', 'dk_theme_register_pattern_category', 9 );

function dk_theme_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'dk-blocks',
			'title' => __( 'DK Blöcke', 'dk-theme' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'dk_theme_block_categories' );

function dk_theme_enqueue_block_styles() {
	$blocks = array(
		'core/details' => 'details',
		'core/button'  => 'button',
		'core/columns' => 'columns',
		'core/quote'   => 'quote',
		'core/group'   => 'group',
	);

	foreach ( $blocks as $block_name => $file ) {
		$relative = 'assets/blocks/' . $file . '.css';

		if ( ! file_exists( get_theme_file_path( $relative ) ) ) {
			continue;
		}

		wp_enqueue_block_style(
			$block_name,
			array(
				'handle' => 'dk-theme-' . $file,
				'src'    => get_theme_file_uri( $relative ),
				'path'   => get_theme_file_path( $relative ),
				'ver'    => DK_THEME_VERSION,
			)
		);
	}
}
add_action( 'init', 'dk_theme_enqueue_block_styles' );

function dk_theme_install_site_logo() {
	if ( get_theme_mod( 'custom_logo' ) ) {
		return;
	}

	$source = get_theme_file_path( 'assets/images/logo-dknrw.png' );

	if ( ! file_exists( $source ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return;
	}

	$target = trailingslashit( $uploads['path'] ) . 'dk-logo.png';

	if ( ! file_exists( $target ) && ! copy( $source, $target ) ) {
		return;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => __( 'Digitalkompetenz.nrw Logo', 'dk-theme' ),
			'post_status'    => 'inherit',
		),
		$target,
		0,
		true
	);

	if ( is_wp_error( $attachment_id ) ) {
		return;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $target ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', __( 'Digitalkompetenz.nrw', 'dk-theme' ) );
	set_theme_mod( 'custom_logo', $attachment_id );
}
add_action( 'after_switch_theme', 'dk_theme_install_site_logo' );

function dk_theme_enqueue_styles() {
	wp_enqueue_style(
		'dk-theme',
		get_theme_file_uri( 'assets/dk.css' ),
		array(),
		DK_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'dk_theme_enqueue_styles' );

function dk_theme_register_button_styles() {
	$styles = array(
		'light'         => __( 'Hell (auf dunklem Grund)', 'dk-theme' ),
		'outline-light' => __( 'Umriss hell (auf dunklem Grund)', 'dk-theme' ),
		'arrow'         => __( 'Mit Pfeil', 'dk-theme' ),
	);

	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}
}
add_action( 'init', 'dk_theme_register_button_styles' );

function dk_theme_register_blocks() {
	foreach ( glob( get_theme_file_path( 'blocks/*' ), GLOB_ONLYDIR ) as $dir ) {
		if ( file_exists( $dir . '/block.json' ) ) {
			register_block_type( $dir );
		}
	}
}
add_action( 'init', 'dk_theme_register_blocks' );

function dk_theme_synced_pattern_content() {
	return '<!-- wp:group {"metadata":{"name":"Testimonial"},"className":"dk-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group dk-card has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"metadata":{"name":"Zitat","bindings":{"content":{"source":"core/pattern-overrides"}}},"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"large","fontFamily":"serif"} -->
<p class="has-serif-font-family has-large-font-size" style="font-style:italic;font-weight:400">„Hier steht das Zitat. Überschreibe diesen Text pro Instanz.“</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"metadata":{"name":"Name","bindings":{"content":{"source":"core/pattern-overrides"}}},"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size" style="margin-top:var(--wp--preset--spacing--30)">Vorname Nachname</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"name":"Rolle","bindings":{"content":{"source":"core/pattern-overrides"}}},"textColor":"primary","fontSize":"small"} -->
<p class="has-primary-color has-text-color has-small-font-size">Rolle, Firma</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->';
}

function dk_theme_register_synced_pattern() {
	$stored_id = (int) get_option( DK_THEME_SYNCED_PATTERN_OPTION, 0 );

	if ( $stored_id > 0 ) {
		$stored = get_post( $stored_id );

		if ( $stored instanceof WP_Post && 'wp_block' === $stored->post_type && 'trash' !== $stored->post_status ) {
			return;
		}
	}

	$existing = get_posts(
		array(
			'post_type'        => 'wp_block',
			'name'             => 'dk-testimonial',
			'post_status'      => array( 'publish', 'draft' ),
			'numberposts'      => 1,
			'suppress_filters' => false,
		)
	);

	if ( ! empty( $existing ) ) {
		update_option( DK_THEME_SYNCED_PATTERN_OPTION, (int) $existing[0]->ID );
		return;
	}

	$pattern_id = wp_insert_post(
		array(
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_title'   => __( 'Testimonial (Overrides)', 'dk-theme' ),
			'post_name'    => 'dk-testimonial',
			'post_content' => dk_theme_synced_pattern_content(),
		),
		true
	);

	if ( is_wp_error( $pattern_id ) ) {
		return;
	}

	$term = term_exists( 'dk-sections', 'wp_pattern_category' );

	if ( ! $term ) {
		$term = wp_insert_term( __( 'DK Sektionen', 'dk-theme' ), 'wp_pattern_category', array( 'slug' => 'dk-sections' ) );
	}

	if ( ! is_wp_error( $term ) ) {
		wp_set_object_terms( $pattern_id, (int) $term['term_id'], 'wp_pattern_category' );
	}

	update_option( DK_THEME_SYNCED_PATTERN_OPTION, (int) $pattern_id );
}
add_action( 'init', 'dk_theme_register_synced_pattern', 11 );

function dk_theme_mark_current_language_option( $content, $block ) {
	if ( 'polylang/language-switcher' !== $block['blockName'] || str_contains( $content, 'selected' ) || ! function_exists( 'pll_current_language' ) ) {
		return $content;
	}

	$locale = pll_current_language( 'locale' );

	if ( ! $locale ) {
		return $content;
	}

	return str_replace(
		'lang="' . str_replace( '_', '-', $locale ) . '"',
		'lang="' . str_replace( '_', '-', $locale ) . '" selected',
		$content
	);
}
add_filter( 'render_block', 'dk_theme_mark_current_language_option', 10, 2 );

function dk_theme_enqueue_editor_variations() {
	$icons = array(
		'dk-theme/hero'               => 'cover-image',
		'dk-theme/cta'                => 'megaphone',
		'dk-theme/digitalcheck-cta'   => 'external',
		'dk-theme/logowall'           => 'screenoptions',
		'dk-theme/project-partners'   => 'groups',
		'dk-theme/about-project'      => 'info-outline',
		'dk-theme/ai-disclosure'      => 'shield',
		'dk-theme/audience-tabs'      => 'table-row-before',
		'dk-theme/section-faq'        => 'editor-help',
		'dk-theme/section-features'   => 'grid-view',
		'dk-theme/section-media-text' => 'align-pull-left',
		'dk-theme/teasers'            => 'columns',
		'dk-theme/three-steps'        => 'editor-ol',
	);

	$sections = array();

	foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
		if ( empty( $pattern['categories'] ) || ! in_array( 'dk-sections', $pattern['categories'], true ) ) {
			continue;
		}

		$sections[] = array(
			'slug'        => $pattern['name'],
			'title'       => $pattern['title'],
			'description' => $pattern['description'] ?? '',
			'keywords'    => $pattern['keywords'] ?? array(),
			'icon'        => $icons[ $pattern['name'] ] ?? 'layout',
		);
	}

	wp_enqueue_script(
		'dk-theme-editor-variations',
		get_theme_file_uri( 'assets/editor-variations.js' ),
		array( 'wp-blocks', 'wp-dom-ready', 'wp-element', 'wp-i18n' ),
		DK_THEME_VERSION,
		true
	);
	wp_add_inline_script( 'dk-theme-editor-variations', 'window.dkThemeSections = ' . wp_json_encode( $sections ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'dk_theme_enqueue_editor_variations' );

function dk_theme_allow_pattern_block_in_inserter( $args, $name ) {
	if ( 'core/pattern' === $name ) {
		$args['supports']['inserter'] = true;
	}

	return $args;
}
add_filter( 'register_block_type_args', 'dk_theme_allow_pattern_block_in_inserter', 10, 2 );

function dk_theme_menu_locations_for_editor() {
	$locations = array();

	foreach ( get_registered_nav_menus() as $slug => $label ) {
		if ( str_contains( $slug, '___' ) ) {
			continue;
		}

		$locations[] = array(
			'slug'  => $slug,
			'label' => $label,
		);
	}

	wp_add_inline_script(
		'dk-menu-editor-script',
		'window.dkThemeMenuLocations = ' . wp_json_encode( $locations ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'dk_theme_menu_locations_for_editor' );

function dk_theme_menu_link_attributes( $atts, $item ) {
	if ( empty( $atts['aria-current'] ) || 'custom' !== $item->type ) {
		return $atts;
	}

	$url = wp_parse_url( $item->url );

	if ( empty( $url['fragment'] ) ) {
		return $atts;
	}

	unset( $atts['aria-current'] );

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'dk_theme_menu_link_attributes', 10, 2 );

function dk_theme_localize_template_part( $parsed_block ) {
	if ( 'core/template-part' !== $parsed_block['blockName'] || empty( $parsed_block['attrs']['slug'] ) || ! function_exists( 'pll_current_language' ) ) {
		return $parsed_block;
	}

	$lang = pll_current_language();

	if ( ! $lang || $lang === pll_default_language() ) {
		return $parsed_block;
	}

	static $resolved = array();

	$slug = $parsed_block['attrs']['slug'] . '-' . $lang;

	if ( ! isset( $resolved[ $slug ] ) ) {
		$resolved[ $slug ] = (bool) get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	}

	if ( $resolved[ $slug ] ) {
		$parsed_block['attrs']['slug'] = $slug;
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'dk_theme_localize_template_part' );

function dk_theme_link_titles() {
	return array(
		'https://digitalkompetenz.nrw/moodle/mod/testmaker5/view.php/3' => __( 'Öffnet den Kompetenz-Check auf digitalkompetenz.nrw', 'dk-theme' ),
		'https://digitalkompetenz.nrw/einstellungen'                    => __( 'Öffnet den Weiterbildungskatalog auf digitalkompetenz.nrw', 'dk-theme' ),
		'https://www.digitalcheck.nrw'                                  => __( 'Öffnet die Website digitalcheck.nrw', 'dk-theme' ),
		'#ueber-das-projekt'                                            => __( 'Springt zum Abschnitt „Über das Projekt“', 'dk-theme' ),
	);
}

function dk_theme_upgrade_hero_lead( array $block ) {
	$block['blockName']    = 'core/heading';
	$block['attrs']        = array( 'level' => 2 ) + $block['attrs'];
	$block['innerHTML']    = preg_replace( array( '/^(\s*)<p class="/', '/<\/p>(\s*)$/' ), array( '$1<h2 class="wp-block-heading ', '</h2>$1' ), $block['innerHTML'] );
	$block['innerContent'] = array( $block['innerHTML'] );

	return $block;
}

function dk_theme_upgrade_button_title( string $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( 'a' ) || $tags->get_attribute( 'title' ) ) {
		return $html;
	}

	$titles = dk_theme_link_titles();
	$href   = untrailingslashit( (string) $tags->get_attribute( 'href' ) );

	if ( ! isset( $titles[ $href ] ) ) {
		return $html;
	}

	$tags->set_attribute( 'title', $titles[ $href ] );

	return $tags->get_updated_html();
}

function dk_theme_upgrade_blocks( array $blocks, bool &$changed ) {
	foreach ( $blocks as &$block ) {
		if ( 'core/paragraph' === $block['blockName'] && str_contains( $block['attrs']['className'] ?? '', 'dk-hero__lead' ) ) {
			$block   = dk_theme_upgrade_hero_lead( $block );
			$changed = true;
		}

		if ( 'core/button' === $block['blockName'] ) {
			$html = dk_theme_upgrade_button_title( $block['innerHTML'] );

			if ( $html !== $block['innerHTML'] ) {
				$block['innerHTML']    = $html;
				$block['innerContent'] = array( $html );
				$changed               = true;
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = dk_theme_upgrade_blocks( $block['innerBlocks'], $changed );
		}
	}

	return $blocks;
}

function dk_theme_upgrade_content() {
	if ( wp_doing_ajax() || version_compare( get_option( DK_THEME_CONTENT_VERSION_OPTION, '0' ), '0.10.0', '>=' ) ) {
		return;
	}

	$pages = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'any',
			'numberposts'      => -1,
			'suppress_filters' => true,
		)
	);

	foreach ( $pages as $page ) {
		if ( ! has_blocks( $page->post_content ) ) {
			continue;
		}

		$changed = false;
		$blocks  = dk_theme_upgrade_blocks( parse_blocks( $page->post_content ), $changed );

		if ( $changed ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_content' => wp_slash( serialize_blocks( $blocks ) ),
				)
			);
		}
	}

	update_option( DK_THEME_CONTENT_VERSION_OPTION, DK_THEME_VERSION );
}
add_action( 'admin_init', 'dk_theme_upgrade_content' );

function dk_theme_disable_comments() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
	remove_post_type_support( 'page', 'comments' );
	remove_post_type_support( 'page', 'trackbacks' );
}
add_action( 'init', 'dk_theme_disable_comments' );

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );

function dk_theme_hide_comments_admin_menu() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'dk_theme_hide_comments_admin_menu' );

add_action( 'phpmailer_init', 'send_smtp_email' );
function send_smtp_email( $phpmailer ) {
	$phpmailer->isSMTP();
	$phpmailer->Host       = SMTP_HOST;
	$phpmailer->SMTPAuth   = SMTP_AUTH;
	$phpmailer->Port       = SMTP_PORT;
	$phpmailer->Username   = SMTP_USER;
	$phpmailer->Password   = SMTP_PASSWORD;
	$phpmailer->SMTPSecure = SMTP_SECURE;
	$phpmailer->From       = SMTP_FROM;
	$phpmailer->FromName   = SMTP_FROM_NAME;
}

