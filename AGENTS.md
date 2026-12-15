# AGENTS.md

How coding agents should work with Prequel, a lightweight WordPress block theme built for custom design and AI-assisted development.

Prequel provides a foundation, not a prescribed aesthetic. Preserve the quality of its architecture, not necessarily its appearance.

## Key files and directories

All theme files are served as they exist in the directory. There is no build process or generated code.

- `templates/*.html` — Block templates that establish document structure.
- `parts/*.html` — Header, footer, and navigation overlay template parts that reference their corresponding patterns.
- `patterns/*.php` — Reusable block markup and translatable content.
- `theme.json` — Design tokens, global settings, and block and element styles.
- `style.css` — Theme metadata and CSS that cannot be appropriately expressed in `theme.json`.
- `functions.php` — Theme initialization, stylesheet loading, and removal of core block patterns.
- `readme.txt` — WordPress.org documentation, changelog, and licensing.

## Progressive discovery

Read only what the current task requires.

- **Designing or styling:** Read `theme.json` and the Design tokens section first.
- **Building templates:** Read the relevant template and its referenced patterns and template parts.
- **Creating patterns:** Review existing patterns for structural, formatting, and localization conventions.
- **Adding functionality:** Read `functions.php` and determine whether native WordPress functionality already addresses the requirement.
- **Translating a design:** Read the Design tokens and Design handoff sections, then the Full Width template.

## Architectural decisions

- **WordPress first.** Use native blocks, patterns, templates, template parts, and Global Styles. Preserve compatibility with the Site Editor.
- **`theme.json` comes first.** Prefer native settings and styles over custom CSS. Use scoped CSS when native properties cannot express the intended behavior.
- **Design with tokens.** Reference existing color, typography, and spacing presets rather than repeating literal values. Treat `theme.json` as the source of truth. See Design tokens for naming and usage rules.
- **Keep the architecture lightweight.** Prequel has no bundled fonts, JavaScript, frameworks, custom blocks, external dependencies, or build tools. Introduce complexity only when justified.
- **Preserve intentional normalization.** Some declarations explicitly override WordPress core defaults. Do not remove apparently redundant styles without verifying their effect.
- **Maintain editor and frontend parity.** Changes should work consistently in both environments.

## Creative direction

Prequel's tokens are starting values, not limits. Establish a distinct creative direction for each project before designing individual sections, treating typography, scale, composition, density, color, imagery, and rhythm as one system.

Change token values to serve that direction. Display type may be far larger than the default `xxx-large`, spacing may be more generous, and layout widths may change. Preserve semantic naming conventions, accessibility, and native WordPress compatibility as the design evolves.

Avoid generic compositions, such as interchangeable hero sections and repetitive card grids, and decoration that does not contribute to the project's identity.

## Design tokens

`theme.json` defines the values. These rules define how to use and extend them.

### Color

- `base` — page background.
- `surface` — secondary background: cards, callouts, panels.
- `contrast` — primary text and foreground.
- `accent` — interactive elements: links, buttons, focus indicators.

Slugs name roles, not values. A dark palette swaps the values; the slugs stay the same.

Components derive secondary colors from `currentColor` (borders, rules, the inline code background) so they adapt to the surrounding color context. Prefer this to adding neutral tokens.

- Add a color role only when the existing roles and `currentColor` cannot express the need.
- Name new roles by function, not value: `muted` for secondary text, for example, not `gray`.
- Verify each new role against the backgrounds and foregrounds it will be combined with.

When a design has more than one brand color, `accent` remains the color for interactive elements. Add others as `accent-2` and `accent-3` for non-interactive emphasis, such as section backgrounds, highlights, and decorative details. Using a brand color for links or buttons means assigning it to `accent`, not adding a role.

When adapting the palette, verify sufficient contrast between foreground and background colors, including interactive elements and focus indicators. Semantic color roles do not guarantee accessible combinations. Preserve the roles while establishing values appropriate to the project.

### Typography

- `system-font` — body and headings. `monospace` — code.
- Font sizes run `xx-small` (12px) to `xxx-large` (48px). Sizes from `medium` up are fluid between the content and wide widths.
- Headings map to sizes in `styles.elements`. `xxx-large` is the display size, above `h1`. Raise its range when a design calls for larger display type.
- Prequel bundles no fonts. When a design requires them, source them from Google Fonts, convert the variable TTF to WOFF2 with fonttools, place the files in `assets/fonts/`, and register them with `fontFace` in `theme.json`.
- Do not load fonts from Google's servers or install them through the Font Library, which stores them outside the theme.
- Prefer a variable font, registered with a single `fontFace` entry per style using its weight range, such as `"fontWeight": "100 900"`. When no variable version exists, include only the weights and styles in use.
- Add a family as a new token named for its role, ending its stack with a generic family that matches it, such as `sans-serif` or `serif`.
- A single typeface is `body`. When a design requires a second, name it `display`: a role describes how the font is used, not a single element, so `display` covers headings, quotes, and other expressive text. Set `name` to the font's actual name. Remove the `system-font` token once no style uses it, and update its references.
- Use fonts whose licenses are GPL-compatible, such as the SIL Open Font License, and record them in `readme.txt`.

### Spacing

- Slugs name the maximum value in pixels: `10`, `20`, `30`, `40`, `60`, `80`, `100`.
- `10` and `20` are fixed. Larger steps scale with `clamp()`.
- New steps follow the same naming. A step between `40` and `60` is `50`.

### Layout

`contentSize` (640px) and `wideSize` (1280px) are also the minimum and maximum viewport widths for fluid typography. Change them together.

### Literal values

