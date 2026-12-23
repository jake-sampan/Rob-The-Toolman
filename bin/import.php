<?php
// Makes a normal WordPress page for each product in products.csv, plus the shop, contact and policy pages.
// Safe to run again, but it resets those pages to the files in data/.
// wp eval-file bin/import.php [data folder]
require_once ABSPATH . 'wp-admin/includes/admin.php';
$data = $args[0] ?? '/data';

$page = function ( $slug, $title, $content = '', $parent = 0, $more = array() ) {
	$old = get_page_by_path( $parent ? get_page_uri( $parent ) . "/$slug" : $slug );
	$id  = wp_insert_post( wp_slash( array( 'ID' => $old && 'page' === $old->post_type ? $old->ID : 0, 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content, 'post_parent' => $parent ) + $more ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "$slug: " . $id->get_error_message() );
	}
	return $id;
};

// Reuse a photo already in the media library (the live site has them all). Otherwise add it from data/images.
$photo = function ( $url ) use ( $data ) {
	$id = attachment_url_to_postid( $url );
	$id = $id ?: ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_wc_attachment_source', 'meta_value' => $url, 'fields' => 'ids', 'numberposts' => 1 ) )[0] ?? 0 );
	$id = $id ?: ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_rtt_source', 'meta_value' => $url, 'fields' => 'ids', 'numberposts' => 1 ) )[0] ?? 0 );
	if ( $id ) {
		return $id;
	}
	$name = basename( $url );
	$tmp  = wp_tempnam( $name );
	if ( ! @copy( "$data/images/$name", $tmp ) ) {
		WP_CLI::warning( "missing photo $name" );
		return 0;
	}
	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ) );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$name: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_rtt_source', $url );
	return $id;
};

$groups = array( 'Ladders' => 'ladders', 'DIY packages' => 'diy-packages', 'Ladder extras' => 'ladder-extras', 'Tools' => 'tools' );
$parent = $page( 'product', 'Products' ); // Keeps the old /product/... addresses working.
$file   = fopen( "$data/products.csv", 'r' );
$head   = fgetcsv( $file, 0, ',', '"', '' );
$head[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $head[0] );
$count  = 0;
while ( $row = fgetcsv( $file, 0, ',', '"', '' ) ) {
	$r     = array_combine( $head, $row );
	$urls  = array_filter( array_map( 'trim', explode( ',', $r['Images'] ) ) );
	$ids   = array_values( array_filter( array_map( $photo, $urls ) ) );
	$specs = array();
	for ( $i = 1; ! empty( $r[ "Attribute $i name" ] ); $i++ ) {
		$specs[] = $r[ "Attribute $i name" ] . ': ' . str_replace( '\\,', ',', $r[ "Attribute $i value(s)" ] );
	}
	$blocks = '';
	if ( count( $ids ) > 1 ) {
		$figures = '';
		foreach ( $ids as $id ) {
			$figures .= sprintf( '<!-- wp:image {"id":%1$d,"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="%2$s" alt="" class="wp-image-%1$d"/></figure><!-- /wp:image -->', $id, esc_url( wp_get_attachment_image_url( $id, 'large' ) ) );
		}
		$blocks = '<!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $figures . "</figure><!-- /wp:gallery -->\n\n";
	}
	$text = str_replace( '\\n', "\n", $r['Description'] );
	foreach ( preg_split( '~</p>|\n~', $text ) as $para ) {
		$para = trim( strip_tags( $para, '<strong><em><a><br>' ) );
		if ( $para ) {
			$blocks .= "<!-- wp:paragraph --><p>$para</p><!-- /wp:paragraph -->\n\n";
		}
	}
	$id = $page( sanitize_title( $r['Name'] ), $r['Name'], $blocks, $parent, array( 'menu_order' => (int) $r['Position'], 'page_template' => 'product.php' ) );
	update_post_meta( $id, 'rtt_price', (float) $r['Regular price'] );
	update_post_meta( $id, 'rtt_group', $groups[ $r['Categories'] ] );
	update_post_meta( $id, 'rtt_specs', wp_slash( implode( "\n", $specs ) ) );
	if ( $ids ) {
		set_post_thumbnail( $id, $ids[0] );
	} else {
		delete_post_thumbnail( $id );
	}
	printf( "%s %s $%s photos:%d of %d\n", count( $ids ) === count( $urls ) && $r['Regular price'] > 0 ? 'ok ' : 'BAD', get_page_uri( $id ), $r['Regular price'], count( $ids ), count( $urls ) );
	$count++;
}
echo 16 === $count ? "16 products\n" : "BAD expected 16 products, got $count\n";

$page( 'shop', 'Shop' );
foreach ( array( 'contact' => 'Contact', 'privacy-policy' => 'Privacy Policy', 'terms-and-conditions' => 'Terms and Conditions', 'refund-policy' => 'Refund Policy' ) as $slug => $title ) {
	$page( $slug, $title, is_file( "$data/pages/$slug.html" ) ? file_get_contents( "$data/pages/$slug.html" ) : '' );
}
