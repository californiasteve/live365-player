<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-reeltoreel">
	<div class="rr-top">
		<svg class="rr-tape" viewBox="0 0 100 60" preserveAspectRatio="none" aria-hidden="true"><path d="M8 26 L40 56 L60 56 L92 26" fill="none" stroke="#4a2e1c" stroke-width="1.2" vector-effect="non-scaling-stroke"/></svg>
		<span class="rr-reel rr-l"></span><span class="rr-reel rr-r"></span>
		<div class="rr-heads"><i></i><i></i><i></i></div>
	</div>
	<div class="rr-panel">
		<div class="rr-vu" aria-hidden="true"><div class="rr-meter"><span></span></div><div class="rr-meter"><span></span></div></div>
		<div class="rr-label"><small><?php echo $station_name; ?></small><?php echo $track; ?></div>
		<div class="rr-controls"><?php echo $play; ?><label class="rr-vol"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label></div>
	</div>
</div>
