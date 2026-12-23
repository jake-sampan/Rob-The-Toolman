<?php
defined( 'ABSPATH' ) || exit;
get_header();
$img      = get_template_directory_uri() . '/assets/img/';
$tel      = str_replace( ' ', '', RTT_PHONE );
$ladders  = rtt_by_steps( 'ladders' );
$packages = rtt_by_steps( 'diy-packages' );
$extras   = rtt_products( 'ladder-extras' );
$spec = fn( $p, $name ) => $p->specs[ $name ] ?? '';
$l4   = $ladders[4] ?? null;
$l5   = $ladders[5] ?? null;

// Each job: tab label, height shown in the drawing, advice, and the products to buy for it.
$jobs = array(
	'light'   => array( 'Change a light', $spec( $l4, 'A-frame height' ), 'Use it as an A-frame', 'Stands on its own in the middle of a room. The 4 step is the light one to carry, at ' . $spec( $l4, 'Weight' ) . '.', '4 step ladder', array( $l4 ) ),
	'stairs'  => array( 'Paint the stairwell', 'Each side locks at its own length', 'Set one side shorter', 'Lock each side on a different rung and it stands level across the stairs.', '4 step ladder', array( $l4 ) ),
	'ceiling' => array( 'Paint a ceiling', 'Up to 1.5 m', 'Split it into two trestles', 'Slide the outer legs off, add the joiners and rest the plank between. The package has all of it.', '4 step DIY package', array( $packages[4] ?? null ) ),
	'gutters' => array( 'Clear the gutters', $spec( $l5, 'Extended length' ), 'Lock it out straight', 'The 5 step reaches a second storey. The wall brace holds it off the gutter so nothing gets crushed.', '5 step ladder and wall brace', array( $l5, $extras['wall-brace'] ?? null ), true ),
	'car'     => array( 'Take it in the car', $spec( $l4, 'Folded length' ), 'Fold it up', 'The 4 step folds short enough for the back seat of a car.', '4 step ladder', array( $l4 ) ),
);
$jobs  = array_filter( $jobs, fn( $j ) => count( $j[5] ) === count( array_filter( $j[5] ) ) && rtt_size( $j[5][0] ) );
$first = isset( $jobs['gutters'] ) ? 'gutters' : array_key_first( $jobs );
?>
<?php
if ( $jobs ) {
	get_template_part( 'parts/picker', null, array( 'title' => 'Pick a job. Watch one ladder do it.', 'first' => $first, 'jobs' => $jobs ) );
}
?>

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
			?>
		<article>
			<?php echo rtt_image( $p ); // phpcs:ignore ?>
			<div class="size-copy">
				<h3><?php echo esc_html( $steps ); ?> step</h3>
				<p><?php echo esc_html( $best[ $steps ] ?? '' ); ?></p>
				<?php rtt_measures( $p ); ?>
			</div>
			<?php foreach ( array( 'only' => $p, 'package' => $packages[ $steps ] ?? null ) as $k => $item ) : if ( $item ) : ?>
			<div class="buy for-<?php echo esc_attr( $k ); ?>">
				<span class="price"><?php echo esc_html( rtt_price( $item ) ); ?></span>
				<a class="button" href="<?php echo esc_url( $item->url ); ?>">See details<span class="screen-reader-text">: <?php echo esc_html( $item->name ); ?></span></a>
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
					<div><a href="<?php echo esc_url( $p->url ); ?>"><?php echo esc_html( $p->name ); ?></a>
					<p><?php echo esc_html( $parts[ $k ][2] ?? '' ); ?></p></div>
					<span class="price"><?php echo esc_html( rtt_price( $p ) ); ?></span>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="parts">
			<img src="<?php echo esc_url( $img ); ?>extras.webp" width="1270" height="955" loading="lazy" alt="Super Ladder with stand on platforms, a leveller, joiners, wall brace and plank">
			<?php foreach ( array_intersect_key( $parts, $extras ) as $k => $pt ) : ?>
				<button type="button" class="dot" data-part="<?php echo esc_attr( $k ); ?>" style="left:<?php echo (float) $pt[0]; ?>%;top:<?php echo (float) $pt[1]; ?>%"><span class="screen-reader-text">Show <?php echo esc_html( $extras[ $k ]->name ); ?></span></button>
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
	<?php rtt_cards( rtt_products( 'tools' ) ); ?>
</section>
<?php get_footer();
