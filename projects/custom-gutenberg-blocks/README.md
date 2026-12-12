# Custom Gutenberg Blocks

A demonstration plugin with three reusable blocks built with the WordPress Block Editor APIs.

## Blocks

### Portfolio Hero
A page hero section with editable heading and description, CTA label and URL, text alignment, background color, and text color.

### Portfolio Testimonial
A testimonial card with an editable quote, author, role, and rating control.

### Portfolio FAQ
An FAQ item with editable question and answer content and an option to open the native HTML disclosure element by default.

## Requirements

- WordPress 6.4 or later recommended.
- PHP 7.4 or later.
- A block-editor-compatible theme.

## Installation

1. Copy `custom-gutenberg-blocks` into `wp-content/plugins/`.
2. Activate **Portfolio Gutenberg Blocks** in WordPress Admin → Plugins.
3. Edit a page or post.
4. Search for Portfolio Hero, Portfolio Testimonial, or Portfolio FAQ in the block inserter.
5. Edit block content and settings, save, and preview the page.

## Implementation

The plugin registers its block types through `register_block_type()`. Editor assets use WordPress-provided packages (such as `wp-blocks`, `wp-element`, `wp-block-editor`, and `wp-components`) rather than shipping a second React runtime.

Block attributes store editable content and presentation settings. The editor component uses `RichText`, inspector controls, and `setAttributes()`; the save component outputs front-end markup.

## Files

- `custom-gutenberg-blocks.php` — registers scripts, styles, and block types.
- `assets/js/blocks.js` — editor controls and saved markup.
- `assets/css/blocks.css` — front-end styling.
- `assets/css/editor.css` — editor presentation.

## Testing checklist

- [ ] All three blocks appear in the inserter.
- [ ] Content persists after saving and reopening a page.
- [ ] Front-end output matches the editor content.
- [ ] Empty optional fields and long content behave correctly.
- [ ] Layout is checked at desktop, tablet, and mobile widths.
- [ ] Browser console and PHP logs contain no errors.

This is a self-initiated portfolio demonstration, not a client project.
