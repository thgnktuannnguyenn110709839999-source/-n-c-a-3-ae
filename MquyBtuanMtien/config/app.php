<?php
// App config (base URL, site name) for running under subfolder like /taiweb
$APP_NAME = "TechStore";
// Compute BASE_URL as the project root path (not current subfolder like /auth)
$project_dir = basename(dirname(__DIR__)); // e.g. "taiweb"
$script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if ($project_dir && $script_name && str_starts_with($script_name, '/' . $project_dir)) {
    $BASE_URL = '/' . $project_dir;
} else {
    $BASE_URL = '';
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url_path($path) {
    global $BASE_URL;
    $path = '/' . ltrim($path, '/');
    return $BASE_URL . $path;
}
