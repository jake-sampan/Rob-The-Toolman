<?php
defined( 'ABSPATH' ) || exit;
get_header();
$img      = get_template_directory_uri() . '/assets/img/';
$ladders  = rtt_by_steps( 'ladders' );
$packages = rtt_by_steps( 'diy-packages' );
$metres   = fn( $p, $name ) => (float) $p->get_attribute( $name );

// Only sizes with published measurements can be drawn to scale.
$scaled = array_filter( $ladders, fn( $p ) => $metres( $p, 'Extended length' ) > 0 );
$start  = array_key_last( $scaled );
?>
<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy">
			<h1>One ladder replaces a garage full.</h1>
			<p class="lede">The Super Ladder folds down for the back seat, then locks out as a step ladder, an extension ladder or half a scaffold.</p>
			<?php if ( $scaled ) : ?>
			<form class="picker">
				<fieldset>
					<legend>Size</legend>
					<?php foreach ( $scaled as $steps => $p ) : ?>
						<label><input type="radio" name="size" value="<?php echo esc_attr( $steps ); ?>" <?php checked( $steps, $start ); ?>
							data-folded="<?php echo esc_attr( $metres( $p, 'Folded length' ) ); ?>"
							data-aframe="<?php echo esc_attr( $metres( $p, 'A-frame height' ) ); ?>"
							data-extended="<?php echo esc_attr( $metres( $p, 'Extended length' ) ); ?>"
							data-trestle="1.5"><span><?php echo esc_html( $steps ); ?> step</span></label>
					<?php endforeach; ?>
				</fieldset>
				<fieldset>
					<legend>Set up as</legend>
					<?php foreach ( array( 'folded' => 'Folded', 'aframe' => 'A-frame', 'extended' => 'Extension', 'trestle' => 'Trestles' ) as $k => $label ) : ?>
						<label><input type="radio" name="shape" value="<?php echo esc_attr( $k ); ?>" <?php checked( $k, 'extended' ); ?>><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
				<p class="need" hidden>Trestles need the joiners and the extendable plank. Both come in the DIY package or on their own.</p>
			</form>
			<?php foreach ( $scaled as $steps => $p ) : ?>
				<div class="hero-buy" data-size="<?php echo esc_attr( $steps ); ?>" <?php echo $steps === $start ? '' : 'hidden'; ?>>
					<span class="price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
					<?php rtt_buy( $p, 'Add ' . $steps . ' step to cart' ); ?>
					<a href="<?php echo esc_url( $p->get_permalink() ); ?>">Full details</a>
				</div>
			<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<?php if ( $scaled ) : ?>
		<div class="stage" style="--m:<?php echo esc_attr( $metres( $scaled[ $start ], 'Extended length' ) ); ?>">
			<div class="rule" aria-hidden="true"><?php for ( $m = 0; $m <= 6; $m++ ) : ?><i style="--at:<?php echo (int) $m; ?>"><?php echo (int) $m; ?> m</i><?php endfor; ?></div>
			<?php foreach ( array( 'folded' => array( 128, 927 ), 'aframe' => array( 536, 840 ), 'extended' => array( 199, 992 ), 'trestle' => array( 946, 512 ) ) as $k => $wh ) : ?>
				<img class="<?php echo 'extended' === $k ? 'on' : ''; ?>" data-shape="<?php echo esc_attr( $k ); ?>" src="<?php echo esc_url( $img . $k . '.webp' ); ?>" width="<?php echo (int) $wh[0]; ?>" height="<?php echo (int) $wh[1]; ?>" alt="">
			<?php endforeach; ?>
			<output class="reading" aria-live="polite"><?php echo esc_html( $scaled[ $start ]->get_attribute( 'Extended length' ) ); ?></output>
		</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $ladders ) : ?>
<section class="wrap sizes">
	<h2>Pick your size</h2>
	<p class="sub">Buy the ladder on its own, or as a DIY package with the extras in the box.</p>
	<div class="size-grid">
		<?php foreach ( $ladders as $steps => $p ) : ?>
		<article>
			<h3><?php echo esc_html( $steps ); ?> step</h3>
			<?php
			// The 4 and 5 step product photos show package extras, so use plain ladder shots here.
			if ( is_file( get_template_directory() . "/assets/img/size-$steps.webp" ) ) {
				printf( '<img src="%s" width="640" height="640" loading="lazy" alt="%s">', esc_url( $img . "size-$steps.webp" ), esc_attr( $p->get_name() ) );
			} else {
				echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore
			}
			?>
			<?php if ( isset( $scaled[ $steps ] ) ) : ?>
			<dl>
				<?php foreach ( array( 'Folded length' => 'Folded', 'A-frame height' => 'A-frame', 'Extended length' => 'Extended', 'Weight' => 'Weight', 'Load rating' => 'Rated to' ) as $a => $label ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $p->get_attribute( $a ) ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<?php else : ?>
			<p class="ask">Call <a href="tel:<?php echo esc_attr( str_replace( ' ', '', RTT_PHONE ) ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a> for measurements.</p>
			<?php endif; ?>
			<?php foreach ( array( 'Ladder only' => $p, 'DIY package' => $packages[ $steps ] ?? null ) as $label => $item ) : if ( $item ) : ?>
			<div class="option">
				<a href="<?php echo esc_url( $item->get_permalink() ); ?>"><?php echo esc_html( $label ); ?></a>
				<span class="price"><?php echo wp_kses_post( $item->get_price_html() ); ?></span>
				<?php rtt_buy( $item ); ?>
			</div>
			<?php endif; endforeach; ?>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="package">
	<div class="wrap package-grid">
		<div>
			<h2>What the DIY package adds</h2>
			<p>Everything below comes with the 4 step and 5 step packages.</p>
			<ul>
				<li><b>Extendable plank</b> Rests across two trestles. Rated to 250 kg.</li>
				<li><b>Joiners</b> Split one ladder into two trestles.</li>
				<li><b>Two stand-on platforms</b> Stand flat instead of on a rung, or park your tools.</li>
				<li><b>Two ladder levellers</b> Up to 60 cm extra on a leg for stairs and slopes.</li>
				<li><b>Wall brace</b> Holds the ladder 30 or 60 cm off the wall and gutter.</li>
				<li><b>Four Super Wrenches</b> 4, 6, 8 and 10 inch.</li>
			</ul>
			<a class="button" href="<?php echo esc_url( rtt_cat_url( 'diy-packages' ) ); ?>">See DIY packages</a>
		</div>
		<div class="video"><iframe src="https://www.youtube-nocookie.com/embed/u8Rx2meIrD4?rel=0" title="Video: Rob the Toolman Super Ladder" loading="lazy" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
	</div>
</section>

<section class="wrap row">
	<h2>Add to a ladder you own</h2>
	<?php rtt_product_grid( 'ladder-extras' ); ?>
</section>
<section class="wrap row">
	<h2>Tools for the box</h2>
	<?php rtt_product_grid( 'tools' ); ?>
</section>
<?php get_footer();
