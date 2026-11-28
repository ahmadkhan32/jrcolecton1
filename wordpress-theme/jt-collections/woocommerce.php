<?php
/**
 * WooCommerce Fallback Content Wrapper
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="jt-section">
	<div class="jt-container">
		<?php
		if ( function_exists( 'woocommerce_content' ) ) {
			woocommerce_content();
		}
		?>
	</div>
</section>
<?php
get_footer();
