<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/fonts/archivo.woff2" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap bar">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo.webp" width="520" height="305" alt="Rob The Toolman, home"></a>
		<form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="q">Search products</label>
			<input id="q" type="search" name="s" placeholder="Search ladders and tools" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
			<input type="hidden" name="post_type" value="product">
			<button>Search</button>
		</form>
		<a class="phone" href="tel:<?php echo esc_attr( str_replace( ' ', '', RTT_PHONE ) ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>
		<?php echo rtt_cart_link(); // phpcs:ignore -- escaped in the function. ?>
	</div>
	<nav class="site-nav" aria-label="Main">
		<ul class="wrap">
			<?php foreach ( RTT_NAV as $slug => $label ) : ?>
				<li><a href="<?php echo esc_url( rtt_cat_url( $slug ) ); ?>" <?php echo is_product_category( $slug ) ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" <?php echo is_page( 'contact' ) ? 'aria-current="page"' : ''; ?>>Contact</a></li>
		</ul>
	</nav>
</header>
<main id="main">
