<?php defined( 'ABSPATH' ) || exit; ?>
<div class="srr-eighttrack">
	<div class="e-dash">
		<div class="e-gauge"><span class="e-needle"></span><small>MPH</small></div>
		<div class="e-deck">
			<div class="e-brand"><?php esc_html_e( 'Stereo 8', 'srr-retro-player' ); ?></div>
			<div class="e-slot"><div class="e-cart"><div class="e-label"><small><?php echo $station_name; ?></small><?php echo $track; ?></div></div></div>
			<div class="e-row">
				<div class="e-prog" aria-hidden="true"><b>1</b><b>2</b><b>3</b><b>4</b></div>
				<?php echo $play; ?>
				<label class="e-vol"><span><?php esc_html_e( 'Volume', 'srr-retro-player' ); ?></span><?php echo $vol; ?></label>
			</div>
		</div>
		<div class="e-gauge e-fuel"><span class="e-needle"></span><small>FUEL</small></div>
	</div>
</div>
