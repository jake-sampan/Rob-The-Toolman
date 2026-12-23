<?php get_header(); the_post(); ?>
<div class="wrap page-body contact">
	<h1>Contact</h1>
	<p>Ask about sizes, extras or an order.</p>
	<dl>
		<div><dt>Call</dt><dd><a class="big" href="tel:<?php echo esc_attr( str_replace( ' ', '', RTT_PHONE ) ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a></dd></div>
		<div><dt>Email</dt><dd><a href="mailto:<?php echo esc_attr( RTT_EMAIL ); ?>"><?php echo esc_html( RTT_EMAIL ); ?></a></dd></div>
		<div><dt>Address</dt><dd><a href="<?php echo esc_url( RTT_MAP ); ?>"><?php echo esc_html( RTT_ADDRESS ); ?></a></dd></div>
	</dl>
	<?php the_content(); ?>
</div>
<?php get_footer();
