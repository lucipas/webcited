<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lucas Nguyen || Software Engineer</title>
    <link rel="stylesheet" href="https://notch.lucipas.dev//css/main.css">
</head>
<body>
	<div class="container">
	<nav>
		<a>
		<img src="https://placekittens.com/g/50/50" />
		</a>
		<a>
		<img src="https://placekittens.com/g/50/50" />
		</a>
	</nav>
        <div>
<?php
// 1. Get the clean requested URL path (e.g., '/about' or '/contact')
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 2. Map the URL path to a safe, physical file on your server
// (For security, trim slashes and sanitize to prevent directory traversal)
$safePage = trim($requestPath, '/');
if (empty($safePage)) {
    $safePage = 'index'; // Default page
}

$HTML = __DIR__ . "/pages/" . $safePage . ".html";
$PHP = __DIR__ . "/pages/" . $safePage . ".php";

// 3. Comparison/Decision logic: Does the file exist?
// if not graphical browser return a plaintext representation of the file
if (file_exists($HTML)) {
    // Open and serve the file
    echo file_get_contents($targetFile);

} elseif (file_exists($PHP)) {
    include $PHP;
} else {
    include "./404.php";
    exit;
}
?>
</div>
</body>
