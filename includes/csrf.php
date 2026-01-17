<?php 
declare(strict_types=1);
if (function_exists('csrf_start')) { return; }


function csrf_start(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
      'httponly' => true,
      'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
      'samesite' => 'Lax',
    ]);
    session_start();
  }
}

function csrf_token(): string {
  csrf_start();
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return (string)$_SESSION['csrf'];
}

function csrf_verify(): void {
  csrf_start();
  $sent = (string)($_POST['csrf'] ?? '');
  $real = (string)($_SESSION['csrf'] ?? '');
  if ($sent === '' || $real === '' || !hash_equals($real, $sent)) {
    http_response_code(403);
    exit('CSRF verification failed');
  }
}
