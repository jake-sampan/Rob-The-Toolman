<?php
defined( 'ABSPATH' ) || exit;
get_header();
$img      = get_template_directory_uri() . '/assets/img/';
$tel      = str_replace( ' ', '', RTT_PHONE );
$ladders  = rtt_by_steps( 'ladders' );
$packages = rtt_by_steps( 'diy-packages' );
$extras   = array();
foreach ( rtt_products( 'ladder-extras' ) as $p ) {
	$extras[ rtt_key( $p ) ] = $p;
}
$spec = fn( $p, $name ) => $p ? $p->get_attribute( $name ) : '';
$l4   = $ladders[4] ?? null;
$l5   = $ladders[5] ?? null;

// Each job: tab label, height shown in the drawing, advice, and the products to buy for it.
$jobs = array(
	'light'   => array( 'Change a light', $spec( $l4, 'A-frame height' ), 'Use it as an A-frame', 'Stands on its own in the middle of a room. The 4 step is the light one to carry, at ' . $spec( $l4, 'Weight' ) . '.', '4 step ladder', array( $l4 ) ),
	'stairs'  => array( 'Paint the stairwell', 'Each side locks at its own length', 'Set one side shorter', 'Lock each side on a different rung and it stands level across the stairs.', '4 step ladder', array( $l4 ) ),
	'ceiling' => array( 'Paint a ceiling', 'Up to 1.5 m', 'Split it into two trestles', 'Slide the outer legs off, add the joiners and rest the plank between. The package has all of it.', '4 step DIY package', array( $packages[4] ?? null ) ),
	'gutters' => array( 'Clear the gutters', $spec( $l5, 'Extended length' ), 'Lock it out straight', 'The 5 step reaches a second storey. The wall brace holds it off the gutter so nothing gets crushed.', '5 step ladder and wall brace', array( $l5, $extras['wall-brace'] ?? null ) ),
	'car'     => array( 'Take it in the car', $spec( $l4, 'Folded length' ), 'Fold it up', 'The 4 step folds short enough for the back seat of a car.', '4 step ladder', array( $l4 ) ),
);
$jobs  = array_filter( $jobs, fn( $j ) => count( $j[5] ) === count( array_filter( $j[5] ) ) );
$first = isset( $jobs['gutters'] ) ? 'gutters' : array_key_first( $jobs );
?>
<?php if ( $jobs ) : ?>
<section class="hero" data-job="<?php echo esc_attr( $first ); ?>">
	<h1>Pick a job. Watch one ladder do it.</h1>
	<fieldset class="jobs">
		<legend class="screen-reader-text">Job</legend>
		<?php foreach ( $jobs as $k => $j ) : ?>
			<label><input type="radio" name="job" value="<?php echo esc_attr( $k ); ?>" data-label="<?php echo esc_attr( $j[1] ); ?>" <?php checked( $k, $first ); ?>><span><?php echo esc_html( $j[0] ); ?></span></label>
		<?php endforeach; ?>
	</fieldset>
	<div class="stage">
		<?php readfile( get_template_directory() . '/assets/scene.svg' ); ?>
		<span class="reading" aria-hidden="true"></span>
	</div>
	<div class="answers" aria-live="polite">
		<?php foreach ( $jobs as $k => $j ) : list( , , $how, $why, $kit, $items ) = $j; ?>
		<div class="answer" data-job="<?php echo esc_attr( $k ); ?>" <?php echo $k === $first ? '' : 'hidden'; ?>>
			<h2><?php echo esc_html( $how ); ?></h2>
			<p><?php echo esc_html( $why ); ?></p>
			<div class="buy">
				<span class="kit"><a href="<?php echo esc_url( $items[0]->get_permalink() ); ?>"><?php echo esc_html( $kit ); ?></a>
				<span class="price"><?php echo wp_kses_post( wc_price( array_sum( array_map( 'wc_get_price_to_display', $items ) ) ) ); ?></span></span>
				<?php
				if ( 1 === count( $items ) ) {
					rtt_buy( $items[0] );
				} elseif ( $items[0]->is_in_stock() && $items[1]->is_in_stock() ) {
					printf( '<button type="button" class="button add-kit" data-ids="%s">Add both to cart</button>', esc_attr( implode( ',', array_map( fn( $p ) => $p->get_id(), $items ) ) ) );
				}
				?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $ladders ) : ?>
