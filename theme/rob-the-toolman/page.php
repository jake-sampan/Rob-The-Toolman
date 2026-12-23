<?php
get_header();
the_post();
$policies = array( 'refund-policy' => 'Refunds', 'terms-and-conditions' => 'Terms', 'privacy-policy' => 'Privacy' );
$slug     = get_post_field( 'post_name' );
$text     = apply_filters( 'the_content', get_the_content() );
$intro    = '';

// Pages from the old site open with their own h1 and a one-line intro. Both move to the header.
$text = preg_replace_callback( '~^\s*<h1[^>]*>.*?</h1>\s*(?:<p>(.*?)</p>)?~s', function ( $m ) use ( &$intro ) {
	$intro = $m[1] ?? '';
	return '';
}, $text );

// Each section heading gets an id and becomes a rung on the contents ladder.
$rungs = array();
$level = str_contains( $text, '<h2' ) ? 'h2' : 'h3';
$text  = preg_replace_callback( "~<$level\b[^>]*>(.*?)</$level>~s", function ( $m ) use ( &$rungs ) {
	$name = trim( wp_strip_all_tags( $m[1] ) );
	$id   = sanitize_title( $name );
	if ( ! $id || isset( $rungs[ $id ] ) ) {
		$id = 'section-' . ( count( $rungs ) + 1 );
	}
	$rungs[ $id ] = $name;
	return '<h2 id="' . esc_attr( $id ) . '">' . $m[1] . '</h2>';
}, $text );
?>
<div class="shop-head">
	<div class="wrap">
		<h1><?php the_title(); ?></h1>
		<?php if ( $intro ) : ?><p class="intro"><?php echo wp_kses_post( $intro ); ?></p><?php endif; ?>
		<?php if ( isset( $policies[ $slug ] ) ) : ?>
		<nav class="pills" aria-label="Policies">
			<?php foreach ( $policies as $s => $name ) : ?>
				<a href="<?php echo esc_url( home_url( "/$s/" ) ); ?>" <?php echo $s === $slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $name ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php endif; ?>
	</div>
</div>
<div class="wrap page-body <?php echo count( $rungs ) > 2 ? 'reading-page' : 'short-page'; ?>">
	<?php if ( count( $rungs ) > 2 ) : ?>
	<nav class="rungs" aria-label="On this page">
		<details>
			<summary>On this page</summary>
			<ol>
				<?php foreach ( $rungs as $id => $name ) : ?>
				<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $name ); ?></a></li>
				<?php endforeach; ?>
			</ol>
		</details>
	</nav>
	<?php endif; ?>
	<div class="entry">
		<?php echo $text; // phpcs:ignore -- already through the_content. ?>
		<?php if ( 'refund-policy' === $slug ) : ?>
		<p><a class="button" href="<?php echo esc_url( rtt_mail( 'Problem with my order', "What I bought:\r\nRoughly when:\r\nWhat went wrong:" ) ); ?>">Email about a problem</a></p>
		<?php endif; ?>
	</div>
</div>
<?php get_footer();
