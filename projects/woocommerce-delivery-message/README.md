# WooCommerce Delivery Message

A small WooCommerce extension that lets a store administrator configure a delivery message and displays it on single product pages.

## Features

- Adds a **WooCommerce → Delivery Message** settings page.
- Stores the message using the WordPress Settings API.
- Sanitizes the saved value with `sanitize_text_field`.
- Displays the message through the `woocommerce_single_product_summary` action.
- Escapes displayed text.
- Loads the front-end stylesheet only on single product pages.

## Requirements

- WordPress 6.0 or later recommended.
- PHP 7.4 or later.
- WooCommerce installed and active.

## Installation

1. Copy `woocommerce-delivery-message` into `wp-content/plugins/`.
2. Activate **Portfolio WooCommerce Delivery Message**.
3. Open WooCommerce → Delivery Message.
4. Enter the message and save changes.
5. Open a product page to see the delivery message.

## Implementation

The plugin extends the product page through a WooCommerce action hook rather than editing WooCommerce template files. The setting is registered with a sanitization callback, and the output is escaped at render time.

## Testing checklist

- [ ] Plugin activates when WooCommerce is active.
- [ ] Settings page appears for users with WooCommerce management capability.
- [ ] Saved message persists after reload.
- [ ] Empty message is not rendered.
- [ ] Message appears on a single product page only.
- [ ] Front-end styling is checked on mobile and desktop.
- [ ] Browser console and PHP logs contain no errors.

This is a self-initiated portfolio demonstration, not a client project.
