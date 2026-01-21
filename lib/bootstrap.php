<?php
session_start();

require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/audit.php';

if (!defined('BASE_URL')) {
	$projectName = basename(dirname(__DIR__));
	define('BASE_URL', '/' . $projectName);
}

ensure_default_users();
