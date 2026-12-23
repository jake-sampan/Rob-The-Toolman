<?php
defined( 'ABSPATH' ) || exit;

const RTT_PHONE   = '1800 877 939';
const RTT_EMAIL   = 'info@robthetoolman.com.au';
const RTT_ADDRESS = '24/4–6 Hamley Rd, Mount Kuring-gai NSW 2080';
const RTT_MAP     = 'https://maps.app.goo.gl/k9j5vUhqZXgqBy3b8';
// Product groups in shop order: menu label, heading, and the line under it.
const RTT_GROUPS  = array(
	'ladders'       => array( 'Ladders', 'Ladders', 'Same ladder, three lengths.' ),
	'diy-packages'  => array( 'Packages', 'DIY packages', 'The ladder with a plank, joiners, platforms, levellers, a wall brace and wrenches.' ),
	'ladder-extras' => array( 'Extras', 'Ladder extras', 'Parts that fit the Super Ladder you already own.' ),
	'tools'         => array( 'Tools', 'Tools', 'Worth keeping in the ute.' ),
);

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails', array( 'page' ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'rtt', $uri . '/style.css', array(), filemtime( $dir . '/style.css' ) );
	if ( is_front_page() || is_page( 'contact' ) || is_page_template( 'product.php' ) ) {
		wp_enqueue_script( 'rtt-ladder', $uri . '/assets/ladder.js', array(), filemtime( $dir . '/assets/ladder.js' ), array( 'strategy' => 'defer' ) );
	}
} );

/* Products are normal pages that use the "Product" template. Price, group and specs come from the box below the editor. */

function rtt_product( $post ) {
	$specs = array();
	foreach ( explode( "\n", (string) get_post_meta( $post->ID, 'rtt_specs', true ) ) as $line ) {
		$pair = array_map( 'trim', explode( ':', $line, 2 ) );
		if ( 2 === count( $pair ) && '' !== $pair[1] ) {
			$specs[ $pair[0] ] = $pair[1];
		}
	}
	return (object) array(
		'id'    => $post->ID,
		'key'   => $post->post_name,
		'name'  => $post->post_title,
		'url'   => get_permalink( $post ),
		'price' => (float) get_post_meta( $post->ID, 'rtt_price', true ),
		'group' => (string) get_post_meta( $post->ID, 'rtt_group', true ),
		'specs' => $specs,
	);
}

/** Published products in page order, keyed by slug. */
function rtt_products( $group ) {
	static $all;
	$all ??= array_map( 'rtt_product', get_posts( array(
		'post_type'   => 'page',
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'meta_key'    => '_wp_page_template',
		'meta_value'  => 'product.php',
	) ) );
	$found = array_filter( $all, fn( $p ) => $p->group === $group );
	return array_combine( array_column( $found, 'key' ), $found );
}

/** Ladders in one group, keyed by their "Steps" spec. */
function rtt_by_steps( $group ) {
	$out = array();
	foreach ( rtt_products( $group ) as $p ) {
		if ( isset( $p->specs['Steps'] ) ) {
			$out[ $p->specs['Steps'] ] = $p;
		}
	}
	return $out;
}

function rtt_shop_url( $group = '' ) {
	return home_url( '/shop/' . ( $group ? "#$group" : '' ) );
}

/** "$1,600", or a prompt to call if the price is not filled in. */
function rtt_price( ...$products ) {
	$prices = array_column( $products, 'price' );
	$sum    = array_sum( $prices );
	return in_array( 0.0, $prices, true ) ? 'Call for price' : '$' . number_format( $sum, floor( $sum ) === $sum ? 0 : 2 );
}

function rtt_tel() {
	return 'tel:' . str_replace( ' ', '', RTT_PHONE );
}

/** An email link that opens with the questions Rob needs answered. */
function rtt_mail( $subject, $body ) {
	return 'mailto:' . RTT_EMAIL . '?subject=' . rawurlencode( $subject ) . '&body=' . rawurlencode( "Hi Rob,\r\n\r\n$body\r\n\r\nMy name:\r\nPhone:\r\n" );
}

/** Call and email buttons. The email already names the products. */
function rtt_order( ...$products ) {
	$names = implode( ' and ', array_column( $products, 'name' ) );
	$mail  = rtt_mail( "Order: $names", "I'd like to order: $names (" . rtt_price( ...$products ) . ").\r\nDelivery address:" );
	printf(
		'<div class="order"><a class="button" href="%s">Call %s</a><a class="button quiet" href="%s">Email to order</a></div>',
		esc_attr( rtt_tel() ),
		esc_html( RTT_PHONE ),
		esc_url( $mail )
	);
}

/** Folded length, A-frame height and extended length in cm for the drawing, or '' if any is unknown. */
function rtt_size( $product ) {
	$cm = array_map( fn( $a ) => (int) round( 100 * (float) ( $product->specs[ $a ] ?? 0 ) ), array( 'Folded length', 'A-frame height', 'Extended length' ) );
	return in_array( 0, $cm, true ) ? '' : implode( ',', $cm );
}

