# ACF Service Theme

A lightweight WordPress theme for a service-business website. It demonstrates a conventional theme structure and a homepage template powered by Advanced Custom Fields.

## Features

- Theme support for title tag, featured images, custom logo, HTML5, and wide alignment.
- Primary navigation menu location.
- Dedicated front-page template with ACF hero fields and support for the homepage's regular block-editor content.
- Separate page, single-post, archive, index, and 404 templates.
- ACF-powered hero title, description, button label, button URL, and image.
- ACF JSON save/load location for version-controlled field groups.
- Escaped text and URL output.
- Responsive layout with a mobile breakpoint.

## Requirements

- WordPress 6.0 or later recommended.
- PHP 7.4 or later.
- Advanced Custom Fields (free version is sufficient for the included fields).

## Installation

1. Copy `acf-service-theme` into `wp-content/themes/`.
2. Install and activate Advanced Custom Fields.
3. Activate **Portfolio ACF Service Theme** under Appearance → Themes.
4. Create a page and set it as the static homepage under Settings → Reading.
5. Edit the homepage and complete the **Homepage Fields** group.
6. Create a navigation menu and assign it to the Primary Menu location.

## ACF JSON workflow

The theme uses the `acf/settings/save_json` and `acf/settings/load_json` filters to save and load field group definitions from the theme's `acf-json` directory. This supports version control and easier movement between development environments.

## Code map

- `functions.php` — theme setup, navigation, assets, and ACF JSON paths.
- `front-page.php` — homepage template, ACF field output, and regular page content.
- `page.php` — standard page template.
- `single.php` — single post template with post navigation and comments.
- `archive.php` — category, tag, and date archive template.
- `404.php` — not-found template with search form.
- `header.php` / `footer.php` — shared document layout.
- `index.php` — posts listing fallback.
- `acf-json/group_homepage_fields.json` — ACF field group.
- `assets/css/theme.css` — responsive styling.

## Testing checklist

- [ ] Theme activates without PHP errors.
- [ ] ACF field group appears on the static homepage.
- [ ] Hero fields render correctly when populated.
- [ ] Empty fields do not create broken buttons or empty image markup.
- [ ] Navigation works at desktop and mobile widths.
- [ ] Browser console and PHP logs contain no errors.

This is a self-initiated portfolio demonstration, not a client project.
