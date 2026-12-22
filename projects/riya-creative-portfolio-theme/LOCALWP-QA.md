# LocalWP QA Checklist

Record actual results. Do not mark a check as passed until it has been tested.

## Environment
- WordPress version:
- PHP version:
- Database version:
- Browser and version:
- LocalWP version:

## Installation
- [ ] Theme appears in Appearance → Themes.
- [ ] Theme activates without PHP warnings or fatal errors.
- [ ] Site title, logo fallback, navigation, and footer render.
- [ ] Saving permalinks creates working /work/ routes.
- [ ] About and Contact templates are selectable.

## Starter content and projects
- [ ] Import Starter Projects is accessible to administrators only.
- [ ] Import creates four project posts and taxonomy terms.
- [ ] Re-running importer skips existing slugs without duplicates.
- [ ] Project metadata saves correctly.
- [ ] Featured projects populate the homepage.
- [ ] Project archive, taxonomy links, and pagination work.
- [ ] Single project pages show case study content and configured external links only.
- [ ] Featured images render with correct crop and alt text.

## Gutenberg
- [ ] Theme palette and typography appear in the editor.
- [ ] Wide alignment and responsive embeds work.
- [ ] Soft portfolio card style appears for Group blocks.
- [ ] Arrow button style appears for Button blocks.
- [ ] Portfolio CTA pattern appears in the inserter.
- [ ] Editor content styling is consistent with the frontend.

## Contact workflow
- [ ] Contact form renders from the Contact page template.
- [ ] Valid submission sends to the configured recipient.
- [ ] Invalid email and missing required fields are rejected.
- [ ] Missing or expired nonce is rejected.
- [ ] Honeypot submissions do not send an email.
- [ ] Success and error feedback appears after redirect.
- [ ] Mail delivery is verified with local mail capture or SMTP.
- [ ] Contact details are not exposed publicly.

## Responsive and accessibility
- [ ] Layout works at 360px, 390px, 768px, 1024px, and desktop widths.
- [ ] Mobile menu opens, closes, and supports Escape.
- [ ] Keyboard focus is visible on links, buttons, and form controls.
- [ ] Skip link moves to main content.
- [ ] Reduced-motion preference disables reveal animation.
- [ ] Color contrast is checked.
- [ ] No horizontal overflow appears.

## Code quality and release
- [ ] Run php -l against every PHP file.
- [ ] Run node --check assets/js/main.js.
- [ ] Run PHPCS with WordPress Coding Standards.
- [ ] Run Theme Check or equivalent.
- [ ] Check browser console and LocalWP PHP logs.
- [ ] Replace artwork placeholders with licensed screenshots.
- [ ] Confirm GitHub links and project descriptions.
- [ ] Add professional email, LinkedIn, and resume link.
- [ ] Add privacy notice and configure HTTPS before deployment.
