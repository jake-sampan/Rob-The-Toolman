<?php
/* Template Name: Product */
get_header();
the_post();
$p       = rtt_product( get_post() );
$package = 'diy-packages' === $p->group;
$group   = RTT_GROUPS[ $p->group ] ?? null;

// The first gallery in the page becomes the photo panel. Everything else is the description.
$photos = array();
$body   = '';
foreach ( parse_blocks( get_the_content() ) as $block ) {
	if ( ! $photos && 'core/gallery' === $block['blockName'] ) {
		$photos = array_filter( array_map( fn( $b ) => $b['attrs']['id'] ?? 0, $block['innerBlocks'] ) );
	} else {
		$body .= serialize_block( $block );
	}
}
$photos = $photos ?: array_filter( array( get_post_thumbnail_id() ) );
$body   = trim( apply_filters( 'the_content', $body ) );
$steps  = $p->specs['Steps'] ?? '';
?>
<div class="product">
	<div class="summary">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( rtt_shop_url() ); ?>">Shop</a><?php if ( $group ) : ?> / <a href="<?php echo esc_url( rtt_shop_url( $p->group ) ); ?>"><?php echo esc_html( $group[1] ); ?></a><?php endif; ?></nav>
		<h1><?php the_title(); ?></h1>
		<?php
		if ( $steps ) {
			$sets = array( 'ladders' => rtt_by_steps( 'ladders' ), 'diy-packages' => rtt_by_steps( 'diy-packages' ) );
			$rows = array( 'Size' => array(), 'Kit' => array() );
			foreach ( $sets[ $p->group ] ?? array() as $n => $item ) {
				$rows['Size'][ "$n step" ] = $item;
			}
			foreach ( array( 'ladders' => 'Ladder only', 'diy-packages' => 'DIY package' ) as $slug => $label ) {
				if ( isset( $sets[ $slug ][ $steps ] ) ) {
					$rows['Kit'][ $label ] = $sets[ $slug ][ $steps ];
				}
			}
			foreach ( $rows as $label => $links ) {
				if ( count( $links ) < 2 ) {
					continue;
				}
				printf( '<nav class="pills" aria-label="%s">', esc_attr( $label ) );
				foreach ( $links as $text => $item ) {
					printf( '<a href="%s"%s>%s</a>', esc_url( $item->url ), $item->id === $p->id ? ' aria-current="page"' : '', esc_html( $text ) );
				}
				echo '</nav>';
			}
			rtt_measures( $p );
		}
		?>
		<p class="price"><?php echo esc_html( rtt_price( $p ) ); ?></p>
		<?php rtt_order( $p ); ?>
	</div>
	<?php if ( ! $photos ) : ?>
	<div class="photos"><div class="track"><?php echo rtt_image( $p ); // phpcs:ignore ?></div></div>
	<?php else : ?>
	<div class="photos">
		<div class="track" tabindex="0" role="group" aria-label="Photos">
			<?php foreach ( array_values( $photos ) as $i => $id ) : ?>
				<?php echo wp_get_attachment_image( $id, 'large', false, array( 'alt' => $p->name . ( $i ? ', photo ' . ( $i + 1 ) : '' ), 'loading' => $i ? 'lazy' : 'eager', 'sizes' => '(max-width: 900px) 90vw, 640px' ) ); ?>
			<?php endforeach; ?>
		</div>
		<?php if ( count( $photos ) > 1 ) : ?>
		<div class="thumbs">
			<?php foreach ( array_values( $photos ) as $i => $id ) : ?>
				<button type="button" aria-label="Show photo <?php echo (int) $i + 1; ?>" <?php echo $i ? '' : 'aria-current="true"'; ?>><?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>

<?php
if ( $steps && rtt_size( $p ) ) {
	$is = array( $p );
	get_template_part( 'parts/picker', null, array(
		'title' => 'One ladder, five ways to set it up.',
		'first' => 'gutters',
		'jobs'  => array(
			'car'     => array( 'Folded', $p->specs['Folded length'], 'Folds up for the drive', 'Drawn to scale in the back of a family wagon.', '', $is ),
			'light'   => array( 'A-frame', $p->specs['A-frame height'], 'Stands on its own', 'Set it up in the middle of a room, with no wall to lean on.', '', $is ),
			'stairs'  => array( 'On stairs', 'Each side locks at its own length', 'Set one side shorter', 'Lock each side on a different rung and it stands level across the stairs.', '', $is ),
			'gutters' => array( 'Extended', $p->specs['Extended length'], 'Locks out straight', $package ? 'The wall brace in the package holds it 30 or 60 cm off the wall.' : 'Add a wall brace to hold it 30 or 60 cm off the wall.', '', $is, $package ),
			'ceiling' => array( 'Trestles', 'Up to 1.5 m', 'Splits into two trestles', $package ? 'The joiners and plank in the package turn it into a scaffold.' : 'This one needs joiners and a plank. Both come in the DIY package.', '', $is ),
		),
	) );
}

// The 6 step package has no description yet, so its contents are not confirmed.
if ( $package && $body ) :
	$parts = rtt_products( 'ladder-extras' ) + rtt_products( 'tools' );
	?>
<section class="wrap row contents">
	<h2>In the package with your ladder</h2>
	<ul>
		<?php foreach ( array( 'adjustable-plank' => 1, 'joiners' => 1, 'stand-on-platform' => 2, 'ladder-levelers' => 2, 'wall-brace' => 1, 'super-wrench-4-pack' => 1 ) as $key => $n ) : if ( isset( $parts[ $key ] ) ) : ?>
			<li><a href="<?php echo esc_url( $parts[ $key ]->url ); ?>"><?php echo rtt_image( $parts[ $key ] ); // phpcs:ignore ?><span><?php echo $n > 1 ? '<b>' . (int) $n . ' ×</b> ' : ''; ?><?php echo esc_html( $parts[ $key ]->name ); ?></span></a></li>
		<?php endif; endforeach; ?>
	</ul>
</section>
<?php endif; ?>

<?php if ( $body || $p->specs ) : ?>
<div class="wrap row details">
	<?php if ( $body ) : ?>
		<section class="entry"><h2>What it does</h2><?php echo $body; // phpcs:ignore ?></section>
	<?php endif; ?>
	<?php if ( $p->specs ) : ?>
	<section>
		<h2>Specs</h2>
		<table class="specs">
			<?php foreach ( $p->specs as $name => $value ) : ?>
				<tr><th scope="row"><?php echo esc_html( $name ); ?></th><td><?php echo esc_html( $value ); ?></td></tr>
			<?php endforeach; ?>
		</table>
	</section>
	<?php endif; ?>
</div>
<?php endif; ?>

<?php
// Parts for a ladder, tools for a package (it already has the parts), otherwise the rest of the same group.
$next = array( 'ladders' => array( 'ladder-extras', 'Parts that fit it' ), 'diy-packages' => array( 'tools', 'Tools worth keeping in the ute' ), 'ladder-extras' => array( 'ladder-extras', 'Other parts for your ladder' ), 'tools' => array( 'tools', 'More tools' ) )[ $p->group ] ?? null;
$more = $next ? array_filter( rtt_products( $next[0] ), fn( $x ) => $x->id !== $p->id ) : array();
if ( $more ) :
	?>
<section class="wrap row">
	<h2><?php echo esc_html( $next[1] ); ?></h2>
	<?php rtt_cards( $more ); ?>
</section>
<?php endif; ?>
<?php get_footer();
