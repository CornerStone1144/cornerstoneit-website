<?php 
declare(strict_types=1);

$cfg = require __DIR__ . '/../config.php';
date_default_timezone_set((string)$cfg['timezone']);

require_once __DIR__ . '/../includes/db.php';

@mkdir((string)$cfg['data_dir'], 0755, true);

$pdo = db($cfg);
db_migrate($pdo);

echo "OK: database ready\n";
