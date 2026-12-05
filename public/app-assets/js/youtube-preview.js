/**
 * Shared client-side YouTube URL extraction and live 16:9 iframe preview initializer.
 */
(function (window, $) {
	'use strict';

	var ALLOWED_HOSTS = [
		'youtube.com',
		'www.youtube.com',
		'm.youtube.com',
		'music.youtube.com',
		'youtu.be',
		'www.youtu.be',
		'youtube-nocookie.com',
		'www.youtube-nocookie.com'
	];

	function extractYouTubeId(url) {
		url = $.trim(url || '');
		if (!url) return '';
		if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
		try {
			var u = new URL(url);
			var host = u.hostname.toLowerCase();
			if (ALLOWED_HOSTS.indexOf(host) === -1) return '';
			var vid = '';
			if (host === 'youtu.be' || host === 'www.youtu.be') {
				vid = u.pathname.replace(/^\/+/, '').split('/')[0] || '';
			} else {
				vid = u.searchParams.get('v') || '';
				if (!vid) {
					var m = u.pathname.match(/^\/(?:embed|shorts|live|v)\/([A-Za-z0-9_-]{11})(?:[/?#]|$)/i);
					if (m) vid = m[1];
				}
			}
			return /^[A-Za-z0-9_-]{11}$/.test(vid) ? vid : '';
		} catch (e) {
			return '';
		}
	}

	window.extractYouTubeId = extractYouTubeId;

	window.bindYouTubePreview = function (inputSel, wrapSel, iframeSel, errSel) {
		$(document).off('input.ytp paste.ytp change.ytp', inputSel)
			.on('input.ytp paste.ytp change.ytp', inputSel, function () {
				var val = $(this).val();
				var vid = extractYouTubeId(val);
				if (vid) {
					$(errSel).addClass('d-none');
					$(iframeSel).attr('src', 'https://www.youtube.com/embed/' + vid);
					$(wrapSel).removeClass('d-none');
				} else {
					$(wrapSel).addClass('d-none');
					$(iframeSel).attr('src', '');
					if ($.trim(val) !== '') {
						$(errSel).removeClass('d-none');
					} else {
						$(errSel).addClass('d-none');
					}
				}
			});
	};
})(window, jQuery);
