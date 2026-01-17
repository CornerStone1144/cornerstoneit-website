<?php 
declare(strict_types=1);

$pass = 'Technology@11';
$hash = password_hash($pass, PASSWORD_BCRYPT);

header('Content-Type: text/plain; charset=UTF-8');
echo $hash;
