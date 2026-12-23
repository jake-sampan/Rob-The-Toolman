<?php get_header(); ?>
<div class="wrap shop">
	<?php if ( is_product() ) { woocommerce_breadcrumb(); } else { rtt_search( 'q-shop' ); } ?>
	<?php woocommerce_content(); ?>
</div>
<?php get_footer();
