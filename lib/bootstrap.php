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

// Optional local secrets (kept out of version control)
$localSecrets = __DIR__ . '/local_secrets.php';
if (file_exists($localSecrets)) {
	require_once $localSecrets;
}

// Mail config (edit here for PHPMailer SMTP if you don't want to use environment variables)
if (!defined('MAIL_DRIVER')) {
	define('MAIL_DRIVER', getenv('MAIL_DRIVER') ?: 'mail'); // 'smtp' or 'mail'
}
if (!defined('MAIL_HOST')) {
	define('MAIL_HOST', getenv('MAIL_HOST') ?: '');
}
if (!defined('MAIL_PORT')) {
	define('MAIL_PORT', (int)(getenv('MAIL_PORT') ?: 587));
}
if (!defined('MAIL_USERNAME')) {
	define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: '');
}
if (!defined('MAIL_PASSWORD')) {
	define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
}
if (!defined('MAIL_ENCRYPTION')) {
	define('MAIL_ENCRYPTION', getenv('MAIL_ENCRYPTION') ?: 'tls'); // 'tls', 'ssl', or ''
}
if (!defined('MAIL_FROM_EMAIL')) {
	define('MAIL_FROM_EMAIL', getenv('MAIL_FROM_EMAIL') ?: 'no-reply@localhost');
}
if (!defined('MAIL_FROM_NAME')) {
	define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'PC Parts Shop');
}

// Seed data is provided in sql/schema.sql (no hard-coded seeding in PHP).
