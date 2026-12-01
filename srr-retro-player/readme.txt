=== Retro Stream Player for Live365 ===
Plays a Live365 station with retro player faces: vintage radio, jukebox, record player, 8-track in the car, cassette deck, reel-to-reel.

== Install ==
Plugins > Add New > Upload Plugin > srr-retro-player.zip > Activate.
Settings > Retro Stream Player: station ID (default a48211), station name, default face, face picker on/off.

== Use ==
[retro_player]                      default face, with picker
[retro_player theme="jukebox"]      radio | jukebox | turntable | eighttrack | cassette | reeltoreel
[retro_player switcher="no"]        hide the picker
Works in the block editor (Shortcode block) and Elementor (Shortcode widget).

== How it works ==
Audio: https://streaming.live365.com/<station> (the same MP3 stream the Live365 embed uses; in-stream ads stay).
Now playing: /wp-json/srr-retro/v1/now/<station>, a cached (15 s) proxy of api.live365.com/station/<station>, polled every 20 s while the tab is visible.
VU meters (cassette, reel-to-reel) follow the real left/right levels of the stream via Web Audio; the radio glow, jukebox lights and 8-track speedometer react too. If the stream can't be measured, the meters fall back to an animation.
The listener's chosen face is remembered in their browser. Animations stop for visitors who prefer reduced motion.
