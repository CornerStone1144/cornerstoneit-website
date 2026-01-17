<?php 
declare(strict_types=1);

$cfgPath = __DIR__ . '/config.php';
$cfg = require $cfgPath;

$pass = 'Technology@11'; // EXACT password you intend to use

$hash = (string)($cfg['admin_pass_hash'] ?? '');
echo "cfg_path={$cfgPath}\n";
echo "hash_prefix=" . substr($hash, 0, 7) . "\n";
echo "hash_len=" . strlen($hash) . "\n";
echo "verify=" . (password_verify($pass, $hash) ? 'YES' : 'NO') . "\n";
