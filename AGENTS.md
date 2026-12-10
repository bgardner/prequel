# AGENTS.md

How coding agents should work with Prequel, a lightweight WordPress block theme built for custom design and AI-assisted development.

Prequel provides a foundation, not a prescribed aesthetic. Preserve the quality of its architecture, not necessarily its appearance.

## Key files and directories

All theme files are served as they exist in the directory. There is no build process or generated code.

- `templates/*.html` — Block templates that establish document structure.
- `parts/*.html` — Header and footer template parts that reference their corresponding patterns.
- `patterns/*.php` — Reusable block markup and translatable content.
- `theme.json` — Design tokens, global settings, and block and element styles.
- `style.css` — Theme metadata and CSS that cannot be appropriately expressed in `theme.json`.
- `functions.php` — Theme initialization, stylesheet registration, and removal of core block patterns.
- `readme.txt` — WordPress.org documentation, changelog, and licensing.

## Progressive discovery

Read only what the current task requires.

- **Designing or styling:** Read `theme.json` first.
- **Building templates:** Read the relevant template and its referenced patterns and template parts.
- **Creating patterns:** Review existing patterns for structural, formatting, and localization conventions.
- **Adding functionality:** Read `functions.php` and determine whether native WordPress functionality already addresses the requirement.

## Architectural decisions

- **WordPress first.** Use native blocks, patterns, templates, template parts, and Global Styles. Preserve compatibility with the Site Editor.
- **`theme.json` comes first.** Prefer native settings and styles over custom CSS. Use scoped CSS when native properties cannot express the intended behavior.
- **Design with tokens.** Reference existing color, typography, and spacing presets rather than repeating literal values. Component-level values are acceptable when appropriate. Treat `theme.json` as the source of truth.
- **Keep the architecture lightweight.** Prequel has no bundled fonts, JavaScript, frameworks, custom blocks, external dependencies, or build tools. Introduce complexity only when justified.
- **Preserve intentional normalization.** Some declarations explicitly override WordPress core defaults. Do not remove apparently redundant styles without verifying their effect.
- **Maintain editor and frontend parity.** Changes should work consistently in both environments.

## Templates and patterns

- Use semantic HTML, logical heading hierarchy, and native block layouts.
- Preserve wide and full-width alignment behavior.
- Use dynamic blocks for contextual content and pattern references for reusable compositions.
- Use inherited queries for index, archive, and search templates, with pagination and empty-state handling.
- Register patterns through PHP file headers using the `prequel/` namespace.
- Use `Inserter: no` for internal patterns and native categories for insertable patterns.
- Remove unnecessary editor-generated metadata, identifiers, custom classes, and wrapper elements.
- Keep serialized block attributes and their corresponding HTML consistent.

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
3. Establish the new design system in `theme.json` before styling individual compositions.
4. Adapt templates and patterns to the project's creative and functional requirements.
5. Update the screenshot, documentation, attribution, and this file.
6. Preserve applicable copyright notices and GPL licensing obligations.

Do not retain Prequel's default visual identity when the project calls for something different.

## Validation

Validate PHP and JSON syntax, block serialization, and compatibility with the target WordPress version. Test editor and frontend parity, responsive layouts, accessibility, and relevant dynamic content states.

Run Theme Check before preparing a WordPress.org distribution. Exclude operating system metadata and unrelated development artifacts.

Do not claim successful validation unless the relevant checks have been performed.

## Guiding principle

Make the essential decisions well. Build with native WordPress functionality, introduce complexity only when justified, and leave room for original design.
