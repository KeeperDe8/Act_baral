<?php
// Copy this file to local_secrets.php and fill in your SMTP credentials.
// IMPORTANT: Do NOT commit local_secrets.php.

if (!defined('MAIL_DRIVER')) define('MAIL_DRIVER', 'smtp');
if (!defined('MAIL_HOST')) define('MAIL_HOST', 'smtp.gmail.com');
if (!defined('MAIL_PORT')) define('MAIL_PORT', 587);
if (!defined('MAIL_ENCRYPTION')) define('MAIL_ENCRYPTION', 'tls');

if (!defined('MAIL_USERNAME')) define('MAIL_USERNAME', 'your-email@gmail.com');
if (!defined('MAIL_PASSWORD')) define('MAIL_PASSWORD', 'your-google-app-password');

if (!defined('MAIL_FROM_EMAIL')) define('MAIL_FROM_EMAIL', 'your-email@gmail.com');
if (!defined('MAIL_FROM_NAME')) define('MAIL_FROM_NAME', 'act');
