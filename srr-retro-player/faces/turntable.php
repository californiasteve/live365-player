<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-turntable">
	<div class="t-plinth">
		<div class="t-platter"><div class="t-record"><div class="t-label"><?php echo $art; ?></div></div></div>
		<div class="t-arm"><span class="t-pivot"></span><span class="t-tube"></span><span class="t-head"></span></div>
		<div class="t-controls"><?php echo $play; ?><span class="t-rpm">33⅓</span><label class="t-vol"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label></div>
	</div>
	<div class="t-sleeve"><small><?php echo $station_name; ?></small><?php echo $track; ?></div>
</div>
