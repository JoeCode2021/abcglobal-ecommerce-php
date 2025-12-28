<?php
// Filesystem root of the project (folder that contains index.php)
$project_root = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR;

// Web root when using: php -S localhost:3000 (started inside project folder)
$app_path = '/';

// Load shared code (absolute paths; no include_path needed)
require_once $project_root . 'utility/tags.php';
require_once $project_root . 'model/db.php';


function display_error($error_message) {
    global $project_root;
    include $project_root . 'errors/error.php';
    exit;
}

function member_error($error_message) {
    global $project_root;
    include $project_root . 'errors/member_error.php';
    exit;
}

function redirect($url) {
    session_write_close();
    header("Location: " . $url);
    exit;
}

session_start();
