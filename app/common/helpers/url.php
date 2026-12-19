<?php

function base_url(string $path = ''): string
{
	$base = Env::get('APP_URL', 'http://localhost:8000');

	return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function current_url(): string
{
	return $_SERVER['REQUEST_URI'] ?? '/';
}

function asset(string $path): string
{
	$path = ltrim($path, '/');
	$file = PATH_PUBLIC . '/assets/' . $path;

	// Gắn ?v=<thời gian sửa file> để trình duyệt / PWA tải lại khi file thay đổi
	$version = is_file($file) ? '?v=' . filemtime($file) : '';

	return '/assets/' . $path . $version;
}

function upload(string $path): string
{
	return '/uploads/' . ltrim($path, '/');
}

function route(string $path = ''): string
{
	return '/' . ltrim($path, '/');
}

function redirect_url(string $url): void
{
	header("Location: {$url}");
	exit();
}

function previous_url(string $default = '/'): string
{
	return $_SERVER['HTTP_REFERER'] ?? $default;
}

function get_slug(string $prefix = ''): string
{
	$path = trim(parse_url(current_url(), PHP_URL_PATH), '/');

	if ($prefix !== '') {
		$prefix = trim($prefix, '/');

		if (str_starts_with($path, $prefix . '/')) {
			$path = substr($path, strlen($prefix) + 1);
		}
	}

	return trim($path, '/');
}
