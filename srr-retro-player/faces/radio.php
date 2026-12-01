<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-radio">
	<div class="r-top"><div class="r-grille"></div></div>
	<div class="r-panel">
		<div class="r-name"><?php echo $station_name; ?></div>
		<div class="r-track"><?php echo $track; ?></div>
		<div class="r-dial"><span class="r-scale">88 · 92 · 96 · 100 · 104 · 108</span><span class="r-needle"></span></div>
	</div>
	<div class="r-knobs">
		<label class="r-knob"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label>
		<div class="r-knob r-playknob"><?php echo $play; ?><span><?php esc_html_e( 'On / off', 'srr-retro-player' ); ?></span></div>
	</div>
</div>