function rtt_measures( $product ) {
	if ( ! rtt_size( $product ) ) {
		printf( '<p class="ask">Call <a href="%s">%s</a> for measurements.</p>', esc_attr( rtt_tel() ), esc_html( RTT_PHONE ) );
		return;
	}
	echo '<dl class="measures">';
	foreach ( array( 'Extended length' => 'Extended', 'A-frame height' => 'A-frame', 'Folded length' => 'Folded', 'Weight' => 'Weight' ) as $a => $label ) {
		if ( isset( $product->specs[ $a ] ) ) {
			printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $label ), esc_html( $product->specs[ $a ] ) );
		}
	}
	echo '</dl>';
}

function rtt_image( $product ) {
	// The ladder-only photos show package extras, so cards use plain ladder shots kept in the theme.
	// A package with no photo of its own gets the same shot.
	$file = '/assets/img/size-' . (int) ( $product->specs['Steps'] ?? 0 ) . '.webp';
	if ( ( 'ladders' === $product->group || ! has_post_thumbnail( $product->id ) ) && is_file( get_template_directory() . $file ) ) {
		return sprintf( '<img src="%s" width="640" height="640" loading="lazy" alt="">', esc_url( get_template_directory_uri() . $file ) );
	}
	return get_the_post_thumbnail( $product->id, 'medium_large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 600px) 45vw, 400px' ) );
}

function rtt_cards( $products ) {
	echo '<ul class="products">';
	foreach ( $products as $p ) {
		// The one fact that tells similar products apart.
		$fact = '';
		foreach ( array( 'Extended length' => 'Extends to %s', 'Adds' => '%s more on one leg', 'Stand-off' => '%s off the wall', 'Load rating' => 'Rated to %s', 'Sizes' => '%s', 'Temperature' => '%s', 'Weight' => 'Weighs %s' ) as $name => $text ) {
			if ( isset( $p->specs[ $name ] ) ) {
				$fact = sprintf( $text, $p->specs[ $name ] );
				break;
			}
		}
		printf( '<li><a href="%s">%s<h3>%s</h3><span class="fact">%s</span><span class="price">%s</span></a></li>', esc_url( $p->url ), rtt_image( $p ), esc_html( $p->name ), esc_html( $fact ), esc_html( rtt_price( $p ) ) ); // phpcs:ignore
	}
	echo '</ul>';
}

function rtt_search( $id ) {
	?>
	<form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>">Search products</label>
		<input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" placeholder="Search products" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
		<button>Search</button>
	</form>
	<?php
}

// Search finds products only.
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
		$q->set( 'post_type', 'page' );
		$q->set( 'meta_key', '_wp_page_template' );
		$q->set( 'meta_value', 'product.php' );
		$q->set( 'posts_per_page', -1 );
	}
} );

// Old WooCommerce addresses go to the matching part of the shop page.
add_action( 'template_redirect', function () {
	$path = explode( '/', trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) );
	if ( is_page( 'product' ) || ( is_404() && in_array( $path[0], array( 'product-category', 'cart', 'checkout', 'my-account' ), true ) ) ) {
		$group = end( $path );
		wp_safe_redirect( rtt_shop_url( isset( RTT_GROUPS[ $group ] ) ? $group : '' ), 301 );
		exit;
	}
} );

/* Editing: a "Product details" box on every page that uses the Product template. */

add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( 'product.php' === get_page_template_slug( $post ) ) {
		add_meta_box( 'rtt', 'Product details', 'rtt_details_box', 'page', 'normal', 'high' );
	}
} );

function rtt_details_box( $post ) {
	wp_nonce_field( 'rtt_details', 'rtt_nonce' );
	$group = get_post_meta( $post->ID, 'rtt_group', true );
	?>
	<p><label>Price in dollars<br><input type="number" step="0.01" min="0" name="rtt_price" value="<?php echo esc_attr( get_post_meta( $post->ID, 'rtt_price', true ) ); ?>"></label></p>
	<p><label>Group<br><select name="rtt_group">
		<?php foreach ( RTT_GROUPS as $slug => $g ) : ?>
			<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $slug, $group ); ?>><?php echo esc_html( $g[1] ); ?></option>
		<?php endforeach; ?>
	</select></label></p>
	<p><label>Specs, one per line, like <code>Weight: 15 kg</code><br><textarea name="rtt_specs" rows="8" class="large-text"><?php echo esc_textarea( get_post_meta( $post->ID, 'rtt_specs', true ) ); ?></textarea></label></p>
	<p>Ladders also need Steps, Folded length, A-frame height and Extended length (in metres). The moving drawing is built from them.</p>
	<?php
}

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['rtt_nonce'], $_POST['rtt_price'], $_POST['rtt_group'], $_POST['rtt_specs'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rtt_nonce'] ), 'rtt_details' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	update_post_meta( $id, 'rtt_price', max( 0, (float) $_POST['rtt_price'] ) );
	if ( isset( RTT_GROUPS[ $_POST['rtt_group'] ] ) ) {
		update_post_meta( $id, 'rtt_group', sanitize_key( $_POST['rtt_group'] ) );
	}
	update_post_meta( $id, 'rtt_specs', sanitize_textarea_field( $_POST['rtt_specs'] ) );
} );
