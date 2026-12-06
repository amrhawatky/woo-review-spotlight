<?php
/**
 * Plugin Name: Review Spotlight for WooCommerce
 * Description: Display approved WooCommerce product reviews using a shortcode.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 * Text Domain: woo-review-spotlight
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render approved reviews for a published, public product.
 */
function kzrs_render_shortcode( $attributes ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}

	$options = shortcode_atts(
		array( 'product_id' => '', 'limit' => '3' ),
		$attributes,
		'review_spotlight'
	);

	$product_id = '' === $options['product_id'] ? get_the_ID() : absint( $options['product_id'] );
	if ( ! $product_id ) {
		return '';
	}

	$post = get_post( $product_id );
	if ( ! $post || 'product' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return '';
	}

	$product = wc_get_product( $product_id );
	if ( ! $product || 'hidden' === $product->get_catalog_visibility() ) {
		return '';
	}

	$reviews = get_comments(
		array(
			'post_id' => $product_id,
			'status'  => 'approve',
			'type'    => 'review',
			'parent'  => 0,
			'number'  => max( 1, min( 12, (int) $options['limit'] ) ),
			'orderby' => 'comment_date_gmt',
			'order'   => 'DESC',
		)
	);

	if ( ! $reviews ) {
		return '';
	}

	ob_start();
	?>
	<ul class="kzrs-reviews">
		<?php foreach ( $reviews as $review ) : ?>
			<?php $rating = (int) get_comment_meta( $review->comment_ID, 'rating', true ); ?>
			<li class="kzrs-review">
				<figure>
					<blockquote dir="auto">
						<p><?php echo nl2br( esc_html( $review->comment_content ) ); ?></p>
					</blockquote>
					<figcaption>
						<bdi><?php echo esc_html( get_comment_author( $review ) ); ?></bdi>
						<?php if ( $rating >= 1 && $rating <= 5 ) : ?>
							<?php echo wp_kses_post( wc_get_rating_html( $rating ) ); ?>
						<?php endif; ?>
					</figcaption>
				</figure>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return ob_get_clean();
}

add_shortcode( 'review_spotlight', 'kzrs_render_shortcode' );
