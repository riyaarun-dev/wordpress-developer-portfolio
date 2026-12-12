# WordPress Developer Portfolio

Self-initiated WordPress demonstration projects by **Riya Arun**. This repository demonstrates custom Gutenberg block development, a custom theme integrated with Advanced Custom Fields (ACF), and a WooCommerce extension.

> **Project transparency:** These are personal portfolio demonstrations, not paid client projects or work attributed to a previous employer. Features should only be described as tested after they have been verified in LocalWP.

## Featured projects

| Project | What it demonstrates | Technologies |
|---|---|---|
| [Custom Gutenberg Blocks](projects/custom-gutenberg-blocks/) | Three configurable blocks: responsive Hero, Testimonial, and repeatable FAQ accordion. Uses block metadata, editor controls, Media Library integration, and responsive styles. | WordPress, PHP, Gutenberg, React-based editor APIs, JavaScript, CSS |
| [ACF Service Theme](projects/acf-service-theme/) | Custom service-business theme, ACF-powered homepage fields, ACF JSON synchronization, and page/post/archive templates. | WordPress, PHP, ACF, CSS |
| [WooCommerce Delivery Message](projects/woocommerce-delivery-message/) | WooCommerce settings screen, product-page hook, sanitization, escaping, and conditional stylesheet loading. | WordPress, PHP, WooCommerce |

## Install and test with LocalWP

See **[LOCALWP-TESTING.md](LOCALWP-TESTING.md)** for step-by-step setup and manual QA checklists.

The three projects are located under `projects/`:

- `projects/custom-gutenberg-blocks/` → `wp-content/plugins/custom-gutenberg-blocks/`
- `projects/woocommerce-delivery-message/` → `wp-content/plugins/woocommerce-delivery-message/`
- `projects/acf-service-theme/` → `wp-content/themes/acf-service-theme/`

Required plugins:
- Advanced Custom Fields (free) for editable homepage fields in the theme.
- WooCommerce for the delivery-message extension.

## Engineering focus

- WordPress core APIs, hooks, and filters
- Custom Gutenberg blocks and block metadata
- Custom theme templates and ACF JSON synchronization
- WooCommerce extension points and Settings API
- PHP, JavaScript, HTML, CSS, and responsive design
- Git, GitHub, and automated syntax checks

## Automated checks

GitHub Actions checks PHP syntax, JavaScript syntax for all custom blocks, and JSON validity for block metadata and ACF field groups. Passing these checks does not replace functional testing inside WordPress.

## Contact

- GitHub: [riyaarun-dev](https://github.com/riyaarun-dev)
- Email: [Add your professional email]
- LinkedIn: [Add your LinkedIn profile URL]

## About

WordPress Developer with 5+ years of experience, focusing on custom WordPress development, Gutenberg, themes, plugins, Elementor, WooCommerce, and ACF.

Only include experience, tools, workflows, and results that you can personally demonstrate and explain in an interview.
