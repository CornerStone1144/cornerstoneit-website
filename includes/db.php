<?php 
declare(strict_types=1);

function db(array $cfg): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $path = (string)($cfg['db_path'] ?? '');
  if ($path === '') throw new RuntimeException('db_path missing in config.php');

  $dir = dirname($path);
  if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
  }

  $pdo = new PDO('sqlite:' . $path, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $pdo->exec("PRAGMA journal_mode=WAL;");
  $pdo->exec("PRAGMA foreign_keys=ON;");
  return $pdo;
}

function db_init(array $cfg): void {
  $pdo = db($cfg);

  $pdo->exec("
    CREATE TABLE IF NOT EXISTS requests (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      type TEXT NOT NULL CHECK(type IN ('ticket','quote')),
      ref TEXT NOT NULL UNIQUE,
      name TEXT NOT NULL,
      email TEXT NOT NULL,
      company TEXT,
      subject TEXT,
      message TEXT NOT NULL,
      status TEXT NOT NULL DEFAULT 'new' CHECK(status IN ('new','open','closed')),
      created_at TEXT NOT NULL,
      updated_at TEXT NOT NULL,
      ip TEXT,
      user_agent TEXT
    );
  ");

  $pdo->exec("
    CREATE TABLE IF NOT EXISTS request_notes (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      request_id INTEGER NOT NULL,
      note TEXT NOT NULL,
      created_at TEXT NOT NULL,
      FOREIGN KEY(request_id) REFERENCES requests(id) ON DELETE CASCADE
    );
  ");

  $pdo->exec("CREATE INDEX IF NOT EXISTS idx_requests_ref ON requests(ref);");
  $pdo->exec("CREATE INDEX IF NOT EXISTS idx_requests_type ON requests(type);");
  $pdo->exec("CREATE INDEX IF NOT EXISTS idx_requests_status ON requests(status);");
  $pdo->exec("CREATE INDEX IF NOT EXISTS idx_request_notes_request_id ON request_notes(request_id);");
}
