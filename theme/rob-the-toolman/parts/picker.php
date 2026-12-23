<?php
/**
 * The job picker. $args: title, first, and jobs, each one
 * array( tab, label in the drawing, heading, text, kit name or '' to hide the buy row, products, brace fitted ).
 */
defined( 'ABSPATH' ) || exit;
$first = $args['first'];
$tag   = is_front_page() ? 'h1' : 'h2';
?>
<section class="hero <?php echo is_front_page() ? '' : 'fit'; ?>" data-job="<?php echo esc_attr( $first ); ?>">
	<<?php echo $tag; // phpcs:ignore ?> class="hero-title"><?php echo esc_html( $args['title'] ); ?></<?php echo $tag; // phpcs:ignore ?>>
	<fieldset class="jobs">
		<legend class="screen-reader-text"><?php echo is_front_page() ? 'Job' : 'Position'; ?></legend>
		<?php foreach ( $args['jobs'] as $k => $j ) : ?>
			<label><input type="radio" name="job" value="<?php echo esc_attr( $k ); ?>" data-label="<?php echo esc_attr( $j[1] ); ?>" data-size="<?php echo esc_attr( rtt_size( $j[5][0] ) ); ?>" data-brace="<?php echo empty( $j[6] ) ? 0 : 1; ?>" <?php checked( $k, $first ); ?>><span><?php echo esc_html( $j[0] ); ?></span></label>
		<?php endforeach; ?>
	</fieldset>
	<div class="stage">
		<?php get_template_part( 'parts/scene' ); ?>
		<span class="reading" aria-hidden="true"></span>
	</div>
	<div class="answers" aria-live="polite">
		<?php foreach ( $args['jobs'] as $k => $j ) : list( , , $how, $why, $kit, $items ) = $j; ?>
		<div class="answer" data-job="<?php echo esc_attr( $k ); ?>" <?php echo $k === $first ? '' : 'hidden'; ?>>
			<<?php echo is_front_page() ? 'h2' : 'h3'; ?>><?php echo esc_html( $how ); ?></<?php echo is_front_page() ? 'h2' : 'h3'; ?>>
			<p><?php echo esc_html( $why ); ?></p>
			<?php if ( $kit ) : ?>
			<div class="buy">
				<span class="kit"><a href="<?php echo esc_url( $items[0]->url ); ?>"><?php echo esc_html( $kit ); ?></a>
				<span class="price"><?php echo esc_html( rtt_price( ...$items ) ); ?></span></span>
				<?php rtt_order( ...$items ); ?>
			</div>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
</section>
