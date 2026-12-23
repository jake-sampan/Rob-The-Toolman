<?php get_header(); ?>
<div class="shop-head">
	<div class="wrap">
		<h1><?php the_title(); ?></h1>
		<nav class="pills" aria-label="Product groups">
			<?php foreach ( RTT_GROUPS as $slug => $g ) : if ( rtt_products( $slug ) ) : ?>
				<a href="#<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $g[1] ); ?></a>
			<?php endif; endforeach; ?>
		</nav>
		<?php rtt_search( 'q-shop' ); ?>
	</div>
</div>
<div class="wrap shop">
	<?php foreach ( RTT_GROUPS as $slug => $g ) : if ( rtt_products( $slug ) ) : ?>
	<section class="group" id="<?php echo esc_attr( $slug ); ?>">
		<h2><?php echo esc_html( $g[1] ); ?></h2>
		<p><?php echo esc_html( $g[2] ); ?></p>
		<?php rtt_cards( rtt_products( $slug ) ); ?>
	</section>
	<?php endif; endforeach; ?>
</div>
<?php get_footer();
