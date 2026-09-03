# Quick start: a page in five steps

The short version of the [editor guide](EDITOR-GUIDE.md). Follow it top to bottom once, and the rest of the site works the same way.

## 1. Create the page

1. `Seiten → Erstellen`.
2. Give it a title. The title becomes the URL, so keep it short.
3. Right sidebar, `Seite` tab, `Vorlage`: choose **Landingpage (ohne Titel)** if the page starts with a hero, otherwise leave the default.
4. `Veröffentlichen`, top right. You can keep editing afterwards.

## 2. Add sections

1. Click **+** top left.
2. On the `Blöcke` tab, scroll to **DK Blöcke**.
3. Click a section tile, for example *Hero*, *Teaser-Paar* or *Section: FAQ*. It lands at your cursor as ordinary blocks.
4. Click any text and overwrite it. Click an image and choose `Ersetzen`. Click a button and use the link field for its target.
5. To reorder or delete a section, open the list view (**≡** top left) and drag or use the three-dot menu there.

Insert the *Hero* only once per page, at the top. The AI note at the very bottom is already part of the footer and needs no insertion.

## 3. Give a section an anchor

An anchor is the name a link jumps to, the part after `#`.

1. In the list view, click the **section itself**, not a heading or paragraph inside it.
2. Right sidebar, `Block` tab, open `Erweitert`.
3. Type the name into `HTML-ANKER`: lowercase, no spaces, no `#`. Example: `kontakt`.
4. The link to it is the page URL plus `#kontakt`, for example `https://digitalkompetenz.nrw/#kontakt`.

These anchors exist already: `#kompetenz-check`, `#weiterbildungsangebote`, `#ueber-das-projekt`, `#features`, `#faq`.

## 4. Fill the header and footer menus

Menus are not edited on the page. Go to `Design → Menüs`.

1. `Erstelle ein neues Menü`, give it any name, `Menü erstellen`.
2. Add entries from the left: `Seiten` for a page, `Individuelle Links` for an anchor. For an anchor always enter the full URL, `https://digitalkompetenz.nrw/#ueber-das-projekt`, never just `#ueber-das-projekt`.
3. Under `Anzeigeorte` tick where the menu appears, then `Menü speichern`:

| Slot | Appears in |
|---|---|
| `Hauptnavigation Deutsch` | Header of German pages |
| `Hauptnavigation English` | Header of English pages |
| `Footer Deutsch` | Footer of German pages |
| `Footer English` | Footer of English pages |

One menu per slot, four menus in total. An empty slot shows nothing.

If `Individuelle Links` is missing on the left, enable it under `Ansicht anpassen` top right.

## 5. Add the English version

1. Open the German page.
2. Right sidebar, `Sprachen` panel, click the **+** next to *English*. A pencil means it already exists.
3. Copy the German blocks over (`Optionen (⋮) → Alle Blöcke kopieren` on the German page, paste on the English one) and translate in place.

Never change the language dropdown on the German page. It relabels the page, it does not translate it.

## Three rules that keep the site accessible

- One H1 per page, which is the hero headline. Sections use H2, their sub-items H3. Do not skip a level.
- Some sections contain a heading that is invisible on screen but read by screen readers. Leave it in place.
- Link and button text says where it leads. "Mehr über das Projekt" is good, "Hier klicken" is not.
