# Portfolio Gutenberg Blocks

A custom WordPress plugin containing three configurable blocks designed for service-business and agency websites. This is a self-initiated portfolio demonstration.

## Blocks

### 1. Portfolio Hero

Build a responsive, conversion-focused hero section.

- Three layouts: centered, split content/image, and full-width feature.
- Editable eyebrow, heading, and supporting copy.
- Primary and secondary call-to-action buttons.
- Media Library image selection and alternative text.
- Alignment and color palette controls.
- Heading size, vertical padding, corner radius, and content width controls.
- Responsive layouts for tablet and mobile.

### 2. Portfolio Testimonial

Create a styled customer testimonial.

- Quote, author, role, and company fields.
- Optional author photo from the Media Library.
- Alternative text for the photo.
- Rating from one to five stars, with a show/hide option.
- Three layouts: elevated card, minimal quote, and featured panel.
- Background, text, and accent colors.
- Corner radius and quote font-size controls.

### 3. Portfolio FAQ

Create an FAQ section with repeatable questions.

- Add, edit, remove, and reorder FAQ items.
- Native HTML `details` and `summary` elements for keyboard-accessible disclosure behavior.
- Option to open the first item by default.
- Option to allow multiple answers to remain open.
- Plus/minus or chevron icon style.
- Background, question, answer, accent, and border colors.
- Corner radius and spacing controls.

## Technical implementation

- Block metadata is declared in separate `block.json` files using API version 3.
- PHP registers each block from its metadata directory with `register_block_type()`.
- Each block has its own editor script, keeping the plugin code separated by responsibility.
- Editor controls use WordPress-provided packages and the React-based Block Editor APIs.
- Shared front-end and editor styles are registered once and reused by all three blocks.
- The block names remain `riyaarun/hero`, `riyaarun/testimonial`, and `riyaarun/faq`.
- Deprecated save implementations are included to help Gutenberg recognize content created with the original 1.x block markup.

## Requirements

- WordPress 6.4 or later.
- PHP 7.4 or later.
- A theme that supports the Block Editor.

## Installation

1. Copy the `custom-gutenberg-blocks` folder into `wp-content/plugins/`.
2. Activate **Portfolio Gutenberg Blocks** in WordPress Admin → Plugins.
3. Edit a page or post and open the Block Inserter.
4. Search for Portfolio Hero, Portfolio Testimonial, or Portfolio FAQ.
5. Add a block and configure it in the Block sidebar.

No separate React runtime is bundled. The plugin uses WordPress-provided editor packages.

## Local testing checklist

- [ ] All three blocks appear in the inserter.
- [ ] Hero layout, image, CTA, color, spacing, and typography controls update the editor preview.
- [ ] Testimonial author details, avatar, rating, layout, and colors update the preview.
- [ ] FAQ items can be added, edited, removed, and reordered.
- [ ] FAQ disclosure behavior works on the front end.
- [ ] Content persists after saving and reopening the editor.
- [ ] Old blocks created with version 1.x do not show a block validation warning.
- [ ] Front-end output is responsive at desktop, tablet, and mobile widths.
- [ ] Browser console and LocalWP PHP logs contain no errors.

## Project transparency

This is a self-initiated demonstration project. It is not represented as paid client work. Functional claims should only be made after the corresponding tests have been completed in a local WordPress environment.
