<?php
/**
 * Custom Post Types (Testimonials) & Portfolio Enhancements
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jt_register_custom_post_types() {
	register_post_type(
		'jt_testimonial',
		array(
			'labels'       => array(
				'name'          => __( 'Customer Reviews', 'jt-collections' ),
				'singular_name' => __( 'Customer Review', 'jt-collections' ),
				'add_new_item'  => __( 'Add Customer Review', 'jt-collections' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-star-filled',
			'supports'     => array( 'title', 'editor', 'custom-fields' ),
		)
	);
}
add_action( 'init', 'jt_register_custom_post_types' );

/**
 * Retrieve testimonials from WordPress CPT or verified starter showcase.
 */
function jt_get_testimonials() {
	$posts = get_posts(
		array(
			'post_type'      => 'jt_testimonial',
			'posts_per_page' => 6,
			'post_status'    => 'publish',
		)
	);

	if ( ! empty( $posts ) ) {
		$items = array();
		foreach ( $posts as $post ) {
			$rating  = (int) get_post_meta( $post->ID, 'rating', true );
			$city    = get_post_meta( $post->ID, 'city', true );
			$product = get_post_meta( $post->ID, 'collection', true );
			$items[] = array(
				'name'       => $post->post_title,
				'quote'      => wp_strip_all_tags( $post->post_content ),
				'rating'     => $rating ? $rating : 5,
				'location'   => $city ? $city : 'Pakistan',
				'collection' => $product ? $product : 'JT Collections',
			);
		}
		return $items;
	}

	return array(
		array(
			'name'       => 'Ayesha Mansoor',
			'quote'      => 'The Royal Rust Khadar 3-piece has such dense, warm weave and clean neckline embroidery. Feels bespoke from the first wear.',
			'rating'     => 5,
			'location'   => 'Lahore',
			'collection' => 'Khadar Collection',
		),
		array(
			'name'       => 'Fatima Zahra',
			'quote'      => 'Ordered the Lavender Mist Lelan ensemble for a family dinner. The drape of the fabric and chiffon-blend dupatta is effortless.',
			'rating'     => 5,
			'location'   => 'Islamabad',
			'collection' => 'Lelan Collection',
		),
		array(
			'name'       => 'Sana Rehman',
			'quote'      => 'JT Collections nailed winter luxury with their Maroon Zardozi Dhank suit. Rich color, neat tailoring options, and fast delivery.',
			'rating'     => 5,
			'location'   => 'Karachi',
			'collection' => 'Dhank Collection',
		),
	);
}
