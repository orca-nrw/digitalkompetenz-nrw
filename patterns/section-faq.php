<?php
/**
 * Title: Section: FAQ (gesperrte Struktur)
 * Slug: dk-theme/section-faq
 * Categories: dk-sections
 * Keywords: faq, fragen, accordion, details, locking
 * Description: FAQ accordion whose structure is locked while all text stays editable.
 * Viewport Width: 1400
 *
 * ===========================================================================
 * WHAT THIS ONE DEMONSTRATES: BLOCK LOCKING
 * ===========================================================================
 * There are two completely separate locking mechanisms in WordPress, and they
 * are easy to confuse because both are called "locking".
 *
 * 1) `lock` — a PER-BLOCK attribute. It restricts what can be done to *that
 *    one block*:
 *
 *        {"lock":{"move":true,"remove":true}}
 *
 *    move:true    the block cannot be dragged or moved up/down
 *    remove:true  the block cannot be deleted
 *    edit:true    the block's own controls are disabled (rarely what you want;
 *                 it greys out the block rather than protecting structure)
 *
 *    `lock` is NOT inherited. Setting it on a group protects the group itself,
 *    not its children.
 *
 * 2) `templateLock` — a PER-CONTAINER attribute that constrains the *children*
 *    of a group/columns/cover. It IS inherited downwards unless a child sets
 *    its own templateLock (`templateLock:false` explicitly unlocks a subtree).
 *
 *        "all"          children cannot be added, removed, moved, OR edited
 *        "insert"       children cannot be added or removed, but can be moved
 *                       and edited
 *        "contentOnly"  children cannot be added, removed, moved, or
 *                       restyled — only their *content* can be changed
 *
 * `contentOnly` is the one that matters here and the one this pattern uses.
 * See README.md for what it actually does to the editing experience and how to
 * verify it. In short: the container becomes a single selectable unit, the
 * block toolbar and the Styles sidebar disappear for everything inside, and
 * the inspector instead lists the editable text fields by name.
 *
 * Those names come from `metadata.name` on each child:
 *
 *        {"metadata":{"name":"Frage 1"}}
 *
 * Without a metadata.name the field is listed by its generic block title
 * ("Absatz", "Überschrift"), which is useless once there are six of them. This
 * is the same `metadata` object that Pattern Overrides uses — see
 * functions.php for that half of the story.
 *
 * A caution worth internalising: locking is an EDITOR-side convenience, not a
 * permission system. It is stored in post content, and any user who can edit
 * the post in the code editor (or via the REST API) can strip it. Users with
 * the `unlock` capability — administrators by default — also see a
 * "Sperre ändern" / "Modify lock" option in the block menu. Use locking to
 * keep well-meaning editors from breaking a layout, never to enforce security.
 * ===========================================================================
 */
?>
<?php /* templateLock:contentOnly cascades to EVERY descendant of this group,
         however deeply nested. `lock` on the group protects the group itself
         from being moved or deleted once inserted into a page. */ ?>
<!-- wp:group {"align":"full","templateLock":"contentOnly","lock":{"move":false,"remove":false},"metadata":{"name":"FAQ-Sektion"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div id="faq" class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center","metadata":{"name":"Sektionstitel"}} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Häufige Fragen', 'dk-theme' ); ?></h2>
	<!-- /wp:heading -->

	<?php
	/* Each entry becomes one core/details block. core/details renders a native
	   <details>/<summary> pair — no JavaScript, no accordion plugin. The
	   `summary` attribute is rich text, so under contentOnly it stays editable
	   while the surrounding <details> structure does not. */
	$dk_faqs = array(
		array(
			'q' => __( 'Warum ein Blocktheme und kein Child-Theme?', 'dk-theme' ),
			'a' => __( 'Ein eigenständiges Blocktheme zeigt die vollständige Anatomie: theme.json, templates/, parts/ und patterns/. Bei einem Child-Theme erbt man das meiste und sieht nicht, woher es kommt.', 'dk-theme' ),
		),
		array(
			'q' => __( 'Wo ändere ich eine Farbe?', 'dk-theme' ),
			'a' => __( 'In theme.json unter settings.color.palette. Weil custom colors deaktiviert sind, wirkt die Änderung überall dort, wo der Token verwendet wird — und niemand kann daneben einen Hex-Wert setzen.', 'dk-theme' ),
		),
		array(
			'q' => __( 'Warum kann ich in dieser Sektion nichts verschieben?', 'dk-theme' ),
			'a' => __( 'Die Gruppe verwendet templateLock: contentOnly. Texte lassen sich bearbeiten, die Struktur nicht. Administratoren können die Sperre über das Blockmenü aufheben.', 'dk-theme' ),
		),
	);

	foreach ( $dk_faqs as $dk_index => $dk_faq ) :
		$dk_number = $dk_index + 1;
		?>
		<?php /* metadata.name is what the contentOnly inspector lists. Give every
		         editable block a name a human would recognise. */ ?>
		<!-- wp:details {"metadata":{"name":<?php echo wp_json_encode( sprintf( /* translators: %d: question number */ __( 'Frage %d', 'dk-theme' ), $dk_number ) ); ?>},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}}},"summary":<?php echo wp_json_encode( $dk_faq['q'] ); ?>} -->
		<details class="wp-block-details" style="margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><summary><?php echo esc_html( $dk_faq['q'] ); ?></summary>
			<!-- wp:paragraph {"metadata":{"name":<?php echo wp_json_encode( sprintf( /* translators: %d: answer number */ __( 'Antwort %d', 'dk-theme' ), $dk_number ) ); ?>},"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $dk_faq['a'] ); ?></p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->
		<?php
	endforeach;
	?>

	<?php /* This paragraph inherits contentOnly from the group above. Its text
	         is editable; its font size and colour are not, because the Styles
	         panel is hidden entirely in contentOnly mode. */ ?>
	<!-- wp:paragraph {"align":"center","metadata":{"name":"Schlusshinweis"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"fontSize":"small"} -->
	<p class="has-text-align-center has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Noch offene Fragen? Schreib uns.', 'dk-theme' ); ?></p>
	<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
