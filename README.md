# Review Spotlight for WooCommerce

Display recent, approved WooCommerce product reviews on a landing page or product page using one shortcode. Built as an independent WordPress plugin inspired by Kotob Zone's Review Spotlight project.

## Install

1. Install WooCommerce on WordPress 6.5 or later with PHP 7.4 or later.
2. Copy this repository into `wp-content/plugins/woo-review-spotlight`.
3. Activate **Review Spotlight for WooCommerce** under **Plugins**.
4. Insert a **Shortcode** block on a page and enter:

   ```text
   [review_spotlight product_id="123" limit="3"]
   ```

Replace `123` with your WooCommerce product ID. On a product page, `[review_spotlight]` uses the current product. The default limit is 3, with a range of 1 to 12.

The shortcode displays approved reviews of published, non-hidden, unprotected products. It uses WooCommerce's rating markup when the review has a rating and respects right-to-left review text. The shortcode returns an empty result when no reviews are available. Your theme can style the `.kzrs-reviews` and `.kzrs-review` classes.

## بالعربي

الإضافة بتعرض أحدث المراجعات المعتمدة لمنتج في WooCommerce. أضف بلوك **Shortcode** واكتب `[review_spotlight product_id="123" limit="3"]`، وبدّل `123` برقم المنتج. في صفحة المنتج تقدر تكتب `[review_spotlight]` مباشرة.

## Contributing

Open an issue with your WordPress and WooCommerce versions, the shortcode you used, and steps to reproduce. For markup changes, check an English review, an Arabic review, an unrated review, and a product with zero approved reviews.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
