<?php get_header(); ?>
<div class="shop-head">
	<div class="wrap">
		<h1>Results for “<?php echo esc_html( get_search_query( false ) ); ?>”</h1>
		<?php rtt_search( 'q-shop' ); ?>
	</div>
</div>
<div class="wrap shop">
	<?php if ( $posts ) : ?>
		<?php rtt_cards( array_map( 'rtt_product', $posts ) ); ?>
	<?php else : ?>
		<p>No products match that. <a href="<?php echo esc_url( rtt_shop_url() ); ?>">See all products</a>, or call <a href="<?php echo esc_attr( rtt_tel() ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>.</p>
	<?php endif; ?>
</div>
<?php get_footer();
