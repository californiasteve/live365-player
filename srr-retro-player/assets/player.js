/* Retro Stream Player for Live365 */
(function () {
	'use strict';

	var POLL_MS = 20000;
	var AC = window.AudioContext || window.webkitAudioContext;
	var REDUCE = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

	function init(root) {
		var audio = root.querySelector('audio');
		var stream = root.getAttribute('data-stream');
		var nowUrl = root.getAttribute('data-now');
		var face = root.querySelector('.srr-face');
		var playing = false;
		var volume = 0.8;
		var last = null;
		var timer = null;
		// Live VU meters: the stream is read through Web Audio when the server allows it (CORS).
		// If it doesn't, we swap in a plain <audio> element and the meters fall back to the CSS animation.
		var liveVu = !!AC && !REDUCE;
		var meter = null;
		var heard = false;
		// 8-track program light: steps 1 > 2 > 3 > 4 > 1 each time the song changes.
		var prog = 1;
		var songKey = null;

		function q(sel) { return face.querySelector(sel); }

		function render() {
			root.classList.toggle('is-playing', playing);
			var btn = q('.srr-play');
			if (btn) {
				btn.setAttribute('aria-label', playing ? 'Pause' : 'Play');
				btn.setAttribute('aria-pressed', playing ? 'true' : 'false');
			}
			var vol = q('.srr-vol');
			if (vol) { vol.value = volume; }
			if (last) { paint(last); }
		}

		function paint(data) {
			var cur = data && data.current ? data.current : {};
			var key = (cur.title || '') + '|' + (cur.artist || '');
			if (key !== '|' && key !== songKey) {
				if (songKey !== null) {
					prog = prog % 4 + 1;
					root.classList.remove('is-clunk');
					void root.offsetWidth; // restart the animation
					root.classList.add('is-clunk');
				}
				songKey = key;
				root.setAttribute('data-prog', prog);
			}
			var t = q('.srr-title'), a = q('.srr-artist'), img = q('.srr-art');
			if (t && cur.title) { t.textContent = cur.title; }
			if (a && cur.artist) { a.textContent = cur.artist; }
			if (img && cur.art && img.getAttribute('src') !== cur.art) {
				img.setAttribute('src', cur.art);
				img.setAttribute('alt', 'Album art: ' + (cur.title || ''));
			}
		}

		function poll() {
			if (!nowUrl || !window.fetch) { return; }
			fetch(nowUrl, { credentials: 'omit' })
				.then(function (r) { return r.ok ? r.json() : null; })
				.then(function (d) { if (d) { last = d; paint(d); } })
				.catch(function () {});
		}

		function setupMeter() {
			if (meter || !liveVu) { return; }
			try {
				var ctx = new AC();
				var src = ctx.createMediaElementSource(audio);
				var split = ctx.createChannelSplitter(2);
				var aL = ctx.createAnalyser(), aR = ctx.createAnalyser();
				aL.fftSize = aR.fftSize = 1024;
				var gain = ctx.createGain();
				src.connect(split);
				split.connect(aL, 0);
				split.connect(aR, 1);
				src.connect(gain);
				gain.connect(ctx.destination);
				meter = { ctx: ctx, gain: gain, aL: aL, aR: aR, buf: new Float32Array(1024), l: 0, r: 0, raf: 0 };
			} catch (e) {
				meter = null;
				liveVu = false;
			}
		}

		// Plain element, no Web Audio: used when the stream can't be read for the meters.
		function fallback() {
			liveVu = false;
			if (meter) {
				cancelAnimationFrame(meter.raf);
				try { meter.ctx.close(); } catch (e) {}
				meter = null;
			}
			var fresh = document.createElement('audio');
			fresh.preload = 'none';
			audio.parentNode.replaceChild(fresh, audio);
			audio = fresh;
			listen();
			root.classList.remove('has-live-vu');
			setLevels(0, 0);
		}

		function setLevels(l, r) {
			root.style.setProperty('--srr-l', l.toFixed(3));
			root.style.setProperty('--srr-r', r.toFixed(3));
			root.style.setProperty('--srr-level', ((l + r) / 2).toFixed(3));
		}

		// RMS of one channel mapped from -32 dBFS..-14 dBFS to 0..1 (typical stream music swings the needle around the middle), with VU-style rise and fall.
		function level(an, prev) {
			var buf = meter.buf, sum = 0, i;
			an.getFloatTimeDomainData(buf);
			for (i = 0; i < buf.length; i++) { sum += buf[i] * buf[i]; }
			var db = 20 * Math.log10(Math.sqrt(sum / buf.length) + 1e-6);
			var v = Math.min(1, Math.max(0, (db + 32) / 18));
			return prev + (v - prev) * (v > prev ? 0.35 : 0.1);
		}

		function tick() {
			if (!meter) { return; }
			if (!playing) { meter.raf = 0; meter.l = meter.r = 0; setLevels(0, 0); return; }
			meter.l = level(meter.aL, meter.l);
			meter.r = level(meter.aR, meter.r);
			setLevels(meter.l, meter.r);
			meter.raf = requestAnimationFrame(tick);
		}

		function applyVolume() {
			if (meter) { meter.gain.gain.value = volume; audio.volume = 1; } else { audio.volume = volume; }
		}

		function play() {
			if (liveVu) {
				audio.crossOrigin = 'anonymous';
				setupMeter();
				if (meter && meter.ctx.state === 'suspended') { meter.ctx.resume(); }
			}
			// Fresh source each time so a paused live stream rejoins "now", not where it stopped.
			audio.src = stream + (stream.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
			applyVolume();
			var p = audio.play();
			playing = true;
			render();
			if (p && p.catch) {
				p.catch(function (err) {
					// A CORS refusal shows up here as NotSupportedError before anything plays.
					if (meter && !heard && err && err.name === 'NotSupportedError') { fallback(); play(); return; }
					playing = false;
					render();
				});
			}
		}

		function stop() {
			audio.pause();
			audio.removeAttribute('src');
			audio.load();
			playing = false;
			render();
		}

		function listen() {
			audio.addEventListener('playing', function (ev) {
				if (ev.target !== audio) { return; }
				heard = true;
				if (meter) {
					root.classList.add('has-live-vu');
					if (!meter.raf) { meter.raf = requestAnimationFrame(tick); }
				}
			});
			audio.addEventListener('error', function (ev) {
				if (ev.target !== audio) { return; } // an element replaced by fallback()
				if (playing && meter && !heard) { fallback(); play(); return; }
				if (playing) { playing = false; render(); }
			});
		}

		function bind() {
			var btn = q('.srr-play');
			if (btn) {
				btn.addEventListener('click', function () { playing ? stop() : play(); });
			}
			var vol = q('.srr-vol');
			if (vol) {
				vol.addEventListener('input', function () {
					volume = parseFloat(vol.value);
					applyVolume();
					root.style.setProperty('--srr-vol', volume);
				});
			}
		}

		function setFace(slug) {
			var tpl = root.querySelector('template[data-face="' + slug + '"]');
			if (!tpl) { return; }
			face.innerHTML = '';
			face.appendChild(tpl.content.cloneNode(true));
			root.setAttribute('data-theme', slug);
			root.querySelectorAll('[data-pick]').forEach(function (b) {
				b.setAttribute('aria-pressed', b.getAttribute('data-pick') === slug ? 'true' : 'false');
			});
			try { localStorage.setItem('srrRetroFace', slug); } catch (e) {}
			bind();
			render();
		}

		root.querySelectorAll('[data-pick]').forEach(function (b) {
			b.addEventListener('click', function () { setFace(b.getAttribute('data-pick')); });
		});

		listen();
		setLevels(0, 0);
		root.setAttribute('data-prog', prog);

		var saved = null;
		try { saved = localStorage.getItem('srrRetroFace'); } catch (e) {}
		if (saved && saved !== root.getAttribute('data-theme') && root.querySelector('template[data-face="' + saved + '"]')) {
			setFace(saved);
		} else {
			bind();
			render();
		}
		root.style.setProperty('--srr-vol', volume);

		poll();
		timer = setInterval(function () { if (!document.hidden) { poll(); } }, POLL_MS);
	}

	function boot() {
		document.querySelectorAll('.srr-rp').forEach(init);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
