<?php
require __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');

echo "DB NAME: " . ($dbname ?: 'EMPTY') . PHP_EOL;
echo "DB HOST: " . ($dbhost ?: 'EMPTY') . PHP_EOL;
echo "PDO: " . ($pdo instanceof PDO ? 'CONNECTED' : 'NOT CONNECTED') . PHP_EOL;
