# WordPress Developer Portfolio

Self-initiated WordPress demonstration projects by **Riya Arun**. This repository demonstrates custom Gutenberg block development, a custom theme integrated with Advanced Custom Fields (ACF), and a WooCommerce extension.

> **Project transparency:** These are personal portfolio demonstrations, not paid client projects or work attributed to a previous employer. The code should be installed and tested locally before being described as production-ready.

## Featured projects

| Project | What it demonstrates | Technologies |
|---|---|---|
| [Custom Gutenberg Blocks](projects/custom-gutenberg-blocks/) | Reusable Hero, Testimonial, and FAQ blocks with editable attributes and inspector controls | WordPress, PHP, Gutenberg, JavaScript |
| [ACF Service Theme](projects/acf-service-theme/) | A custom service-business theme, ACF-powered homepage fields, theme templates, and responsive styling | WordPress, PHP, ACF, CSS |
| [WooCommerce Delivery Message](projects/woocommerce-delivery-message/) | A WooCommerce settings page, product-page hook, sanitization, escaping, and conditional asset loading | WordPress, PHP, WooCommerce |

## Install and test with LocalWP

See **[LOCALWP-TESTING.md](LOCALWP-TESTING.md)** for step-by-step instructions.

The repository contains three project folders under `projects/`. When installing locally, copy each project folder into the matching WordPress directory:

- `projects/custom-gutenberg-blocks/` → `wp-content/plugins/custom-gutenberg-blocks/`
- `projects/woocommerce-delivery-message/` → `wp-content/plugins/woocommerce-delivery-message/`
- `projects/acf-service-theme/` → `wp-content/themes/acf-service-theme/`

Required plugins:
- Advanced Custom Fields (free) for the theme's editable homepage fields.
- WooCommerce for the delivery-message extension.

## Engineering focus

- WordPress hooks, filters, and core APIs
- Custom Gutenberg blocks and editor controls
- Custom theme templates and ACF JSON synchronization
- WooCommerce extension points and Settings API
- PHP, JavaScript, HTML, CSS, and responsive design
- Git and GitHub

## Automated checks

GitHub Actions runs basic PHP syntax, JavaScript syntax, and ACF JSON validation checks on pushes and pull requests. Passing these checks does not replace functional testing inside WordPress.

## Contact

- GitHub: [riyaarun-dev](https://github.com/riyaarun-dev)
- Email: [Add your professional email]
- LinkedIn: [Add your LinkedIn profile URL]

## About

WordPress Developer with 5+ years of experience, focusing on custom WordPress development, Gutenberg, themes, plugins, Elementor, WooCommerce, and ACF.

Only include experience, tools, workflows, and results that you can personally demonstrate and explain in an interview.
