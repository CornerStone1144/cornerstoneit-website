<?php 
declare(strict_types=1);

require __DIR__ . '/_guard.php';

$cfg = require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/db.php';

db_init($cfg);
$pdo = db($cfg);

// Counts
$counts = [
  'ticket_new' => 0,
  'ticket_open' => 0,
  'ticket_closed'=> 0,
  'quote_new' => 0,
  'quote_open' => 0,
  'quote_closed' => 0,
];

$stmt = $pdo->query("SELECT type, status, COUNT(*) AS c FROM requests GROUP BY type, status");
foreach ($stmt->fetchAll() as $row) {
  $key = $row['type'] . '_' . $row['status'];
  if (isset($counts[$key])) $counts[$key] = (int)$row['c'];
}

// Recent items
$recent = $pdo->query("
  SELECT ref, type, status, name, email, subject, created_at
  FROM requests
  ORDER BY datetime(created_at) DESC
  LIMIT 20
")->fetchAll();

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;background:#0b0f0e;color:#e7ecea;margin:0;padding:28px}
    a{color:#1d8f6c}
    .wrap{max-width:980px;margin:0 auto}
    .top{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:18px 0}
    .card{background:#101716;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:14px}
    .k{opacity:.8;font-size:13px}
    .v{font-size:22px;font-weight:800;margin-top:6px}
    table{width:100%;border-collapse:collapse;margin-top:12px}
    th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,.08);text-align:left;font-size:14px}
    th{opacity:.8;font-weight:700}
    .pill{display:inline-block;padding:2px 8px;border-radius:999px;border:1px solid rgba(255,255,255,.18);font-size:12px}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h1 style="margin:0">Admin Dashboard</h1>
      <div><a href="/admin/logout.php">Logout</a></div>
    </div>

    <div class="cards">
      <div class="card">
        <div class="k">Tickets (new / open / closed)</div>
        <div class="v">
          <?= $counts['ticket_new'] ?> / <?= $counts['ticket_open'] ?> / <?= $counts['ticket_closed'] ?>
        </div>
        <div style="margin-top:8px">
          <a href="/admin/list.php?type=ticket&status=new">View new</a> ·
          <a href="/admin/list.php?type=ticket&status=open">View open</a> ·
          <a href="/admin/list.php?type=ticket&status=closed">View closed</a>
        </div>
      </div>

      <div class="card">
        <div class="k">Quotes (new / open / closed)</div>
        <div class="v">
          <?= $counts['quote_new'] ?> / <?= $counts['quote_open'] ?> / <?= $counts['quote_closed'] ?>
        </div>
        <div style="margin-top:8px">
          <a href="/admin/list.php?type=quote&status=new">View new</a> ·
          <a href="/admin/list.php?type=quote&status=open">View open</a> ·
          <a href="/admin/list.php?type=quote&status=closed">View closed</a>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="k">Most recent requests</div>

      <?php if (!$recent): ?>
        <p style="margin:10px 0 0;opacity:.85">No requests found in the database yet.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Ref</th>
              <th>Type</th>
              <th>Status</th>
              <th>Name</th>
              <th>Email</th>
              <th>Subject</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $r): ?>
              <tr>
                <td><a href="/admin/ticket.php?ref=<?= h($r['ref']) ?>"><?= h($r['ref']) ?></a></td>
                <td><span class="pill"><?= h($r['type']) ?></span></td>
                <td><span class="pill"><?= h($r['status']) ?></span></td>
                <td><?= h($r['name']) ?></td>
                <td><?= h($r['email']) ?></td>
                <td><?= h((string)($r['subject'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
