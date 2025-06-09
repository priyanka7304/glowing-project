<?php
	$conn=mysqli_connect('127.0.0.1','root','','cosmetics_db') or die('not connected');
	#Get the laravel path
	$envPath = __DIR__ . '/../.env'; // Adjust path to Laravel root
	$port = "8000"; // Default fallback

	if (file_exists($envPath)) {
		$env = parse_ini_file($envPath);
		if (!empty($env['APP_URL'])) {
			$parsedUrl = parse_url($env['APP_URL']);
			$port = isset($parsedUrl['port']) ? $parsedUrl['port'] : "8000"; // Extract port
		}
	}

	$laravelBaseUrl = "http://127.0.0.1:$port/storage/";
?>


