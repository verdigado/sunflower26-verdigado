# sunflower26-verdigado

Child theme for [Sunflower 26](https://sunflower-theme.de) in the verdigado
colours. The colour values are carried over from `sunflower-verdigado`, the
child theme for Sunflower 2.2.x.

## How the colours work

Sunflower 26 builds every colour in its stylesheet from a single Sass map,
`$custom-colors`, declared `!default` in `sunflower26/sass/_variables.scss`.
This theme sets that map to the verdigado palette in `sass/_colors.scss` and
then imports the parent stylesheet, so the whole theme is recoloured from one
place. Three slots have no verdigado counterpart and were chosen rather than
taken over; they are marked in `sass/_colors.scss`.

Because the result is a full rebuild rather than a set of overrides,
`functions.php` re-registers the `sunflower-style` handle to point here instead
of enqueuing a second stylesheet on top of the parent's.

`sass/editor.scss` does the same for the block editor. `add_editor_style()` in
the parent resolves through `get_theme_file_path()`, which looks in the child
theme first, so the compiled file replaces the parent's editor stylesheet.

## Fonts

GrueneType Neue is licensed to BÜNDNIS 90/DIE GRÜNEN and must not be used here.
Sunflower 26 refers to it through the `gruenetypeneue` preset from `theme.json`,
so `theme.json` in this theme points that preset at **Sarabun** instead - the
typeface `sunflower-verdigado` used. The slug is deliberately left unchanged:
the parent stylesheet and any existing content using
`has-gruenetypeneue-font-family` keep working and simply render in Sarabun.

`sass/style.scss` additionally sets `$sunflower-load-gruenetype: false`, which
drops the `@font-face` for GrueneType Neue from the build, so the font is
neither referenced nor loadable.

Body text keeps the parent's PT Sans. `sunflower-verdigado` set Sarabun for
headings and accents only and inherited its body font, so this matches it;
PT Sans is also openly licensed. To put the whole theme on Sarabun, point the
`pt-sans` preset at it as well - note that roughly 25 places in the parent
stylesheet still hard-code `"PT Sans", sans-serif` and would not follow.

Sarabun is licensed under the SIL Open Font License. The regular face comes
from `sunflower-verdigado`, the bold face from `sunflower-landingpage`.

## Requirements

The parent theme must sit next to this one as `../sunflower26` with its
dependencies installed:

```sh
cd ../sunflower26 && npm install
```

Both the Sass compiler and the parent's sources are taken from there, so this
theme needs no `node_modules` of its own.

## Build

The compiled CSS is not in the repository. A fresh checkout has to be built
once before WordPress can use the theme:

```sh
npm run compile:all     # style.css and the editor stylesheet
npm run watch:all       # rebuild both on change
```

Individual targets:

| Command | Output |
|---|---|
| `npm run compile:css` | `style.css`, including the theme header |
| `npm run compile:editor` | `assets/css/editor-style-compiled.css` |
| `npm run lint:scss` | lints `sass/**/*.scss` |

`compile:css` runs `bin/strip-parent-header.mjs` afterwards. Sass preserves
`/*!` comments, so the parent's theme header would otherwise end up in
`style.css` below our own and leak fields we do not declare ourselves - most
importantly `Update URI`, which would point the theme updater at the Sunflower
26 update server.

## PHP

`functions.php` is the only PHP file in this theme. Install the linters once:

```sh
composer install
```

| Command | Checks |
|---|---|
| `composer lint:wpcs` | WordPress coding standards, ruleset in `phpcs.xml` |
| `composer lint:wpcs:fix` | applies the fixable findings |
| `composer lint:php` | syntax only, across all PHP files |

The theme requires PHP 8.4. Unlike the parent it has no runtime dependencies,
so `vendor/` is only needed for linting and is not shipped.

## After a parent update

The stylesheet is compiled from the parent's sources, so it does not pick up
parent changes on its own. Run `npm run compile:all` again after updating
`../sunflower26`.
