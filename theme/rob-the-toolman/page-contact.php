<?php
get_header();
the_post();
$ladders = rtt_by_steps( 'ladders' );
$l4      = $ladders[4] ?? null;
$l5      = $ladders[5] ?? null;
$lead    = sprintf( '<p class="lead"><a class="big" href="%s">%s</a> <a class="mail" href="mailto:%3$s">%3$s</a></p>', esc_attr( rtt_tel() ), esc_html( RTT_PHONE ), esc_html( RTT_EMAIL ) );

if ( $l4 && $l5 && rtt_size( $l4 ) && rtt_size( $l5 ) ) {
	$button = fn( $label, $subject, $body ) => sprintf( '<a class="button" href="%s">%s</a>', esc_url( rtt_mail( $subject, $body ) ), esc_html( $label ) );
	get_template_part( 'parts/picker', null, array(
		'title'  => 'Talk to Rob.',
		'legend' => 'What is it about?',
		'lead'   => $lead,
		'first'  => 'gutters',
		'jobs'   => array(
			'gutters' => array( 'Choosing a size', $l5->specs['Extended length'], 'Tell us the job', 'How high you need to get, and whether it is indoors, outdoors or on stairs.', '', array( $l5 ), false, $button( 'Email about sizes', 'Which ladder size?', "The job:\r\nHow high I need to get:\r\nIndoors, outdoors or stairs:" ) ),
			'car'     => array( 'Placing an order', $l4->specs['Folded length'], 'Tell us what and where', 'The product you want, your delivery address and a phone number.', '', array( $l4 ), false, $button( 'Email an order', 'Order', "I'd like to order:\r\nDelivery address:" ) ),
			'ceiling' => array( 'Parts and extras', 'Up to 1.5 m', 'Tell us which ladder you have', 'Whether it is a 4, 5 or 6 step, and the part you are after.', '', array( $l4 ), false, $button( 'Email about parts', 'Parts for my ladder', "My ladder (4, 5 or 6 step):\r\nThe part I'm after:" ) ),
			'light'   => array( 'Warranty', $l4->specs['A-frame height'], 'Tell us what went wrong', 'What you bought, roughly when, and a photo of the problem if you can take one.', '', array( $l4 ), false, $button( 'Email about warranty', 'Warranty', "What I bought:\r\nRoughly when:\r\nWhat went wrong:" ) ),
		),
	) );
} else {
	echo '<div class="shop-head"><div class="wrap"><h1>Talk to Rob.</h1>' . $lead . '</div></div>'; // phpcs:ignore
}
if ( trim( get_the_content() ) ) {
	echo '<div class="wrap page-body entry">';
	the_content();
	echo '</div>';
}
get_footer();
