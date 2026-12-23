<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-call">
			<p>Talk to Rob the Tool Man</p>
			<a href="tel:<?php echo esc_attr( str_replace( ' ', '', RTT_PHONE ) ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>
		</div>
		<ul>
			<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">All products</a></li>
			<?php foreach ( RTT_NAV as $slug => $label ) : ?>
				<li><a href="<?php echo esc_url( rtt_cat_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<ul>
			<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">My account</a></li>
			<li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms and conditions</a></li>
			<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a></li>
			<li><a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>">Refund policy</a></li>
		</ul>
		<address>
			<a href="<?php echo esc_url( RTT_MAP ); ?>"><?php echo esc_html( RTT_ADDRESS ); ?></a>
			<a href="mailto:<?php echo esc_attr( RTT_EMAIL ); ?>"><?php echo esc_html( RTT_EMAIL ); ?></a>
			<a href="https://www.youtube.com/channel/UCKsycsk42sidA5QW6ebSBhw">YouTube</a>
		</address>
		<p class="legal">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Rob The Tool Man. ABN 46 632 752 106</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
