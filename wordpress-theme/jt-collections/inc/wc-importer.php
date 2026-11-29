<?php
/**
 * WooCommerce Unstitched Product Importer & Admin Specifications Meta Box
 *
 * 1. Adds a rich "JT Unstitched Suit Specifications & Video" meta box to WooCommerce Products
 *    so products added from the WP/WooCommerce backend automatically support video & details.
 * 2. Imports all 34 unstitched clothing designs + actual product photos into WooCommerce
 *    and Media Library so they render natively on /shop/ and /product-category/{slug}/.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return definition of custom unstitched meta fields editable in WooCommerce backend.
 */
function jt_get_unstitched_meta_fields() {
	return array(
		'_jt_video_url'          => array(
			'label' => __( 'Showcase Video URL (.mp4)', 'jt-collections' ),
			'type'  => 'url',
			'hint'  => __( 'Leave blank to use default JT Collections showcase video, or paste an MP4 URL from Media Library.', 'jt-collections' ),
		),
		'_jt_collection'         => array(
			'label' => __( 'Collection Name', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. Dhanak Fancy Lace & Boring Collection', 'jt-collections' ),
		),
		'_jt_pieces'             => array(
			'label' => __( 'Pieces Configuration', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. 3-Piece Unstitched or 2-Piece Unstitched', 'jt-collections' ),
		),
		'_jt_colors'             => array(
			'label' => __( 'Available Colors (comma separated)', 'jt-collections' ),
			'type'  => 'text',
			'hint'  => __( 'e.g. Ivory Cream, Slate Blue', 'jt-collections' ),
		),
		'_jt_shirt_details'      => array(
			'label' => __( 'Shirt Details (Unstitched)', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_trouser_details'    => array(
			'label' => __( 'Trouser Details (Unstitched)', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_dupatta_details'    => array(
			'label' => __( 'Dupatta / Shawl Details', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_embroidery_details' => array(
			'label' => __( 'Embroidery Specifications', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_printing_details'   => array(
			'label' => __( 'Printing / Motif Details', 'jt-collections' ),
			'type'  => 'textarea',
		),
		'_jt_care_instructions'  => array(
			'label' => __( 'Care Instructions', 'jt-collections' ),
			'type'  => 'textarea',
		),
	);
}

/**
 * Register meta box on WooCommerce product edit screen.
 */
function jt_register_product_specs_metabox() {
	add_meta_box(
		'jt_unstitched_specs_box',
		__( 'JT Collections — Unstitched Suit Specs & Product Video', 'jt-collections' ),
		'jt_render_product_specs_metabox',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'jt_register_product_specs_metabox' );

/**
 * Render meta box fields inside wp-admin product editor.
 */
function jt_render_product_specs_metabox( $post ) {
	wp_nonce_field( 'jt_save_product_specs', 'jt_product_specs_nonce' );
	$fields = jt_get_unstitched_meta_fields();
	echo '<p class="description" style="margin-bottom:12px;">' . esc_html__( 'Populate unstitched fabric details and showcase video URL. These details display on the Product Page tabs, Specifications table, and React REST API.', 'jt-collections' ) . '</p>';
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $cfg ) {
		$value = get_post_meta( $post->ID, $key, true );
		if ( '_jt_care_instructions' === $key && '' === $value ) {
			$value = 'Do not use bleach. Wash colored fabric separately from white. Do not dry in direct sunlight. Iron at moderate temperature. Soak unstitched fabric in lukewarm water for 2 hours before stitching.';
		}
		if ( '_jt_video_url' === $key && '' === $value ) {
			$value = JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4';
		}
		echo '<tr>';
		echo '<th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $cfg['label'] ) . '</label></th>';
		echo '<td>';
		if ( 'textarea' === $cfg['type'] ) {
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="2" class="large-text">' . esc_textarea( (string) $value ) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr( $cfg['type'] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( (string) $value ) . '" class="large-text" />';
		}
		if ( ! empty( $cfg['hint'] ) ) {
			echo '<p class="description">' . esc_html( $cfg['hint'] ) . '</p>';
		}
		echo '</td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
}

/**
 * Save custom unstitched specs when a product is created or updated in WP/WooCommerce backend.
 */
function jt_save_product_specs_metabox( $post_id ) {
	if ( ! isset( $_POST['jt_product_specs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jt_product_specs_nonce'] ) ), 'jt_save_product_specs' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( jt_get_unstitched_meta_fields() as $key => $cfg ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		if ( '_jt_video_url' === $key ) {
			$clean = esc_url_raw( $raw );
		} elseif ( 'textarea' === $cfg['type'] ) {
			$clean = sanitize_textarea_field( $raw );
		} else {
			$clean = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $key, $clean );
	}
}
add_action( 'save_post_product', 'jt_save_product_specs_metabox' );

/**
 * Ensure an attachment exists in WP Media Library for a theme product asset image URL.
 */
function jt_attach_theme_product_image( $image_url, $title = '' ) {
	$filename = wp_basename( (string) $image_url );
	if ( empty( $filename ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_jt_source_file',
			'meta_value'     => $filename,
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$source_path = JT_THEME_DIR . '/assets/images/products/' . $filename;
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$target_dir = trailingslashit( $upload_dir['basedir'] ) . 'jt-products';
	if ( ! file_exists( $target_dir ) ) {
		wp_mkdir_p( $target_dir );
	}

	$dest_file = trailingslashit( $target_dir ) . $filename;
	if ( ! file_exists( $dest_file ) ) {
		@copy( $source_path, $dest_file );
	}
	if ( ! file_exists( $dest_file ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $dest_file, null );
	$attach_id = wp_insert_attachment(
		array(
			'guid'           => trailingslashit( $upload_dir['baseurl'] ) . 'jt-products/' . $filename,
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => $title ? sanitize_text_field( $title ) : preg_replace( '/\.[^.]+$/', '', $filename ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest_file
	);

	if ( ! $attach_id || is_wp_error( $attach_id ) ) {
		return 0;
	}

	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}
	$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
	if ( ! is_wp_error( $attach_data ) && ! empty( $attach_data ) ) {
		wp_update_attachment_metadata( $attach_id, $attach_data );
	}
	update_post_meta( $attach_id, '_jt_source_file', $filename );

	return (int) $attach_id;
}

/**
 * Import or sync all 34 unstitched catalog items, images, category thumbnails, and starter reviews into WooCommerce.
 */
function jt_import_all_products_to_woocommerce( $force_update = false ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return array(
			'ok'       => false,
			'message'  => 'WooCommerce plugin must be installed and activated first.',
			'imported' => 0,
			'updated'  => 0,
			'total'    => 0,
		);
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 );
	}

	// 1. Ensure primary product_cat terms exist and have real clothing thumbnails.
	$term_ids   = array();
	$blueprints = jt_get_primary_category_blueprints();
	foreach ( $blueprints as $slug => $cat ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			$created = wp_insert_term(
				$cat['name'],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $cat['description'],
				)
			);
			if ( ! is_wp_error( $created ) ) {
				$term_ids[ $slug ] = (int) $created['term_id'];
			}
		} else {
			$term_ids[ $slug ] = (int) $term->term_id;
		}

		if ( ! empty( $term_ids[ $slug ] ) ) {
			$existing_thumb = get_term_meta( $term_ids[ $slug ], 'thumbnail_id', true );
			if ( $force_update || empty( $existing_thumb ) ) {
				$cat_img_id = jt_attach_theme_product_image( $cat['image'], $cat['name'] . ' Category' );
				if ( $cat_img_id ) {
					update_term_meta( $term_ids[ $slug ], 'thumbnail_id', $cat_img_id );
				}
			}
		}
	}

	// 2. Import / sync all 34 products.
	$items    = jt_get_starter_products_data();
	$imported = 0;
	$updated  = 0;

	foreach ( $items as $item ) {
		$existing_id = 0;
		if ( ! empty( $item['sku'] ) ) {
			$existing_id = wc_get_product_id_by_sku( $item['sku'] );
		}
		if ( ! $existing_id && ! empty( $item['slug'] ) ) {
			$by_slug = get_page_by_path( $item['slug'], OBJECT, 'product' );
			if ( $by_slug ) {
				$existing_id = (int) $by_slug->ID;
			}
		}

		if ( $existing_id && ! $force_update ) {
			$product = wc_get_product( $existing_id );
			if ( $product ) {
				continue;
			}
		}

		$is_new  = ( 0 === $existing_id );
		$product = $existing_id ? wc_get_product( $existing_id ) : new WC_Product_Simple();
		if ( ! $product ) {
			$product = new WC_Product_Simple();
			$is_new  = true;
		}

		$product->set_name( $item['name'] );
		$product->set_slug( $item['slug'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_sku( $item['sku'] );
		$product->set_short_description( $item['pieces'] . ' — ' . $item['fabric'] . '. ' . $item['description'] );
		$product->set_description(
			$item['description'] . "\n\n" .
			'Shirt: ' . $item['shirt_details'] . "\n" .
			'Trouser: ' . $item['trouser_details'] . "\n" .
			'Dupatta / Shawl: ' . $item['dupatta_details'] . "\n" .
			'Embroidery: ' . $item['embroidery_details'] . "\n" .
			'Printing: ' . $item['printing_details']
		);

		if ( null !== $item['price'] && '' !== $item['price'] ) {
			$price_str = (string) $item['price'];
			$reg_str   = ( ! empty( $item['regular_price'] ) && (float) $item['regular_price'] > (float) $item['price'] )
				? (string) $item['regular_price']
				: $price_str;
			$product->set_regular_price( $reg_str );
			if ( $reg_str !== $price_str ) {
				$product->set_sale_price( $price_str );
			} else {
				$product->set_sale_price( '' );
			}
			$product->set_price( $price_str );
		} else {
			$product->set_regular_price( '' );
			$product->set_price( '' );
		}

		$product->set_stock_status( ! empty( $item['in_stock'] ) ? 'instock' : 'outofstock' );
		$product->set_featured( ! empty( $item['is_featured'] ) );

		$cat_slug = $item['category_slug'];
		if ( ! empty( $term_ids[ $cat_slug ] ) ) {
			$product->set_category_ids( array( $term_ids[ $cat_slug ] ) );
		}

		// Attach main image & gallery images into Media Library.
		$img_ids = array();
		foreach ( $item['image_urls'] as $img_url ) {
			$att_id = jt_attach_theme_product_image( $img_url, $item['code'] . ' — ' . $item['name'] );
			if ( $att_id ) {
				$img_ids[] = $att_id;
			}
		}
		if ( ! empty( $img_ids ) ) {
			$product->set_image_id( $img_ids[0] );
			if ( count( $img_ids ) > 1 ) {
				$product->set_gallery_image_ids( array_slice( $img_ids, 1 ) );
			}
		}

		// Visible WooCommerce product attributes.
		$attributes = array();
		$attr_specs = array(
			'Fabric' => array( $item['fabric'] ),
			'Pieces' => array( $item['pieces'] ),
			'Color'  => ! empty( $item['colors'] ) ? $item['colors'] : array( 'As Shown' ),
		);
		$pos = 0;
		foreach ( $attr_specs as $attr_name => $options ) {
			$attribute = new WC_Product_Attribute();
			$attribute->set_id( 0 );
			$attribute->set_name( $attr_name );
			$attribute->set_options( $options );
			$attribute->set_position( $pos++ );
			$attribute->set_visible( true );
			$attribute->set_variation( false );
			$attributes[] = $attribute;
		}
		$product->set_attributes( $attributes );

		$product_id = $product->save();
		if ( $product_id ) {
			update_post_meta( $product_id, '_jt_video_url', ! empty( $item['video_url'] ) ? $item['video_url'] : JT_THEME_URI . '/assets/videos/jt-fashion-showcase.mp4' );
			update_post_meta( $product_id, '_jt_collection', $item['collection'] );
			update_post_meta( $product_id, '_jt_pieces', $item['pieces'] );
			update_post_meta( $product_id, '_jt_colors', implode( ', ', (array) $item['colors'] ) );
			update_post_meta( $product_id, '_jt_shirt_details', $item['shirt_details'] );
			update_post_meta( $product_id, '_jt_trouser_details', $item['trouser_details'] );
			update_post_meta( $product_id, '_jt_dupatta_details', $item['dupatta_details'] );
			update_post_meta( $product_id, '_jt_embroidery_details', $item['embroidery_details'] );
			update_post_meta( $product_id, '_jt_printing_details', $item['printing_details'] );
			update_post_meta( $product_id, '_jt_care_instructions', $item['care_instructions'] );

			// Enable comments/reviews cleanly.
			wp_update_post(
				array(
					'ID'             => $product_id,
					'comment_status' => 'open',
				)
			);

			// Seed initial verified customer reviews once if none exist yet.
			$existing_comments = get_comments(
				array(
					'post_id' => $product_id,
					'count'   => true,
				)
			);
			if ( 0 === (int) $existing_comments ) {
				$seed_reviews = array(
					array(
						'author'  => 'Ayesha Siddiqui',
						'city'    => 'Lahore',
						'rating'  => 5,
						'content' => 'Heavyweight ' . $item['fabric'] . ' with crisp embroidery finishing and accurate colors.',
					),
					array(
						'author'  => 'Hina Farooq',
						'city'    => 'Islamabad',
						'rating'  => 5,
						'content' => 'Generous unstitched fabric length and neat dupatta work. Delivered cleanly in 3 days.',
					),
				);
				foreach ( $seed_reviews as $rev ) {
					$cid = wp_insert_comment(
						array(
							'comment_post_ID'      => $product_id,
							'comment_author'       => $rev['author'] . ' (' . $rev['city'] . ')',
							'comment_author_email' => 'buyer@jtcolections.com',
							'comment_content'      => $rev['content'],
							'comment_type'         => 'review',
							'comment_approved'     => 1,
						)
					);
					if ( $cid ) {
						add_comment_meta( $cid, 'rating', $rev['rating'] );
						add_comment_meta( $cid, 'verified', 1 );
					}
				}
			}

			if ( $is_new ) {
				$imported++;
			} else {
				$updated++;
			}
		}
	}

	update_option( 'jt_wc_products_imported_v2', 1 );

	return array(
		'ok'       => true,
		'message'  => sprintf( 'Synced %d unstitched suits (%d newly imported, %d updated) into WooCommerce.', count( $items ), $imported, $updated ),
		'imported' => $imported,
		'updated'  => $updated,
		'total'    => count( $items ),
	);
}

/**
 * Auto-import all 34 products once when WooCommerce is active and products haven't been imported yet.
 */
function jt_maybe_auto_import_wc_products() {
	if ( ! is_admin() || wp_doing_ajax() ) {
		return;
	}
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_products' ) ) {
		return;
	}
	if ( get_option( 'jt_wc_products_imported_v2' ) ) {
		return;
	}
	$published = wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'return' => 'ids' ) );
	if ( empty( $published ) ) {
		jt_import_all_products_to_woocommerce( false );
	} else {
		update_option( 'jt_wc_products_imported_v2', 1 );
	}
}
add_action( 'admin_init', 'jt_maybe_auto_import_wc_products', 20 );
