# Riya Creative Portfolio — Custom WordPress Theme

A custom light-mode creative portfolio theme for Riya Arun, WordPress Developer. The visual direction combines editorial typography, colorful abstract project art, playful details, and a clean professional layout.

This is the source code for a personal portfolio website. It is designed to run as a WordPress theme in LocalWP and can be deployed to a WordPress host after functional testing and content review.

## Features

- Creative responsive homepage with hero, featured projects, expertise, toolkit, and contact callout.
- Project archive at /work/ and individual case-study pages.
- About and Contact page templates.
- Custom portfolio_project post type and project_type taxonomy.
- Project metadata editor for role, stack, GitHub URL, live demo URL, year, and featured status.
- One-click starter project importer for four existing GitHub portfolio projects.
- Gutenberg palette and typography through theme.json, custom block styles, and a reusable contact pattern.
- Secure contact form using admin-post.php, nonce verification, server-side validation, sanitization, honeypot, and wp_mail().
- Responsive navigation, keyboard support, reduced-motion fallback, and CSS-generated artwork placeholders.

## Starter projects

The importer creates editable project entries for:
1. MediCare Hospital — Custom WordPress Theme (development branch source).
2. Portfolio Gutenberg Blocks.
3. ACF Service Theme.
4. WooCommerce Delivery Message.

These are self-initiated portfolio demonstrations. No client names, business outcomes, performance metrics, or live deployments are invented. MediCare still requires LocalWP functional testing.

## Requirements

- WordPress 6.4+
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.4+
- LocalWP recommended

No external plugin is required for the theme or project importer.

## Install with LocalWP

1. Create a LocalWP site with WordPress 6.4+ and PHP 8.0+.
2. Open app/public/wp-content/themes/ in the site's LocalWP folder.
3. Copy riya-creative-portfolio-theme into the themes directory.
4. Activate Riya Creative Portfolio under Appearance → Themes.
5. Open Settings → Permalinks and click Save Changes once.
6. Open Portfolio Projects → Import Starter Projects and click Import Starter Projects.
7. Create an About page with slug about and select the About template.
8. Create a Contact page with slug contact and select the Contact template.
9. Assign a static homepage under Settings → Reading if desired. The front-page.php template controls the front page.
10. Create a Primary Navigation menu with Home, Work, About, and Contact and assign it to Primary Navigation.
11. Open Appearance → Customize → Portfolio Identity and enter the correct professional email, LinkedIn URL, and resume URL.
12. Add real screenshots to project entries using Featured Image. Replace CSS artwork placeholders before public launch.

## Editing projects

Go to Portfolio Projects in the dashboard:
- Project title and editor content become the case study.
- Excerpt appears on project cards.
- Featured Image becomes the project thumbnail.
- Project Details stores role, stack, repository URL, live demo URL, year, and featured status.
- Project Types organize work into Theme Development, Plugin Development, and Gutenberg Development.

## Contact form

The Contact page template includes the riya_contact_form shortcode. The form sends enquiries to the email configured in Appearance → Customize → Portfolio Identity. If none is configured, it falls back to the WordPress Administration Email Address.

For local testing, configure a mail-capture service or SMTP provider. A successful form submission depends on the site's mail transport.

## QA and release

See LOCALWP-QA.md. Static syntax checks do not replace WordPress functional testing. Before public deployment:
- Verify pages, navigation, archive, case studies, and contact workflow.
- Replace artwork placeholders with licensed project screenshots.
- Add and verify professional email, LinkedIn, and resume links.
- Run PHPCS with WordPress Coding Standards and a theme review scan.
- Test keyboard navigation, mobile layouts, and reduced motion.
- Configure HTTPS, backups, spam protection, and a privacy notice.

## Architecture

- assets/css/main.css and editor.css
- assets/js/main.js
- inc/theme-setup.php, projects.php, customizer.php, contact.php, demo-import.php, block-editor.php
- patterns/portfolio-cta.php
- template-parts/project-card.php
- front-page.php, archive-portfolio_project.php, taxonomy-project_type.php, single-portfolio_project.php
- page-about.php, page-contact.php, page.php, single.php, index.php, search.php, 404.php
- functions.php, header.php, footer.php, style.css, theme.json

## Author

Riya Arun — WordPress Developer  
GitHub: https://github.com/riyaarun-dev

Self-initiated portfolio project, not paid client work.