<section class="wrap sizes" id="sizes">
	<div class="sizes-head">
		<h2>Which size?</h2>
		<?php if ( $packages ) : ?>
		<fieldset class="switch">
			<legend class="screen-reader-text">Show prices for</legend>
			<label><input type="radio" name="kit" value="only" checked><span>Ladder only</span></label>
			<label><input type="radio" name="kit" value="package"><span>DIY package</span></label>
		</fieldset>
		<?php endif; ?>
	</div>
	<p class="sub for-only">Same ladder, three lengths. Rated to <?php echo esc_html( $spec( $l5 ?? $l4, 'Load rating' ) ); ?>.</p>
	<p class="sub for-package">The ladder plus a plank, joiners, two platforms, two levellers, a wall brace and four Super Wrenches.</p>
	<div class="size-grid">
		<?php
		$best = array( 4 => 'Single storey homes', 5 => 'Single or double storey homes', 6 => 'Two-storey homes' );
		foreach ( $ladders as $steps => $p ) :
			$long = $spec( $p, 'Extended length' );
			?>
		<article>
			<?php
			// The 4 and 5 step product photos show package extras, so use plain ladder shots here.
			if ( is_file( get_template_directory() . "/assets/img/size-$steps.webp" ) ) {
				printf( '<img src="%s" width="640" height="640" loading="lazy" alt="">', esc_url( $img . "size-$steps.webp" ) );
			} else {
				echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore
			}
			?>
			<div class="size-copy">
				<h3><?php echo esc_html( $steps ); ?> step</h3>
				<p><?php echo esc_html( $best[ $steps ] ?? '' ); ?></p>
				<?php if ( $long ) : ?>
				<dl>
					<?php foreach ( array( 'Extended length' => 'Extended', 'A-frame height' => 'A-frame', 'Folded length' => 'Folded', 'Weight' => 'Weight' ) as $a => $label ) : ?>
						<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $spec( $p, $a ) ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php else : ?>
				<p class="ask">Call <a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a> for measurements.</p>
				<?php endif; ?>
			</div>
			<?php foreach ( array( 'only' => $p, 'package' => $packages[ $steps ] ?? null ) as $k => $item ) : if ( $item ) : ?>
			<div class="buy for-<?php echo esc_attr( $k ); ?>">
				<span class="kit"><span class="price"><?php echo wp_kses_post( $item->get_price_html() ); ?></span>
				<a href="<?php echo esc_url( $item->get_permalink() ); ?>">Full details<span class="screen-reader-text">: <?php echo esc_html( $item->get_name() ); ?></span></a></span>
				<?php rtt_buy( $item ); ?>
			</div>
			<?php endif; endforeach; ?>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php
if ( $extras ) :
	// Where each part sits in the photo (percent), and what it does.
	$parts = array(
		'stand-on-platform' => array( 53.1, 37.2, 'Stand flat instead of on a rung.' ),
		'ladder-levelers'   => array( 74, 88, 'Up to 60 cm more on one leg for slopes and steps.' ),
		'wall-brace'        => array( 34.6, 91.2, 'Holds the ladder 30 or 60 cm off the wall.' ),
		'joiners'           => array( 23.2, 79.5, 'Turn one ladder into two trestles.' ),
		'adjustable-plank'  => array( 91, 49, 'Rests across the trestles. Rated to 250 kg.' ),
	);
	?>
<section class="extras">
	<div class="wrap extras-grid">
		<div class="extras-copy">
			<h2>Already own one? Add a part.</h2>
			<ul>
				<?php foreach ( array_intersect_key( array_replace( $parts, $extras ), $extras ) as $k => $p ) : ?>
				<li data-part="<?php echo esc_attr( $k ); ?>">
					<div><a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
					<p><?php echo esc_html( $parts[ $k ][2] ?? '' ); ?></p></div>
					<span class="price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
					<?php rtt_buy( $p, 'Add' ); ?>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="parts">
			<img src="<?php echo esc_url( $img ); ?>extras.webp" width="1270" height="955" loading="lazy" alt="Super Ladder with stand on platforms, a leveller, joiners, wall brace and plank">
			<?php foreach ( array_intersect_key( $parts, $extras ) as $k => $pt ) : ?>
				<button type="button" class="dot" data-part="<?php echo esc_attr( $k ); ?>" style="left:<?php echo (float) $pt[0]; ?>%;top:<?php echo (float) $pt[1]; ?>%"><span class="screen-reader-text">Show <?php echo esc_html( $extras[ $k ]->get_name() ); ?></span></button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="wrap proof">
	<div class="video"><iframe src="https://www.youtube-nocookie.com/embed/u8Rx2meIrD4?rel=0" title="Video: Rob the Toolman Super Ladder" loading="lazy" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
	<div>
		<h2>Lifetime warranty at home. Five years on the tools.</h2>
		<p>Every Super Ladder is covered for life in residential use, and for five years in trade use.</p>
		<p>Want to talk it through first? Call <a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>.</p>
	</div>
</section>

<section class="wrap row">
	<h2>Tools worth keeping in the ute</h2>
	<?php rtt_product_grid( 'tools' ); ?>
</section>
<?php get_footer();
