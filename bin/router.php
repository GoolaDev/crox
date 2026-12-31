<?php
define("DOCROOT","htdocs");
// Get the requested URL path, excluding the query string.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Decode URL-encoded characters.
$path = ($path ==='/') ? 'index.php' : rawurldecode($path);

// Resolve the requested path relative to this script's directory.
$baseDir = realpath(__DIR__.DIRECTORY_SEPARATOR."..".DIRECTORY_SEPARATOR.DOCROOT);
$file = realpath($baseDir . DIRECTORY_SEPARATOR . ltrim($path, '/'));

// Reject nonexistent paths, directories, and paths outside the base directory.
if 
(
    $file === false ||
    !is_file($file) || 
    !str_starts_with($file, $baseDir . DIRECTORY_SEPARATOR)
) 
{
    http_response_code(404);
    echo '404 Not Found (script: router.php)';
    exit;
}

// Execute PHP files instead of serving their source code.
if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'php') {
    require $file;
    exit;
}

// Serve other file types directly.
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file);
finfo_close($finfo);
header('Content-Type: ' . ($mimeType ?: 'application/octet-stream'));

readfile($file);
exit;
?>
