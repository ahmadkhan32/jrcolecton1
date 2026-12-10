<?php
/**
 * Policy & FAQ Page Template (FAQ, Privacy Policy, Returns Policy, Shipping Policy)
 *
 * Uses one clean template across all legal/care pages without duplicate layouts.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$slug = sanitize_title( (string) get_query_var( 'jt_route' ) );
if ( ! $slug && is_page() ) {
	$slug = sanitize_title( (string) get_post_field( 'post_name', get_queried_object_id() ) );
}
if ( 'refund-policy' === $slug ) {
	$slug = 'returns-policy';
}

$phone      = get_theme_mod( 'jt_contact_phone', '+92 334 8829157' );
$wa_digits  = preg_replace( '/\D+/', '', $phone ) ?: '923348829157';
$email      = get_theme_mod( 'jt_contact_email', 'tayyabjavaid71@gmail.com' );
$page_media = function_exists( 'jt_get_page_media_config' ) ? jt_get_page_media_config( $slug ) : array();
$banner_css = function_exists( 'jt_get_page_banner_style' ) ? jt_get_page_banner_style( $page_media ) : '';

$docs = array(
	'faq'             => array(
		'kicker'   => 'Common Questions',
		'title'    => 'Frequently Asked Questions',
		'subtitle' => 'Everything you need to know about our unstitched fabrics, Cash on Delivery, and sizing.',
		'sections' => array(
			array(
				'heading' => 'Are JT Collections suits stitched or unstitched?',
				'body'    => 'All suits across Dhanak, Khaddar, Linen, and Karandi are sold as 100% unstitched 2-piece and 3-piece ensembles with generous fabric lengths suitable for custom tailoring.',
			),
			array(
				'heading' => 'How long does Cash on Delivery take across Pakistan?',
				'body'    => 'Major cities (Lahore, Islamabad, Rawalpindi, Karachi, Faisalabad, Multan) receive parcels within 2–4 working days. Orders of Rs. 5,000+ qualify for FREE delivery nationwide.',
			),
			array(
				'heading' => 'How should I pre-wash Khaddar or Dhanak before stitching?',
				'body'    => 'Soak unstitched fabric in lukewarm water for 2 hours prior to cutting and stitching, dry away from direct harsh sunlight, and wash dark shades separately without bleach.',
			),
			array(
				'heading' => 'How can I confirm stock or order via WhatsApp?',
				'body'    => 'Message us directly on WhatsApp at ' . $phone . ' or email ' . $email . ' with your desired suit code (e.g. AP-1512 or D-6717).',
			),
		),
	),
	'shipping-policy' => array(
		'kicker'   => 'Nationwide Dispatch',
		'title'    => 'Shipping Policy',
		'subtitle' => 'Reliable Cash on Delivery (COD) courier service to every city across Pakistan.',
		'sections' => array(
			array(
				'heading' => 'Delivery Charges & Free Shipping Threshold',
				'body'    => 'Orders totaling Rs. 5,000/- or above ship completely FREE nationwide. Orders below Rs. 5,000/- carry a flat Rs. 250/- courier fee.',
			),
			array(
				'heading' => 'Dispatch & Transit Timeline',
				'body'    => 'Orders confirmed before 3:00 PM PKT are packed the same working day from our Lahore studio and typically deliver within 2–5 business days depending on destination city.',
			),
			array(
				'heading' => 'Order Tracking',
				'body'    => 'Track your dispatch anytime from our Track Order page using your order number (e.g. JT-10025) or WooCommerce order ID.',
			),
		),
	),
	'returns-policy'  => array(
		'kicker'   => '14-Day Unstitched Guarantee',
		'title'    => 'Returns & Exchange Policy',
		'subtitle' => 'Simple, transparent exchange & return assurance on unworn unstitched fabrics.',
		'sections' => array(
			array(
				'heading' => '14-Day Unstitched Exchange Eligibility',
				'body'    => 'Unstitched suits may be exchanged within 14 days of delivery provided the fabric remains unwashed, uncut, unstitched, and inside its original packaging.',
			),
			array(
				'heading' => 'Defective or Incorrect Parcel Resolution',
				'body'    => 'If an incorrect article or transit-damaged suit arrives, share clear photos/order number on WhatsApp ' . $phone . ' within 48 hours for an immediate complimentary replacement.',
			),
			array(
				'heading' => 'How to Request an Exchange',
				'body'    => 'Contact ' . $phone . ' on WhatsApp or email ' . $email . ' with your order ID and preferred replacement article.',
			),
		),
	),
	'privacy-policy'  => array(
		'kicker'   => 'Customer Data Protection',
		'title'    => 'Privacy Policy',
		'subtitle' => 'How JT Collections handles your contact details and Cash on Delivery order records.',
		'sections' => array(
			array(
				'heading' => 'Information We Collect',
				'body'    => 'When placing a COD order or submitting an inquiry, we collect only your name, delivery address, city/province, phone number, and optional email address to fulfill courier delivery.',
			),
			array(
				'heading' => 'How Your Data Is Used',
				'body'    => 'Your details are used strictly for order confirmation, courier dispatch notifications, and requested support. JT Collections never sells or rents customer lists to third-party advertisers.',
			),
			array(
				'heading' => 'Data Requests & Support',
				'body'    => 'To update or remove stored order/contact information, reach out directly at ' . $email . ' or WhatsApp ' . $phone . '.',
			),
		),
	),
);

$doc      = $docs[ $slug ] ?? $docs['faq'];
$heading  = ! empty( $page_media['sectionHeading'] ) ? $page_media['sectionHeading'] : $doc['title'];
$subtitle = ! empty( $page_media['description'] ) ? $page_media['description'] : $doc['subtitle'];
?>
<section class="jt-page-hero jt-has-corners" style="<?php echo esc_attr( $banner_css ); ?>">
	<?php echo jt_botanical_corner_svg( 'top-left', false ); ?>
	<?php echo jt_botanical_corner_svg( 'top-right', false ); ?>
	<div class="jt-container jt-rel-z" style="text-align:center;">
		<span class="jt-section-kicker"><?php echo esc_html( $doc['kicker'] ); ?></span>
		<h1 class="jt-page-title"><?php echo esc_html( $heading ); ?></h1>
		<p class="jt-page-subtitle" style="margin:0 auto;"><?php echo esc_html( $subtitle ); ?></p>
	</div>
</section>

<section class="jt-section">
	<div class="jt-container" style="max-width:880px;">
		<?php if ( have_posts() && trim( wp_strip_all_tags( get_the_content() ) ) !== '' ) : ?>
			<div class="jt-prose-card jt-prose-wide" style="margin-bottom:24px;">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		<?php endif; ?>

		<div style="display:grid;gap:14px;">
			<?php foreach ( $doc['sections'] as $sec ) : ?>
				<div class="jt-prose-card" style="padding:24px 28px;">
					<h2 style="font-size:1.3rem;color:var(--jt-primary);margin:0 0 8px;"><?php echo esc_html( $sec['heading'] ); ?></h2>
					<p style="margin:0;color:var(--jt-muted);line-height:1.7;"><?php echo esc_html( $sec['body'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="jt-contact-dark-card" style="margin-top:28px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
			<div>
				<h3 style="margin:0 0 4px;">Need Personal Assistance?</h3>
				<p style="margin:0;">Reach JT Collections directly on WhatsApp or Email.</p>
			</div>
			<div style="display:flex;gap:10px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( 'https://wa.me/' . $wa_digits ); ?>" target="_blank" rel="noreferrer" class="jt-btn jt-btn-gold">WhatsApp <?php echo esc_html( $phone ); ?></a>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-ghost">Browse Suits</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
