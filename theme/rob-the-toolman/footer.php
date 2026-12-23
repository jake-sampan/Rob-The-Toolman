<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="footer-sky<?php echo is_page( 'contact' ) ? ' page-contact-sky' : ''; ?>">
		<div class="wrap">
			<?php if ( ! is_page( 'contact' ) ) : // That page already leads with these. ?>
			<h2>Not sure which one? Ask Rob.</h2>
			<a class="footer-phone" href="tel:<?php echo esc_attr( str_replace( ' ', '', RTT_PHONE ) ); ?>"><?php echo esc_html( RTT_PHONE ); ?></a>
			<a class="footer-email" href="mailto:<?php echo esc_attr( RTT_EMAIL ); ?>"><?php echo esc_html( RTT_EMAIL ); ?></a>
			<?php endif; ?>
			<a class="drive" href="<?php echo esc_url( RTT_MAP ); ?>">
				<svg viewBox="-668 -160 436 160" aria-hidden="true" focusable="false"><?php get_template_part( 'parts/car' ); ?></svg>
				<span><?php echo esc_html( RTT_ADDRESS ); ?> <b>Get directions</b></span>
			</a>
			<a class="climb" href="#">
				<span>Back to top</span>
				<svg viewBox="0 0 80 268" aria-hidden="true" focusable="false">
					<g><path class="rails-ink" d="M6 120V262M74 120V262M6 148H74M6 177H74M6 206H74M6 235H74"/><path class="rails" d="M6 120V262M74 120V262M6 148H74M6 177H74M6 206H74M6 235H74"/><path class="caps" d="M6 254V262M74 254V262"/></g>
					<g class="top"><path class="rails-ink" d="M12 24V196M68 24V196M12 48H68M12 77H68M12 106H68M12 135H68M12 164H68"/><path class="rails" d="M12 24V196M68 24V196M12 48H68M12 77H68M12 106H68M12 135H68M12 164H68"/><path class="caps" d="M12 24V32M68 24V32"/></g>
				</svg>
			</a>
		</div>
	</div>
	<div class="footer-ground">
		<div class="wrap">
			<nav class="footer-shop" aria-label="Shop">
				<ul>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">All products</a></li>
					<?php foreach ( RTT_NAV as $slug => $label ) : ?>
						<li><a href="<?php echo esc_url( rtt_cat_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<div class="footer-small">
				<ul>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">My account</a></li>
					<li><a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>">Refund policy</a></li>
					<li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms and conditions</a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a></li>
					<li><a href="https://www.youtube.com/channel/UCKsycsk42sidA5QW6ebSBhw">YouTube</a></li>
				</ul>
				<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Rob The Tool Man. ABN 46 632 752 106</p>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
