<?php get_header(); ?>
<div class="wrap shop">
	<?php if ( is_product() ) { woocommerce_breadcrumb(); } ?>
	<?php woocommerce_content(); ?>
</div>
<?php get_footer();
