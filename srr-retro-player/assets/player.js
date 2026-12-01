/* Retro Stream Player for Live365 */
(function () {
	'use strict';

	var POLL_MS = 20000;

	function init(root) {
		var audio = root.querySelector('audio');
		var stream = root.getAttribute('data-stream');
		var nowUrl = root.getAttribute('data-now');
		var face = root.querySelector('.srr-face');
		var playing = false;
		var volume = 0.8;
		var last = null;
		var timer = null;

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

		function play() {
			// Fresh source each time so a paused live stream rejoins "now", not where it stopped.
			audio.src = stream + (stream.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
			audio.volume = volume;
			var p = audio.play();
			playing = true;
			render();
			if (p && p.catch) {
				p.catch(function () { playing = false; render(); });
			}
		}

		function stop() {
			audio.pause();
			audio.removeAttribute('src');
			audio.load();
			playing = false;
			render();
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
					audio.volume = volume;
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

		audio.addEventListener('error', function () { if (playing) { playing = false; render(); } });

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
