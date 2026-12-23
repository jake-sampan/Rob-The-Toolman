<?php
get_header();
echo '<div class="wrap page-body">';
while ( have_posts() ) {
	the_post();
	$content = apply_filters( 'the_content', get_the_content() );
	// Pages carried over from the old site already contain their own h1.
	if ( false === stripos( $content, '<h1' ) ) {
		the_title( '<h1>', '</h1>' );
	}
	echo '<div class="entry">' . $content . '</div>'; // phpcs:ignore
}
if ( ! have_posts() && ! $wp_query->post_count ) {
	echo '<h1>Page not found</h1><p>That page has moved or no longer exists. <a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">See all products</a>.</p>';
}
echo '</div>';
get_footer();
