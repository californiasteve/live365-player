<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-eighttrack">
	<div class="e-housing" aria-hidden="true"><i></i><i></i></div>
	<div class="e-face">
		<div class="e-row">
			<?php echo $play; ?>
			<span class="e-key" aria-hidden="true"></span>
			<label class="e-slide"><?php echo $vol; ?><span><b>L</b><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?><b>H</b></span></label>
			<div class="e-badge" aria-hidden="true"><?php esc_html_e( 'Stereo 8', 'srr-retro-player' ); ?></div>
			<div class="e-prog" aria-hidden="true"><b><i></i>1</b><b><i></i>2</b><b><i></i>3</b><b><i></i>4</b></div>
		</div>
		<div class="e-lower">
			<div class="e-bal" aria-hidden="true"><small><?php esc_html_e( 'Balance', 'srr-retro-player' ); ?></small><span><i></i></span><small class="e-lr"><b>L</b><b>R</b></small></div>
			<div class="e-slot"></div>
		</div>
	</div>
	<div class="e-cart">
		<div class="e-art"><?php echo $art; ?></div>
		<div class="e-label"><div class="e-txt"><small><?php echo $station_name; ?></small><?php echo $track; ?></div><div class="e-cat">SRR 12</div></div>
	</div>
</div>
