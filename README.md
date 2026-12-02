# Retro Stream Player for Live365

A WordPress plugin that plays a Live365 station with retro player faces: vintage radio, jukebox, record player, 8-track in the car, cassette deck and reel-to-reel. Built for [12 Step Recovery Radio](https://12steprecoveryradio.com/).

![The player on the 12 Step Recovery Radio homepage](docs/live-homepage-player.jpg)

## Install

1. Download `srr-retro-player.zip` from this repository.
2. In WordPress, go to **Plugins > Add New > Upload Plugin**, choose the zip and click **Activate**.
3. Go to **Settings > Retro Stream Player** to set the station ID (default `a48211`), station name, default face and whether visitors can switch faces.

To build the zip yourself, zip the `srr-retro-player/` folder so the archive contains that folder at its top level.

## Use

```
[retro_player]                      default face, with picker
[retro_player theme="jukebox"]      radio | jukebox | turntable | eighttrack | cassette | reeltoreel
[retro_player switcher="no"]        hide the face picker
[retro_player station="a48211" name="My Station"]
```

The shortcode works in the block editor (Shortcode block) and in Elementor (Shortcode widget).

## How it works

- **Audio:** `https://streaming.live365.com/<station>`, the same MP3 stream the Live365 embed uses. In-stream ads stay in.
- **Now playing:** `/wp-json/srr-retro/v1/now/<station>` is a cached (15 s) proxy of `https://api.live365.com/station/<station>`, polled every 20 s while the tab is visible.
- **Live VU meters:** the cassette and reel-to-reel needles and the jukebox LED bars follow the stream's real left and right levels through the Web Audio API. The radio glow, jukebox lights and 8-track speedometer react to the music too. If the stream can't be measured (no CORS), the meters fall back to an animation and playback is unaffected.
- The visitor's chosen face is remembered in their browser. Animations stop for visitors who prefer reduced motion.
- If the station setting is ever blank, the plugin falls back to `a48211`.

## Files

| Path | What it is |
| --- | --- |
| `srr-retro-player/srr-retro-player.php` | Plugin bootstrap: settings page, REST proxy, shortcode |
| `srr-retro-player/faces/*.php` | Markup for each of the six faces |
| `srr-retro-player/assets/player.js` | Play/stop, volume, now-playing polling, face switching |
| `srr-retro-player/assets/player.css` | Styles for all faces |
| `srr-retro-player.zip` | Ready-to-upload build of version 1.2.0 |
