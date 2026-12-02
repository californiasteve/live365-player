<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-jukebox">
	<div class="j-arch"><div class="j-neon"></div><div class="j-glass"><?php echo $art; ?></div></div>
	<div class="j-body">
		<div class="j-tube j-l"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
		<div class="j-mid">
			<div class="j-card"><small><?php echo $station_name; ?></small><?php echo $track; ?></div>
			<div class="j-controls"><?php echo $play; ?><label class="j-lever"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label></div>
			<div class="j-grille j-vu" aria-hidden="true"><div class="j-bar"><small>L</small><span></span></div><div class="j-bar"><small>R</small><span></span></div></div>
		</div>
		<div class="j-tube j-r"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
	</div>
	<div class="j-base"></div>
</div>
