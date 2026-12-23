<?php
// Imports products and pages into the local store. Run through setup.sh.
require_once ABSPATH . 'wp-admin/includes/admin.php';
require_once WC_ABSPATH . 'includes/import/class-wc-product-csv-importer.php';
require_once WC_ABSPATH . 'includes/admin/importers/mappings/mappings.php';
require_once WC_ABSPATH . 'includes/admin/importers/class-wc-product-csv-importer-controller.php';

// Serve product photos from the repo instead of downloading them from the live site.
add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
	$local = '/data/images/' . basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	if ( empty( $args['filename'] ) || ! is_file( $local ) ) {
		return $pre;
	}
	copy( $local, $args['filename'] );
	return array( 'headers' => array(), 'body' => '', 'response' => array( 'code' => 200, 'message' => 'OK' ), 'cookies' => array(), 'filename' => $args['filename'] );
}, 10, 3 );

$file = '/data/products.csv';
$raw  = ( new WC_Product_CSV_Importer( $file, array( 'lines' => 1 ) ) )->get_raw_keys();
$auto = new class() extends WC_Product_CSV_Importer_Controller {
	public function __construct() {}
	public function map( $keys ) { return $this->auto_map_columns( $keys, false ); }
};
$update = (bool) wc_get_products( array( 'limit' => 1 ) );
$result = ( new WC_Product_CSV_Importer( $file, array(
	'parse'            => true,
	'mapping'          => array( 'from' => $raw, 'to' => array_values( $auto->map( $raw ) ) ),
	'update_existing'  => $update,
	'prevent_timeouts' => false,
) ) )->import();
foreach ( $result as $k => $v ) {
	echo $k . ': ' . count( $v ) . "\n";
	if ( in_array( $k, array( 'failed', 'skipped' ), true ) ) {
		foreach ( $v as $e ) { echo '  ' . $e->get_error_message() . "\n"; }
	}
}

$pages = array( 'contact' => 'Contact', 'privacy-policy' => 'Privacy Policy', 'terms-and-conditions' => 'Terms and Conditions', 'refund-policy' => 'Refund Policy' );
foreach ( $pages as $slug => $title ) {
	$html = is_file( "/data/pages/$slug.html" ) ? file_get_contents( "/data/pages/$slug.html" ) : '';
	$old  = get_page_by_path( $slug );
	wp_insert_post( array( 'ID' => $old ? $old->ID : 0, 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $html ) );
}
// The live site uses the shortcode cart and checkout, so test against the same.
foreach ( array( 'cart', 'checkout' ) as $p ) {
	wp_update_post( array( 'ID' => wc_get_page_id( $p ), 'post_content' => "[woocommerce_$p]" ) );
}
update_option( 'woocommerce_terms_page_id', get_page_by_path( 'terms-and-conditions' )->ID );

// Self-check: all 16 rows are a published product with its category and photos.
$all  = wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) );
if ( 16 !== count( $all ) ) { echo 'BAD expected 16 products, got ' . count( $all ) . "\n"; }
foreach ( $all as $p ) {
	$ok = $p->get_price() > 0 && has_term( array( 'ladders', 'diy-packages', 'ladder-extras', 'tools' ), 'product_cat', $p->get_id() );
	$n  = count( $p->get_gallery_image_ids() ) + (int) (bool) $p->get_image_id();
	echo ( $ok ? 'ok  ' : 'BAD ' ) . $p->get_name() . ' $' . $p->get_price() . " photos:$n\n";
}
