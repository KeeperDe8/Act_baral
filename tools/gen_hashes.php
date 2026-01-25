<?php
$pw = [
    'Admin123!',
    'Staff123!',
    'Guest123!',
];
foreach ($pw as $p) {
    echo password_hash($p, PASSWORD_DEFAULT), PHP_EOL;
}
