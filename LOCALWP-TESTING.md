# LocalWP Installation and Manual QA

This guide explains how to install and test the portfolio projects locally. Automated checks cover source syntax and metadata; they do not replace functional testing inside WordPress.

## 1. Create a clean LocalWP site

1. Open LocalWP and select **Create a new site**.
2. Name it `riyaarun-portfolio`.
3. Use PHP 8.2 if available, or record the PHP version selected by LocalWP.
4. Complete WordPress setup and open WP Admin.
5. Keep this site dedicated to portfolio testing. Do not use a production or former-employer site.

## 2. Download the repository

1. Open the GitHub repository.
2. Select **Code → Download ZIP**.
3. Extract the ZIP on your computer.
4. Open the extracted `wordpress-developer-portfolio` folder.
5. Open the `projects` directory.

## 3. Install the custom Gutenberg plugin

Copy:

`projects/custom-gutenberg-blocks`

to:

`<LocalWP site>/app/public/wp-content/plugins/custom-gutenberg-blocks`

If updating from version 1.x, replace the old plugin folder with the new folder from the repository. Keep the same folder name. The block names remain unchanged, and the plugin includes deprecated save implementations for the original markup.

Then:

1. Open WP Admin → Plugins.
2. Activate **Portfolio Gutenberg Blocks**.
3. Edit a test page and open the Block Inserter.
4. Add **Portfolio Hero**, **Portfolio Testimonial**, and **Portfolio FAQ**.
5. Select each block and inspect the settings in the Block sidebar.
6. Save the page and use Preview to inspect the front end.

### Gutenberg acceptance checklist

**Hero**
- [ ] Change centered, split, and full-width layouts.
- [ ] Select and remove an image from the Media Library.
- [ ] Edit alternative text.
- [ ] Change primary and secondary CTA labels and URLs.
- [ ] Change alignment, background, text, and accent colors.
- [ ] Adjust heading size, vertical padding, corner radius, and content width.
- [ ] Check that the layout adapts on mobile.

**Testimonial**
- [ ] Edit quote, author, role, and company.
- [ ] Select and remove an author photo.
- [ ] Edit alternative text.
- [ ] Change rating and hide/show the rating.
- [ ] Switch between card, minimal, and featured layouts.
- [ ] Change colors, corner radius, and quote size.

**FAQ**
- [ ] Add at least three questions.
- [ ] Edit each question and answer.
- [ ] Move questions up and down.
- [ ] Remove a question.
- [ ] Toggle first item open by default.
- [ ] Test both multiple-open and single-open behavior.
- [ ] Switch between plus/minus and chevron icons.
- [ ] Change colors, radius, and item spacing.

**Compatibility and quality**
- [ ] Save and reload the editor; verify all content persists.
- [ ] Existing version 1.x blocks show no validation warning.
- [ ] Inspect the front end at desktop, tablet, and mobile widths.
- [ ] Check browser console and LocalWP PHP logs.

## 4. Install the ACF Service Theme

Copy:

`projects/acf-service-theme`

to:

`<LocalWP site>/app/public/wp-content/themes/acf-service-theme`

Then:

1. Install and activate Advanced Custom Fields.
2. Activate **Portfolio ACF Service Theme** under Appearance → Themes.
3. Create or select a page named Home.
4. Set it as the static homepage under Settings → Reading.
5. Edit the homepage and complete the **Homepage Fields** group.
6. Create a navigation menu and assign it to **Primary Menu**.

### Theme acceptance checklist

- [ ] Theme activates without a PHP fatal error.
- [ ] Homepage Fields appears on the static homepage.
- [ ] ACF field values appear on the front end.
- [ ] Button is hidden when its label or URL is empty.
- [ ] Hero image appears when selected.
- [ ] Navigation works after assigning a menu.
- [ ] Page, single-post, archive, index, and 404 templates render.
- [ ] Layout works at desktop and mobile widths.
- [ ] No PHP errors appear in the LocalWP PHP log.

## 5. Install the WooCommerce plugin

Copy:

`projects/woocommerce-delivery-message`

to:

`<LocalWP site>/app/public/wp-content/plugins/woocommerce-delivery-message`

Then:

1. Install and activate WooCommerce.
2. Create and publish a simple test product.
3. Activate **Portfolio WooCommerce Delivery Message**.
4. Open WooCommerce → Delivery Message.
5. Enter a test message and save.
6. View the single product page.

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

After each project passes its checklist, take screenshots from your actual LocalWP site:

- Gutenberg: block inserter, Hero settings and layouts, Testimonial settings, FAQ item controls, and front-end page.
- ACF theme: homepage in the editor with ACF fields and the rendered front end.
- WooCommerce: plugin settings page and product page showing the delivery notice.

Do not use mockups or reference images as proof that the code is running.

## 7. Record test results

For each project, record:
- WordPress version
- PHP version
- Browser and operating system
- Date tested
- Passed and failed items
- Error messages and fixes

Only describe a feature as tested after you have verified it locally.
