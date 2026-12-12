# LocalWP Installation and Manual QA

This guide explains how to install and test the three portfolio projects locally. The code has not been functionally verified in your LocalWP environment yet; record the actual results as you complete the checklist.

## 1. Create a clean LocalWP site

1. Open LocalWP and select **Create a new site**.
2. Name it `riyaarun-portfolio`.
3. Choose the Preferred environment, or use PHP 8.2 if selecting a custom environment.
4. Complete WordPress setup and open WP Admin.
5. Keep this site dedicated to portfolio testing. Do not use a production or former-employer site.

## 2. Download the repository

1. Open the GitHub repository.
2. Select **Code → Download ZIP**.
3. Extract the ZIP on your computer.
4. Open the extracted `wordpress-developer-portfolio` folder.
5. Inside it, open `projects`.

## 3. Install the custom Gutenberg plugin

Copy:

`projects/custom-gutenberg-blocks`

to:

`<LocalWP site>/app/public/wp-content/plugins/custom-gutenberg-blocks`

Then:

1. Open WP Admin → Plugins.
2. Activate **Portfolio Gutenberg Blocks**.
3. Create a new page and open the Block Inserter.
4. Search for **Portfolio Hero**, **Portfolio Testimonial**, and **Portfolio FAQ**.
5. Add each block, edit its content and settings, save the page, and preview it.

### Gutenberg acceptance checklist

- [ ] All three blocks appear in the Block Inserter.
- [ ] Hero heading and description can be edited.
- [ ] Hero button text and URL can be changed in the block settings.
- [ ] Hero alignment and color settings update the preview.
- [ ] Testimonial quote, author, role, and rating can be changed.
- [ ] FAQ question and answer can be edited.
- [ ] FAQ open-by-default setting works on the front end.
- [ ] Saved content remains after reloading the editor.
- [ ] No JavaScript errors appear in the browser console.
- [ ] No PHP errors appear in the LocalWP PHP log.

## 4. Install the ACF Service Theme

Copy:

`projects/acf-service-theme`

to:

`<LocalWP site>/app/public/wp-content/themes/acf-service-theme`

Then:

1. In WP Admin → Plugins → Add New, install and activate **Advanced Custom Fields**.
2. Go to Appearance → Themes and activate **Portfolio ACF Service Theme**.
3. Go to Settings → Reading and choose a static homepage.
4. Create or select a page named Home and set it as the Homepage.
5. Edit that page. Confirm the **Homepage Fields** ACF field group appears.
6. Enter the hero title, description, button label, URL, and image.
7. Save and view the homepage.
8. Create a menu under Appearance → Menus and assign it to **Primary Menu**.

### Theme acceptance checklist

- [ ] Theme activates without a PHP fatal error.
- [ ] Homepage Fields appears on the static homepage.
- [ ] ACF field values appear on the front end.
- [ ] Button is hidden when its label or URL is empty.
- [ ] Hero image appears when selected.
- [ ] Header navigation works after assigning a menu.
- [ ] Blog index, page, and single-post templates render.
- [ ] Layout works at desktop and mobile widths.
- [ ] No PHP errors appear in the LocalWP PHP log.

## 5. Install the WooCommerce plugin

Copy:

`projects/woocommerce-delivery-message`

to:

`<LocalWP site>/app/public/wp-content/plugins/woocommerce-delivery-message`

Then:

1. Install and activate **WooCommerce**.
2. Complete or dismiss the store setup wizard as appropriate for local testing.
3. Create a simple test product and publish it.
4. Activate **Portfolio WooCommerce Delivery Message**.
5. Open WooCommerce → Delivery Message.
6. Enter a test message and save.
7. View the single product page.

### WooCommerce acceptance checklist

- [ ] Plugin activates when WooCommerce is active.
- [ ] Delivery Message settings page appears under WooCommerce.
- [ ] Saved message persists after reloading settings.
- [ ] Message appears on the single product page.
- [ ] Empty message is not displayed.
- [ ] Message does not appear on unrelated pages.
- [ ] Styling is readable on mobile and desktop.
- [ ] No PHP errors appear in the LocalWP PHP log.

## 6. Capture genuine portfolio evidence

After each project passes its checklist, take your own screenshots:

- Gutenberg: block inserter, Hero settings, Testimonial, FAQ, and front-end page.
- ACF theme: homepage in the editor with ACF fields and the rendered front end.
- WooCommerce: plugin settings page and the product page showing the delivery notice.

Do not use reference images or mockups as proof that the code is running. Screenshots should come from your actual LocalWP site.

## 7. Record test results

For each checklist, record:
- WordPress version
- PHP version
- Browser and operating system
- Date tested
- Passed / failed items
- Any error messages and the fix applied

Only describe a feature as tested after you have verified it locally.
