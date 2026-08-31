# Editing the Digitalkompetenz.nrw landing page

Everything an editor needs: which parts of the page you can change yourself, how the two language versions relate, and the handful of rules that keep the design and the accessibility intact.

WordPress menu labels are quoted in German, as they appear on screen.

**Contents**

1. [What you can change](#what-you-can-change)
2. [Building a page from sections](#building-a-page-from-sections)
3. [The two languages](#the-two-languages)
4. [The header](#the-header)
5. [Anchor links](#anchor-links)
6. [The footer](#the-footer)
7. [Buttons and links](#buttons-and-links)
8. [Images](#images)
9. [Accessibility rules](#accessibility-rules)
10. [Leave these alone](#leave-these-alone)
11. [When you need the developer](#when-you-need-the-developer)

---

## What you can change

The theme is built so that content is yours and design is fixed. Nothing marked *editor* below requires a developer.

| Thing | Where | Who |
|---|---|---|
| All text on a page | Page editor | editor |
| Which sections a page has, and in what order | Page editor | editor |
| Header and footer link lists | `Design → Menüs` | editor |
| Social media links | `Design → Editor → Vorlagen → Allgemein` | editor |
| The Digitalkompetenz.nrw logo | Click the logo in the editor | editor |
| Partner and funder logos | Click the image → `Ersetzen` | editor |
| Button destinations | Select the button → link field | editor |
| Anchor targets on a section | Block sidebar → `Erweitert` | editor |
| Colours, spacing, fonts, section design | Theme files | developer |
| New kinds of section | Theme files | developer |
| Hero and audience-tab background photography | Theme files | developer |

> **The one rule worth remembering**
>
> If something looks like design — a colour, a spacing, a shape — it lives in the theme on purpose. If it looks like content — a word, a link, an image, a logo — it is yours to change.

---

## Building a page from sections

The page is assembled from ready-made sections. You insert them, fill them in, and reorder them; the design comes with them.

1. **Create the page.** `Seiten → Erstellen`. In the right sidebar under `Vorlage` choose **Landingpage (ohne Titel)** — that template omits the page title, which a landing page does not want.
2. **Open the inserter.** The **+** button, top left. Stay on the `Blöcke` tab and scroll to the category `DK Blöcke`.
3. **Insert a section.** Click a tile — for example *Hero* or *Teaser-Paar*. It expands into ordinary editable blocks: headings, paragraphs, images, buttons.
4. **Fill it in.** Click any text and type. Everything that came with the section is placeholder copy.
5. **Reorder or remove.** Use the list view — the **≡** icon, top left. Dragging in the list is far more reliable than dragging in the page.

### The sections available to you

All thirteen appear under `DK Blöcke` in the inserter, and again under the `Vorlagen` tab in the category `DK Sektionen` — same sections, two ways in.

- Hero
- Drei Schritte
- Zielgruppen (Pill-Toggle)
- Teaser-Paar
- Über das Projekt + Förderer
- DigitalCheck.nrw Hinweis
- Logowall — Initiative von
- Weitere Projektpartner
- CTA-Banner
- Section: Features
- Section: Medien und Text
- Section: FAQ (gesperrte Struktur)
- Kennzeichnung KI-generierter Inhalte

> **Two of them behave differently**
>
> **Section: FAQ** is deliberately locked: you can edit the questions and answers, but not move or delete the parts around them. That is intentional — it keeps the accordion working.
>
> **Kennzeichnung KI-generierter Inhalte** is already part of the footer on every page. You do not need to insert it.

### Adding a logo card

The logo wall grows and shrinks on its own. To add a partner, select an existing card and press `⌘⇧D` (duplicate), then replace the image. Or insert the **Logo-Karte** block from `DK Blöcke`. Three, four or five cards all lay out correctly.

---

## The two languages

German and English are two separate pages that WordPress knows belong together. There is no "switch to English and edit" mode — and this is where mistakes happen.

> **Do not do this**
>
> In the page sidebar, the `Sprachen` panel has a language dropdown. That dropdown says *which language this page is written in*. It does **not** translate anything.
>
> If you switch it from Deutsch to English on the German page, you have not created an English version — you have relabelled the German page as English, and the German version is gone from the site.

### To edit the English version

1. **Open the German page.**
2. **Find the `Sprachen` panel** in the right sidebar. Next to *English* there is either a pencil (the translation exists — click to open it) or a **+** (it does not exist yet — click to create it).
3. **Edit the English page like any other page.** Changes there never affect the German page, and the other way round.

### What is shared, what is not

| | |
|---|---|
| **Per language** | All page text, the header menu, the footer menu, the social links, page titles and URLs |
| **Shared** | The logo, the design (colours, fonts, spacing), and the sections themselves |
| **Automatic** | The language switcher in the header, the `/en/` URLs, and the language markers search engines read — nothing to maintain |

### Starting an English page quickly

Open the German page, use `Optionen (⋮) → Alle Blöcke kopieren`, then paste into the empty English page and translate the text in place. You keep the exact structure and only replace words.

---

## The header

Three parts, each maintained in a different place.

| | |
|---|---|
| **Logo** | Click the logo in the editor and replace the image. One upload changes the header, the footer, and both languages at once. |
| **Navigation** | Maintained under `Design → Menüs`, not in the page. See below. |
| **Language switcher** | Automatic. It appears as soon as two languages exist and needs no maintenance. |

### The menus

Block themes hide the classic menu screen by default; this theme brings it back. Go to `Design → Menüs`. There are four slots under `Anzeigeorte`:

| Slot | Shows up in |
|---|---|
| `Hauptnavigation Deutsch` | Header, German pages |
| `Hauptnavigation English` | Header, English pages |
| `Footer Deutsch` | Footer, German pages |
| `Footer English` | Footer, English pages |

Create a menu, add entries, then tick the slot it should fill. The menu *name* does not matter — only the slot assignment does. An unassigned slot simply shows nothing.

> **Adding a menu entry that jumps to a section**
>
> Use `Individuelle Links` in the left panel. Enter the **full** URL including the anchor, for example `https://digitalkompetenz.nrw/#ueber-das-projekt` — not just `#ueber-das-projekt`, which only works while you are already on the front page.
>
> If you cannot see the `Individuelle Links` panel, enable it under `Ansicht anpassen`, top right.

On mobile the navigation collapses into a hamburger button. That behaviour is built in and needs no configuration.

---

## Anchor links

An anchor is a name given to a section so a link can jump straight to it.

### Anchors that already exist

| Anchor | Points at |
|---|---|
| `#kompetenz-check` | The first card of the *Teaser-Paar* section |
| `#weiterbildungsangebote` | The second card of the *Teaser-Paar* section |
| `#ueber-das-projekt` | The *Über das Projekt + Förderer* section |
| `#features` | The *Section: Features* section, if the page uses it |
| `#faq` | The *Section: FAQ* section, if the page uses it |

### Giving a section its own anchor

1. **Select the section itself**, not the text inside it. Use the list view (**≡**) and click the section there — clicking in the page usually selects an inner block, and the anchor would land on the wrong element.
2. **Right sidebar → `Block` tab → scroll to `Erweitert`** and open it.
3. **Type a name into `HTML-ANKER`** — lowercase, no spaces, no `#`. For example `kontaktbereich`.
4. **Link to it** as `https://digitalkompetenz.nrw/#kontaktbereich`.

The sticky header is accounted for: a jump always lands with the section heading below the header, never hidden behind it.

> **Exception**
>
> The FAQ and Features sections are locked, so the `Erweitert` panel is not offered there. They already carry `#faq` and `#features` — use those.

---

## The footer

Three parts, three places — and the social icons are per language.

| | |
|---|---|
| **Logo** | The same site logo as the header. Change it once, it changes everywhere. |
| **Kontakt, Impressum, Datenschutz, Barrierefreiheit** | `Design → Menüs` → the `Footer Deutsch` and `Footer English` slots |
| **Social icons** | `Design → Editor → Vorlagen → Allgemein` |

### Changing the social links

1. **Go to `Design → Editor`**, then `Vorlagen` in the sidebar.
2. **Under `Alle Template-Teile`, open `Allgemein`.** You will find **Social-Media-Links** (German) and **Social-Media-Links (English)**. They are independent — editing one does not touch the other.
3. **Click an icon** and set its URL in the sidebar.
4. **Add a network** with the **+** at the end of the icon row. About fifty networks are available with ready-made icons, including YouTube, X, Bluesky, Mastodon and Threads.

> **Good to know**
>
> Facebook, Instagram and LinkedIn use the icons from the project's own design. Any other network you add uses WordPress's standard icon, which will look slightly different. If a network is going to stay, ask the developer to supply the matching icon.

---

## Buttons and links

Every button on the page is an ordinary link you can repoint. Select the button, then use the link field in the toolbar or the sidebar.

| Button | Appears in | Destination |
|---|---|---|
| Kompetenz-Check starten | Hero, Teaser, CTA-Banner | the Kompetenz-Check tool |
| Zum Weiterbildungskatalog / Angebote entdecken | Hero, Teaser, CTA-Banner | the Weiterbildungskatalog |
| Zum DigitalCheck | DigitalCheck.nrw Hinweis | digitalcheck.nrw |
| Mehr über das Projekt | Über das Projekt + Förderer | still to be decided |

The same destination is used in all three places on purpose — the three buttons are the same call to action at different points on the page. If a destination changes, remember to change it in all three.

> **Avoid**
>
> A button that links to the section it already sits in does nothing when clicked. If you point a button at an anchor, make sure that anchor is somewhere else on the page.

---

## Images

Click any image, choose `Ersetzen`, upload. Two things to get right.

### Formats

JPG, PNG, WebP and GIF upload normally. **SVG does not** — WordPress blocks it because an SVG file can contain program code. Export a PNG instead; for a logo, keep the transparent background.

### Size

Upload at roughly **twice** the size the image appears on screen, so it stays sharp on high-resolution displays. A logo shown 210 pixels wide wants a file about 420–560 pixels wide. Bigger than that only slows the page down.

### Alt text is not optional

Every image needs a description in the `Alternativtext` field. This is a legal requirement for this site, not a nicety.

- Describe what is *on* the image, briefly: *"Roboter-Maskottchen mit einem Tablet"*.
- For a logo, the organisation's name is enough: *"Logo Universität Bonn"*.
- Leave it **empty** only when the image is purely decorative and says nothing the text does not already say.
- Do not write "Bild von …" — screen readers already announce that it is an image.

---

## Accessibility rules

The site has to meet BITV 2.0. The theme handles the technical side; these four are yours.

### 1. Do not skip heading levels

Headings form an outline: one **H1** per page (the hero), **H2** for sections, **H3** beneath those. Do not jump from H1 to H3, and do not pick a heading level because of its size — use the `Typografie` settings if you want different sizing.

### 2. Do not delete the invisible headings

*Drei Schritte*, *Zielgruppen* and *Teaser-Paar* each contain a heading that is invisible on screen but read aloud by screen readers. In the list view it looks like an empty heading. It is not empty — leave it in place. You may reword it.

### 3. Write link text that stands alone

"Mehr über das Projekt" is good. "Hier klicken" and "Mehr" are not — people using screen readers often jump from link to link without the surrounding sentence.

### 4. The accent colours are not for text

The colour palette contains brand accents — cyan, green, yellow, red, pink, grey. They are meant for graphic elements. Used as text colour, several of them do not have enough contrast to be legible and would fail an audit.

For text, stay with the defaults: dark grey on white, blue for links, white on the dark banners.

---

## Leave these alone

Nothing here is locked, which is exactly why it is worth naming.

| | |
|---|---|
| **Stile** | `Design → Editor → Stile` changes colours, fonts and spacing for the entire site at once. That is the design, and it belongs in the theme. |
| **Header and Footer template parts** | Editing them here overrides the theme's version, and later design updates will no longer reach your site. The one exception is **Social-Media-Links**, which is meant to be edited. |
| **Templates** | `Design → Editor → Templates` controls the page framework. Choose a template on the page instead. |
| **The language dropdown** | Covered above — it relabels a page, it does not translate it. |

---

## When you need the developer

These cannot be done from the admin interface, and are quick to hand over.

- A new kind of section, or a change to how an existing one is laid out
- Colours, fonts, spacing — anything in the design system
- The hero photography and the audience-tab backgrounds, which are part of the design rather than content
- An icon for a social network beyond Facebook, Instagram and LinkedIn
- Wording of the few phrases the theme supplies itself — "Folge uns auf", "Einzelne Abbildungen sind KI-generiert.", the menu button labels
- Anything that should look different on mobile than it does now

Each of those ships as a new version of the theme, which is uploaded once under `Design → Themes → Theme hochladen`. Your content, menus and social links are untouched by a theme update.
