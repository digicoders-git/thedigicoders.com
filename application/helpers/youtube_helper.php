<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('extract_youtube_video_info')) {
	/**
	 * Strictly validate a YouTube URL and extract the 11-character video ID and canonical embed URL.
	 * Supports: youtu.be/ID, youtube.com/watch?v=ID, youtube.com/embed/ID, youtube.com/shorts/ID, youtube.com/live/ID.
	 */
	function extract_youtube_video_info($url)
	{
		$url = trim((string) $url);
		if ($url === '') {
			return array('valid' => false, 'error' => 'YouTube URL is required.');
		}

		if (!preg_match('#^https?://#i', $url)) {
			$url = 'https://' . $url;
		}

		$parts = @parse_url($url);
		if (!$parts || empty($parts['host'])) {
			return array('valid' => false, 'error' => 'Please enter a valid YouTube URL.');
		}

		$host = strtolower((string) $parts['host']);
		$allowed_hosts = array(
			'youtube.com',
			'www.youtube.com',
			'm.youtube.com',
			'music.youtube.com',
			'youtu.be',
			'www.youtu.be',
			'youtube-nocookie.com',
			'www.youtube-nocookie.com',
		);

		if (!in_array($host, $allowed_hosts, true)) {
			return array('valid' => false, 'error' => 'Only valid YouTube URLs (youtube.com or youtu.be) are allowed.');
		}

		$video_id = '';
		$path = isset($parts['path']) ? trim((string) $parts['path'], '/') : '';

		if ($host === 'youtu.be' || $host === 'www.youtu.be') {
			$segments = ($path !== '') ? explode('/', $path) : array();
			if (!empty($segments[0])) {
				$video_id = $segments[0];
			}
		} else {
			if (!empty($parts['query'])) {
				parse_str($parts['query'], $qs);
				if (!empty($qs['v'])) {
					$video_id = (string) $qs['v'];
				}
			}
			if ($video_id === '' && $path !== '') {
				if (preg_match('~^(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})(?:[/?#]|$)~i', $path, $m)) {
					$video_id = $m[1];
				}
			}
		}

		if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $video_id)) {
			return array('valid' => false, 'error' => 'Could not extract a valid 11-character YouTube Video ID from the URL.');
		}

		return array(
			'valid'     => true,
			'video_id'  => $video_id,
			'embed_url' => 'https://www.youtube.com/embed/' . $video_id,
			'clean_url' => $url,
		);
	}
}
