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
		<nav class="site-nav" aria-label="Main">
			<ul>
				<?php foreach ( RTT_GROUPS as $slug => $g ) : ?>
					<li><a href="<?php echo esc_url( rtt_shop_url( $slug ) ); ?>" <?php echo is_page_template( 'product.php' ) && get_post_meta( get_the_ID(), 'rtt_group', true ) === $slug ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $g[0] ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" <?php echo is_page( 'contact' ) ? 'aria-current="page"' : ''; ?>>Contact</a></li>
			</ul>
		</nav>
		<?php rtt_search( 'q' ); ?>
		<a class="phone" href="<?php echo esc_attr( rtt_tel() ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>
	</div>
</header>
<main id="main">
