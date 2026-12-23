<svg class="scene" viewBox="-330 -620 560 640" preserveAspectRatio="xMidYMax meet" aria-hidden="true" focusable="false">
	<!-- 1 unit = 1 cm. Ground is y=0. Rooms, stairs and gutter are at real-world scale so the ladder is too. -->
	<g class="ink">
		<path class="room" d="M0 0V-520H960V0Z"/>
		<path class="paint paint-stairs" d="M665 -345L900 -502V-400L665 -243Z"/>
		<path class="roof" d="M-46 -520L440 -800L1010 -520Z"/>
		<path class="solid" d="M0 -270H570V-250H0ZM905 -270H960V-250H905Z"/>
		<path class="solid" d="M-6 0V-520H10V0ZM950 0V-520H966V0Z"/>
		<path class="stairs" d="M500 0V-18H527V-36H554V-54H581V-72H608V-90H635V-108H662V-126H689V-144H716V-162H743V-180H770V-198H797V-216H824V-234H851V-252H878V-270H905V0Z"/>
		<path class="paint paint-ceiling" d="M14 -516H330V-502H14Z"/>
		<path class="ceiling" d="M10 -516H950"/>
		<path class="cord" d="M300 -250V-226"/>
		<circle class="glow" cx="300" cy="-214" r="46"/>
		<circle class="bulb" cx="300" cy="-214" r="11"/>
		<path class="sofa" d="M390 0v-42q0-12 12-12h70q12 0 12 12V0z"/>
		<path class="gutter" d="M-46 -524h22v14q0 8-8 8h-6q-8 0-8-8z"/>
		<path class="leaves" d="M-44 -526q3-16 9-5q4-15 9-1q5-10 3 6z"/>
	</g>
	<rect class="ground" x="-4000" y="0" width="9000" height="3000"/>
	<g class="ladder"></g>
	<?php get_template_part( 'parts/car' ); ?>
	<path class="dim"/>
</svg>
