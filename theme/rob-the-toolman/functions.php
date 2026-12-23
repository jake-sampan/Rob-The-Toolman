<?php
defined( 'ABSPATH' ) || exit;

const RTT_PHONE   = '1800 877 939';
const RTT_EMAIL   = 'info@robthetoolman.com.au';
const RTT_ADDRESS = '24/4–6 Hamley Rd, Mount Kuring-gai NSW 2080';
const RTT_MAP     = 'https://maps.app.goo.gl/k9j5vUhqZXgqBy3b8';
const RTT_NAV     = array(
	'ladders'       => 'Ladders',
	'diy-packages'  => 'Packages',
	'ladder-extras' => 'Extras',
	'tools'         => 'Tools',
);

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 500, 'single_image_width' => 900 ) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'rtt', $uri . '/style.css', array( 'woocommerce-general' ), filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'wc-cart-fragments' );
	wp_enqueue_script( 'wc-add-to-cart' );
	if ( is_front_page() ) {
		wp_enqueue_script( 'rtt-home', $uri . '/assets/home.js', array( 'wc-add-to-cart' ), filemtime( $dir . '/assets/home.js' ), array( 'strategy' => 'defer' ) );
	}
} );

/** Shop URL for a category, or the whole shop if the category has not been created yet. */
function rtt_cat_url( $slug ) {
	$url = get_term_link( $slug, 'product_cat' );
	return is_wp_error( $url ) ? wc_get_page_permalink( 'shop' ) : $url;
}

function rtt_products( $category ) {
	return wc_get_products( array(
		'category'   => array( $category ),
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => -1,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	) );
}

/** Ladders in one category, keyed by their "Steps" attribute. */
function rtt_by_steps( $category ) {
	$out = array();
	foreach ( rtt_products( $category ) as $p ) {
		if ( $p->get_attribute( 'Steps' ) ) {
			$out[ $p->get_attribute( 'Steps' ) ] = $p;
		}
	}
	return $out;
}

/** WooCommerce's own add-to-cart button for any product. */
function rtt_buy( $product, $label = 'Add to cart' ) {
	$ajax = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	printf(
		'<a href="%s" data-quantity="1" data-product_id="%d" class="button %s" aria-label="%s" rel="nofollow">%s</a>',
		esc_url( $product->add_to_cart_url() ),
		(int) $product->get_id(),
		$ajax ? 'add_to_cart_button ajax_add_to_cart' : '',
		esc_attr( $label . ': ' . $product->get_name() ),
		esc_html( $ajax ? $label : $product->add_to_cart_text() )
	);
}

function rtt_product_grid( $category ) {
	$products = rtt_products( $category );
	if ( ! $products ) {
		return;
	}
	wc_set_loop_prop( 'columns', 4 );
	woocommerce_product_loop_start();
	foreach ( $products as $p ) {
		$GLOBALS['post'] = get_post( $p->get_id() );
		setup_postdata( $GLOBALS['post'] );
		wc_get_template_part( 'content', 'product' );
	}
	woocommerce_product_loop_end();
	wp_reset_postdata();
}

/** Product slug without the "-2" WordPress adds to duplicates, so local and live slugs match. */
function rtt_key( $product ) {
	return preg_replace( '/-\d+$/', '', $product->get_slug() );
}

function rtt_search( $id ) {
	?>
	<form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>">Search products</label>
		<input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" placeholder="Search products" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
		<input type="hidden" name="post_type" value="product">
		<button>Search</button>
	</form>
	<?php
}

function rtt_cart_link() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return sprintf(
		'<a class="cart-link" href="%s">Cart <span class="cart-count" aria-hidden="true">%d</span><span class="screen-reader-text">%s</span></a>',
		esc_url( wc_get_cart_url() ),
		$n,
		esc_html( sprintf( _n( '%d item', '%d items', $n, 'rob-the-toolman' ), $n ) )
	);
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['a.cart-link'] = rtt_cart_link();
	return $f;
} );

// Shop defaults: four across, our own order, every product on one page.
add_filter( 'loop_shop_columns', fn() => 4 );
add_filter( 'loop_shop_per_page', fn() => 24 );
add_filter( 'woocommerce_output_related_products_args', fn( $a ) => array_merge( $a, array( 'posts_per_page' => 4, 'columns' => 4 ) ) );

// A buyer unsure about size should see the phone number next to the buy button.
add_action( 'woocommerce_single_product_summary', function () {
	printf( '<p class="ask">Not sure it suits your job? Call <a href="tel:%s">%s</a>.</p>', esc_attr( str_replace( ' ', '', RTT_PHONE ) ), esc_html( RTT_PHONE ) );
}, 35 );
