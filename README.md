# WordPress Developer Portfolio

Self-initiated WordPress demonstration projects by **Riya Arun**. This repository demonstrates custom Gutenberg block development, custom theme engineering, Advanced Custom Fields (ACF), and WooCommerce extension development.

> **Project transparency:** These are personal portfolio demonstrations, not paid client projects or work attributed to a previous employer. Features should only be described as tested after they have been verified in LocalWP.

## Featured projects

| Project | What it demonstrates | Technologies |
|---|---|---|
| [MediCare Hospital Theme](projects/medicare-hospital-theme/) | Flagship multipage hospital theme with custom post types for doctors and departments, ACF field groups, responsive templates, and a private appointment-request workflow. | WordPress, PHP, ACF, JavaScript, CSS |
| [Custom Gutenberg Blocks](projects/custom-gutenberg-blocks/) | Three configurable blocks: responsive Hero, Testimonial, and repeatable FAQ accordion. Uses block metadata, editor controls, Media Library integration, and responsive styles. | WordPress, PHP, Gutenberg, React-based editor APIs, JavaScript, CSS |
| [ACF Service Theme](projects/acf-service-theme/) | Custom service-business theme, ACF-powered homepage fields, ACF JSON synchronization, and page/post/archive templates. | WordPress, PHP, ACF, CSS |
| [WooCommerce Delivery Message](projects/woocommerce-delivery-message/) | WooCommerce settings screen, product-page hook, sanitization, escaping, and conditional stylesheet loading. | WordPress, PHP, WooCommerce |

## Install and test with LocalWP

Each project includes its own setup notes and QA checklist. For the existing projects, see **[LOCALWP-TESTING.md](LOCALWP-TESTING.md)**. For the flagship hospital theme, see **[MediCare Hospital README](projects/medicare-hospital-theme/README.md)**.

The projects are located under projects/:

- projects/medicare-hospital-theme/ → wp-content/themes/medicare-hospital-theme/
- projects/custom-gutenberg-blocks/ → wp-content/plugins/custom-gutenberg-blocks/
- projects/woocommerce-delivery-message/ → wp-content/plugins/woocommerce-delivery-message/
- projects/acf-service-theme/ → wp-content/themes/acf-service-theme/

Required plugins:
- Advanced Custom Fields (free) for editable fields in the MediCare and ACF service themes.
- WooCommerce for the WooCommerce delivery-message extension.

## Engineering focus

- WordPress core APIs, hooks, filters, and template hierarchy
- Custom Gutenberg blocks and block metadata
- Custom post types and structured content modeling
- ACF field groups registered and version-controlled in PHP
- WooCommerce extension points and Settings API
- Form validation, nonce verification, sanitization, and output escaping
- PHP, JavaScript, HTML, CSS, responsive design, and accessibility
- Git, GitHub, and automated syntax checks

## Automated checks

GitHub Actions checks PHP syntax and JavaScript syntax for the MediCare theme. Existing project checks cover PHP/JavaScript syntax and JSON validity for block metadata and ACF field groups. Passing static checks does not replace functional testing inside WordPress.

## Contact

- GitHub: [riyaarun-dev](https://github.com/riyaarun-dev)
- Email: [Add your professional email]
- LinkedIn: [Add your LinkedIn profile URL]

## About

WordPress Developer with 5+ years of experience, focusing on custom WordPress development, Gutenberg, themes, plugins, Elementor, WooCommerce, and ACF.

Only include experience, tools, workflows, and results that you can personally demonstrate and explain in an interview.