- Layout spacing (margins, padding, gaps between blocks) uses spacing presets.
- Component internals (button and input padding) may use literal pixel values.
- Write zero as `0`, without a unit.

### Focus

`:focus-visible`, 2px solid `accent`, offset 2px, on every interactive element.

## Templates and patterns

- Use semantic HTML, logical heading hierarchy, and native block layouts.
- Preserve wide and full-width alignment behavior.
- Use dynamic blocks for contextual content and pattern references for reusable compositions.
- Use inherited queries for index, archive, and search templates, with pagination and empty-state handling.
- Register patterns through PHP file headers using the `prequel/` namespace.
- Use `Inserter: no` for internal patterns and native categories for insertable patterns.
- Remove unnecessary editor-generated metadata, identifiers, custom classes, and wrapper elements.
- Keep serialized block attributes and their corresponding HTML consistent.
- The header and navigation overlay each contain a Navigation block. When assigning a menu, assign the same one to both.

## Design handoff

Designs created outside WordPress, such as HTML mockups, should translate directly into the theme. The mockup is the visual reference: the finished theme preserves its typography, spacing, proportions, hierarchy, and responsive behavior.

- Establish the project's tokens first, then define them in the mockup as WordPress preset custom properties: `--wp--preset--color--{slug}`, `--wp--preset--font-size--{slug}`, `--wp--preset--spacing--{slug}`, and `--wp--preset--font-family--{slug}`. Use them consistently.
- Reproduce fluid font sizes with `clamp()`, interpolating between each preset's minimum and maximum across the fluid viewport range. For `xxx-large`: `clamp(36px, calc(36px + 12 * (100vw - 640px) / 640), 48px)`. Do not substitute a preset's maximum size for its fluid behavior.
- Mockups use the same layout widths and root padding: `contentSize`, `wideSize`, and `spacing--30` at the viewport edges.
- Every element in a mockup should correspond to a core block or a composition of core blocks. Identify elements without a native equivalent before building.
- A reusable value introduced by the design becomes a token in `theme.json` before it is used in templates or patterns. Component internals may remain literal, as described in Literal values.
- Design for the available space rather than specific devices, using wrapping, intrinsic layouts, and native responsive behavior. Add custom breakpoints only when native blocks cannot produce the required behavior.
- Verify the mockup, and then the theme, at 390px, 768px, and 1440px: navigation, column stacking, image cropping, heading line breaks, and horizontal overflow. Compare the theme with the mockup at the same widths.

### Sections

Designed pages are composed of stacked sections, typically using the Full Width template.

- A section is a full-width group (`align: full`) with constrained layout, using `tagName: section` where the content forms a distinct region.
- Set the section's top margin to `0` so adjacent sections meet without a block gap. This keeps alternating backgrounds continuous.
- Apply vertical padding with spacing presets. `80` is the default; use `100` for hero or emphasis sections and `60` for compact ones.
- Use `surface` for secondary section backgrounds. When a section uses another background color, verify that nested links, buttons, and focus indicators remain legible, and adjust them on the section rather than on individual blocks.
- Content within a section uses the content width by default. Use `align: wide` for grids, columns, and media that extend beyond it.
- The Full Width template omits the page title. The first section is responsible for the page's `h1`.
- Build repeatable sections as insertable patterns in the appropriate native category.

### Pages

- Keep page content editable in the block editor. Designed pages use the Full Width template, and their content lives in the page, never hardcoded into shared templates.
- Provide each designed page's content as a pattern, so the page can be recreated from the theme. Create the page from that pattern rather than building its content only in the database.
- For a designed homepage, create a page with the Full Width template and set it as the homepage in Reading settings. If the site has a blog, create a posts page and assign it there as well.
- Do not add `front-page.html` unless the project requires a dedicated front-page template.
- When the site cannot be configured directly, document the pages, template assignments, and Reading settings needed to reproduce the design.

## Coding conventions

Follow WordPress coding standards and the conventions established in the existing source files.

- Use tabs for indentation in PHP, HTML, CSS, and JSON.
- Use conventional multiline JSON formatting in `theme.json` and compact serialized block attributes.
- Indent nested block markup to reflect its structural hierarchy.
- Align embedded PHP with surrounding markup.
- Prefix PHP functions with `prequel_`.
- Translate theme-authored user-visible strings using the `prequel` text domain.
- Escape output according to context. Use `serialize_block_attributes()` for dynamically generated block attributes.
- Include translator comments for strings containing placeholders.
- Soft-wrap Markdown prose and include trailing newlines in source files.

Do not reformat unrelated code. Comments should explain why a decision was made rather than restate what the code does.

## Adapting Prequel

Prequel is designed to become an independent theme, not a required parent theme.

When creating a new theme from Prequel:

1. Rename the theme directory and update the metadata in `style.css`.
2. Replace the text domain, PHP function prefixes, stylesheet handle, pattern namespace, and corresponding references.
3. Establish the new design system in `theme.json` and update the Design tokens section to match, before styling individual compositions.
4. Adapt templates and patterns to the project's creative and functional requirements.
5. Update the screenshot, documentation, attribution, and this file. Replace the footer's Prequel credit with project-appropriate content.
6. Preserve applicable copyright notices and GPL licensing obligations.

Do not retain Prequel's default visual identity when the project calls for something different.

## Validation

Validate PHP and JSON syntax, block serialization, and compatibility with the target WordPress version. Test editor and frontend parity, responsive layouts, accessibility, and relevant dynamic content states.

Run Theme Check before preparing a WordPress.org distribution. Exclude operating system metadata and unrelated development artifacts.

Do not claim successful validation unless the relevant checks have been performed.

## Guiding principle

Make the essential decisions well. Build with native WordPress functionality, introduce complexity only when justified, and leave room for original design.
