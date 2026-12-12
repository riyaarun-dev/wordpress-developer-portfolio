# MediCare Hospital — Custom WordPress Theme

A portfolio-grade custom WordPress theme concept for a modern hospital or healthcare provider. Built to demonstrate theme architecture, custom content modeling, ACF integration, accessible frontend patterns, responsive design, and a secure appointment-request workflow.

> **Project status:** Initial implementation. This repository contains source code and manual QA instructions. Do not describe the theme as production-tested until the LocalWP checklist below has been completed and recorded.

## Project goals

- Deliver a complete, responsive hospital website experience rather than a single static landing page.
- Use native WordPress theme APIs and template hierarchy.
- Model doctors and departments as structured content.
- Keep editable profile data in Advanced Custom Fields (free).
- Provide a non-emergency appointment request workflow with nonce validation and server-side sanitization.
- Keep the theme independent of page builders.

## Feature set

### Theme and frontend
- Custom theme setup, navigation locations, custom logo, featured images, HTML5 support, and image sizes.
- Responsive header, mobile navigation, footer, 404, search, page, and post templates.
- Dedicated homepage with hero, department directory, doctor directory, call-to-action, and appointment form.
- Doctor and department archive and single templates.
- Keyboard focus styles, skip link, semantic landmarks, reduced-motion support, and responsive layouts.

### Content modeling
- Doctor custom post type with archive and REST support.
- Department custom post type with archive and REST support.
- ACF field groups registered in PHP for doctor specialty, credentials, experience, clinic schedule, department introduction, and department icon.
- Theme Customizer settings for phone, address, and emergency notice.

### Appointment requests
- Form submits through WordPress admin-post.php.
- WordPress nonce verification, server-side validation, sanitization, a honeypot field, private appointment records, and an admin notification email.
- Appointment records are private and are not exposed through public queries or the REST API.

The form intentionally does not request symptoms, diagnoses, insurance information, or other medical details. It is a portfolio demonstration, not a patient-management or clinical system.

## Requirements

- WordPress 6.4+
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.4+
- Advanced Custom Fields free plugin
- LocalWP (recommended for local development)

## Installation with LocalWP

1. Create a new LocalWP site using a current WordPress and PHP version.
2. Open the site's app/public/wp-content/themes/ directory.
3. Copy the medicare-hospital-theme folder into themes/.
4. Install and activate Advanced Custom Fields.
5. In WordPress Admin, go to Appearance → Themes and activate MediCare Hospital.
6. Go to Settings → Permalinks and click Save Changes once to refresh rewrite rules.
7. Add sample entries under Doctors and Departments. Publish at least three doctors and three departments to populate the homepage sections.
8. Add featured images and complete the ACF fields for each entry.
9. Create Primary and Footer menus under Appearance → Menus, then assign their theme locations.
10. Update the hospital name, logo, phone, address, and emergency notice. Contact fields are available under Appearance → Customize → Hospital Contact Details.
11. Visit the homepage, doctor directory, department directory, and individual profiles.

## Manual QA checklist

Record the WordPress, PHP, browser, and LocalWP versions used when testing.

### Theme behavior
- [ ] Theme activates without PHP warnings or fatal errors.
- [ ] Site title, custom logo, primary menu, and footer menu render correctly.
- [ ] Mobile navigation opens, closes, and supports Escape.
- [ ] Homepage sections populate from published doctor and department posts.
- [ ] Doctor and department archives paginate correctly.
- [ ] Single doctor and department pages render ACF values and post content.
- [ ] Search, standard pages, posts, and 404 templates render correctly.
- [ ] Layout is usable at 375px, 768px, 1024px, and desktop widths.
- [ ] Keyboard navigation and visible focus styles work.

### Appointment workflow
- [ ] Valid request creates a private Appointment Request record.
- [ ] Invalid email, missing required values, invalid date, and invalid post IDs are rejected.
- [ ] Expired or missing nonce is rejected.
- [ ] Honeypot submissions do not create appointment records.
- [ ] The request confirmation message appears after redirect.
- [ ] Admin notification behavior is verified in a local mail-capture tool.
- [ ] Appointment records are not visible on the public frontend or through the REST API.

### Quality checks
- [ ] Run PHP syntax checks on all PHP files.
- [ ] Run WordPress Coding Standards (PHPCS) with WordPress rules.
- [ ] Run Theme Check or current WordPress theme review tooling.
- [ ] Check browser console for JavaScript errors.
- [ ] Test with ACF deactivated to verify graceful fallback behavior.
- [ ] Test with a persistent object cache disabled and enabled if available.

## Architecture

```
medicare-hospital-theme/
├── assets/
│   ├── css/main.css
│   └── js/main.js
├── inc/
│   ├── acf-fields.php
│   ├── customizer.php
│   ├── post-types.php
│   ├── template-functions.php
│   └── theme-setup.php
├── template-parts/
│   ├── appointment-form.php
│   ├── card-department.php
│   └── card-doctor.php
├── archive-department.php
├── archive-doctor.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── single-department.php
├── single-doctor.php
├── single.php
├── style.css
└── 404.php
```

## Engineering decisions

- **Native theme, not a page-builder export:** templates demonstrate PHP and WordPress template hierarchy.
- **Structured content:** doctors and departments are separate post types rather than hard-coded homepage cards.
- **ACF fields registered in PHP:** field definitions travel with the theme and can be version-controlled.
- **Private appointment records:** request records are not public content and are excluded from REST exposure.
- **Progressive enhancement:** core navigation and form submission work without requiring a JavaScript framework.
- **No fabricated production claims:** test results should be added only after the checklist has been run in a real WordPress installation.

## Security and privacy notes

- Form inputs are sanitized and validated on the server.
- Output is escaped at render time.
- Appointment submissions use a WordPress nonce and a honeypot field.
- Appointment records are stored as private WordPress posts.
- This demo is not a medical record system and must not collect protected health information.
- A production deployment needs a privacy notice, data-retention policy, access-control review, spam protection, HTTPS, backups, and jurisdiction-specific privacy/compliance review.
- WordPress nonces help protect against CSRF; they are not authentication, authorization, or a complete anti-spam system.

## Next engineering milestones

1. Complete LocalWP functional testing and record actual results.
2. Add PHPUnit tests for content registration and appointment validation.
3. Add PHPCS and automated theme checks to GitHub Actions.
4. Add real, licensed demo photography and screenshots from the running theme.
5. Review accessibility with keyboard testing and an automated scanner.
6. Add a release package and installation ZIP after QA passes.

## Author

**Riya Arun** — WordPress Developer

GitHub: [@riyaarun-dev](https://github.com/riyaarun-dev)

This is a self-initiated portfolio project. It is not presented as paid client work.
