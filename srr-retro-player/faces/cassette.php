<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-cassette">
	<div class="c-deck">
		<div class="c-vu" aria-hidden="true"><div class="c-meter"><span></span><small>L</small></div><div class="c-meter"><span></span><small>R</small></div></div>
		<div class="c-door">
			<div class="c-tape">
				<div class="c-label"><small><?php echo $station_name; ?></small><?php echo $track; ?></div>
				<div class="c-window"><span class="c-reel"></span><span class="c-reel"></span></div>
				<div class="c-bottom"></div>
			</div>
		</div>
		<div class="c-keys"><?php echo $play; ?><label class="c-vol"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label></div>
	</div>
</div>
