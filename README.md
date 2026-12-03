# sunflower26-verdigado

Child theme for [Sunflower 26](https://sunflower-theme.de) with fonts and
colours of verdigado eG.

## How the colours work

Sunflower 26 builds every colour in its stylesheet from a single Sass map,
`$custom-colors`, declared `!default` in `sunflower26/sass/_variables.scss`.
This theme sets that map to the verdigado palette in `sass/_colors.scss` and
then imports the parent stylesheet, so the whole theme is recoloured from one
place.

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

Sarabun is licensed under the SIL Open Font License.

## Header images

The header carries two verdigado marks instead of the parent's text brand and
Sunflower logo:

| Slot | File | Shown as |
|---|---|---|
| Brand, far left | `assets/img/claim-logo.png` | the wordmark "verdigado! IT_with_attitude" |
| Logo, in the menu bar | `assets/img/verdigado_logo_square.svg` | the "V" |

Both are placed by `template-parts/header-standard.php`, a copy of the
parent's template. Only two spots differ from it: the brand anchor prints
`sunflower26_verdigado_print_claim()` in place of the two `bloginfo()` lines,
and the logo slot prints `sunflower26_verdigado_print_logo()` ahead of the
parent's Customizer and Sunflower fallbacks. **After a parent release, diff
this file against the parent's and carry over anything else that changed.**

The logo is shipped with the theme rather than read from the Customizer, so a
site needs no upload to look right. The wordmark is
`Bild_Logo_verdigado.png` from verdigado.com, cropped from 1875x1250 to the
980x289 the glyphs occupy - 96 per cent of the original file was `#f2f2f2`
canvas. That flat background is keyed to transparent, so the mark also sits
on the dark colour scheme; anti-aliased edges keep their blend towards the
grey and can show a hairline there.

The footer corner, bottom right, shows `assets/img/logo-short.png` - the
"verdigado!" wordmark from verdigado.com, 1013x243 with transparency - where
the parent puts the logo of BÜNDNIS 90/DIE GRÜNEN. It is placed by
`footer.php`, again a copy of the parent's: the only change is that the logo
slot prints `sunflower26_verdigado_print_footer_logo()` ahead of the parent's
Customizer and Grünen fallbacks. **Diff it after a parent release as well.**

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

## Continuous integration

Both workflows check the parent theme out next to this one as `sunflower26`,
because `sass/style.scss` reaches it through `../../sunflower26/sass/style`.
The directory name is part of that path and must not change.

| Workflow | Trigger | Does |
|---|---|---|
| `build-test.yml` | push and PR on `main`, manual | lint, build, PHPCS |
| `build-deploy.yml` | published release | the same, then attaches the ZIP to the release and rsyncs it to the update server |

Both build against the parent's `main` branch, which is where releases of
Sunflower 26 are cut from. Picking the newest tag instead would be wrong: the
repository maintains the 2.2.x predecessor from the same tag namespace, and
GitHub's "latest release" goes by tag date, so it can point at a 2.2.x patch.

The parent's own version number never reaches the built artifact - the theme
header comes from `sass/style.scss` here, and the parent's is stripped - so
this only affects the CSS rules themselves. What it does mean is that a release
carries whatever was on `main` at build time, including commits not yet
released upstream. Every run therefore records the parent revision it used in
its job summary. `build-test.yml` takes an optional `parent_ref` input to build
against a tag or another branch instead.

Both workflows fail if `GrueneTypeNeue` shows up in the compiled CSS.

## Updates

The theme header declares

```
Update URI: https://sunflower-theme.de/updateserver/sunflower26-verdigado/
```

`functions/update.php` registers an update handler for the theme's own slug
and posts the installed version to the URI above, mirroring the parent's own
`functions/update.php` - every Sunflower theme on the update server carries
its own handler, the parent's answers for `sunflower26` only. Because the
handler lives in the child, it only runs while this theme is active; an
installed-but-inactive theme gets no update offers, the same behaviour as the
other Sunflower child themes.

The release workflow puts the ZIP and `version.txt` into
`/var/www/updateserver/sunflower26-verdigado/` for the server to answer from.
That directory needs its own `index.php` like the other slugs have; the theme
side is in place, the server side is configured outside this repository.

## After a parent update

The stylesheet is compiled from the parent's sources, so a local build does not
pick up parent changes on its own. Update `../sunflower26` and run
`npm run compile:all` again. CI always takes the parent's latest release, so a
new release of this theme picks it up by itself.

Three things do not follow a parent release on their own and are worth a look
when one lands:

- `template-parts/header-standard.php` and `footer.php`, copies of the
  parent's, see above.
- `functions/block-patterns.php`, which lists the hex values the patterns
  hard-code. A pattern that introduces a new one keeps its Sunflower colour
  until the value is added there.
- `sass/_no-skew.scss`, which cancels the shear on highlighted words in
  headings. It relies on the parent's own selector; if that changes, the
  override stops matching and the shear comes back.
