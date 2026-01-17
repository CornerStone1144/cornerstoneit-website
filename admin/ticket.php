<?php 
declare(strict_types=1);

require __DIR__ . '/_guard.php';

$cfg = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/csrf.php';

db_init($cfg);
$pdo = db($cfg);

/**
 * UK date/time formatter (safe)
 * Accepts ISO string or empty/null and returns "-" if not valid.
 */



$ref = $_GET['ref'] ?? ($_GET['id'] ?? '');
$ref = is_string($ref) ? trim($ref) : '';
if ($ref === '') { http_response_code(400); exit('Missing ref'); }

$stmt = $pdo->prepare("SELECT * FROM requests WHERE ref = :ref LIMIT 1");
$stmt->execute([':ref' => $ref]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) { http_response_code(404); exit('Not found'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();

  // Update status
  if (isset($_POST['set_status'])) {
    $new = $_POST['status'] ?? 'open';
    $new = is_string($new) ? trim($new) : 'open';
    if (!in_array($new, ['new','open','closed'], true)) $new = 'open';

    $pdo->prepare("UPDATE requests SET status = :s, updated_at = :u WHERE id = :id")
        ->execute([
          ':s' => $new,
          ':u' => gmdate('c'),
          ':id' => (int)$r['id'],
        ]);

    header('Location: /admin/ticket.php?ref=' . urlencode($ref));
    exit;
  }

  // Add internal note
  if (isset($_POST['add_note'])) {
    $note = $_POST['note'] ?? '';
    $note = is_string($note) ? trim($note) : '';
    if ($note !== '') {
      $pdo->prepare("INSERT INTO request_notes(request_id, note, created_at) VALUES(:rid, :note, :at)")
          ->execute([
            ':rid' => (int)$r['id'],
            ':note' => $note,
            ':at' => gmdate('c'),
          ]);

      $pdo->prepare("UPDATE requests SET updated_at = :u WHERE id = :id")
          ->execute([
            ':u' => gmdate('c'),
            ':id' => (int)$r['id'],
          ]);
    }

    header('Location: /admin/ticket.php?ref=' . urlencode($ref));
    exit;
  }
}

// Notes (safe even if table exists but empty)
$notes = [];
try {
  $notesStmt = $pdo->prepare("SELECT * FROM request_notes WHERE request_id = :rid ORDER BY created_at DESC");
  $notesStmt->execute([':rid' => (int)$r['id']]);
  $notes = $notesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
  $notes = [];
}

$title = (string)($r['ref'] ?? 'Ticket');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;background:#0b0f0e;color:#e7ecea;margin:0;padding:28px;}
    a{color:#9fe7d1;text-decoration:none}
    .grid{display:grid;grid-template-columns:1.2fr .8fr;gap:14px;}
    @media(max-width:900px){.grid{grid-template-columns:1fr;}}
    .card{background:#101716;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:16px;}
    .muted{opacity:.78}
    textarea,select{width:100%;padding:10px;border-radius:12px;border:1px solid rgba(255,255,255,.12);background:#0b0f0e;color:#e7ecea}
    button{padding:10px 14px;border-radius:12px;border:0;background:#1d8f6c;color:white;font-weight:800;cursor:pointer}
    .pill{display:inline-block;padding:4px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.12)}
    pre{white-space:pre-wrap;word-wrap:break-word;margin:0}
    .top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
  </style>
</head>
<body>

<div class="top">
  <div>
    <div style="font-size:20px;font-weight:900;">
      <?= htmlspecialchars((string)($r['ref'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
    </div>
    <div class="muted">
      <?= htmlspecialchars((string)($r['type'] ?? 'ticket'), ENT_QUOTES, 'UTF-8') ?>
      · <span class="pill"><?= htmlspecialchars((string)($r['status'] ?? 'new'), ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  </div>

  <div>
    <a href="/admin/index.php?type=<?= urlencode((string)($r['type'] ?? 'ticket')) ?>">← Back</a>
  </div>
</div>

<div class="grid">
  <div class="card">
    <h3 style="margin:0 0 10px;">Customer</h3>
    <div class="muted">
      <?= htmlspecialchars((string)($r['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
      <?= htmlspecialchars((string)($r['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
      <?= htmlspecialchars((string)($r['company'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
    </div>

    <?php if (!empty($r['subject'])): ?>
      <div class="muted" style="margin-top:10px;">
        <strong>Subject:</strong>
        <?= htmlspecialchars((string)$r['subject'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <div class="muted" style="margin-top:10px;">
      Created: <?= htmlspecialchars(uk_datetime($r['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
      · Updated: <?= htmlspecialchars(uk_datetime($r['updated_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div style="margin-top:12px;padding:12px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:#0b0f0e;">
      <pre><?= htmlspecialchars((string)($r['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></pre>
    </div>

    <div class="muted" style="margin-top:10px;font-size:13px;">
      IP: <?= htmlspecialchars((string)($r['ip'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
      · UA: <?= htmlspecialchars((string)($r['user_agent'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
    </div>
  </div>

  <div class="card">
    <h3 style="margin:0 0 10px;">Actions</h3>

    <form method="post" style="margin-bottom:14px;">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
      <label class="muted">Status</label>
      <?php $cur = (string)($r['status'] ?? 'new'); ?>
      <select name="status">
        <option value="new" <?= $cur==='new'?'selected':'' ?>>New</option>
        <option value="open" <?= $cur==='open'?'selected':'' ?>>Open</option>
        <option value="closed" <?= $cur==='closed'?'selected':'' ?>>Closed</option>
      </select>
      <button name="set_status" value="1" style="margin-top:10px;">Update status</button>
    </form>

    <h3 style="margin:0 0 8px;">Internal notes</h3>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
      <textarea name="note" rows="4" placeholder="Internal note (not visible to customer)"></textarea>
      <button name="add_note" value="1" style="margin-top:10px;">Add note</button>
    </form>

    <div style="margin-top:14px;">
      <?php if (empty($notes)): ?>
        <div class="muted">No notes yet.</div>
      <?php else: ?>
        <?php foreach ($notes as $n): ?>
          <div style="margin-top:10px;padding:10px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:#0b0f0e;">
            <div class="muted" style="font-size:12px;">
              <?= htmlspecialchars(uk_datetime($n['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            </div>
            <div><?= nl2br(htmlspecialchars((string)($n['note'] ?? ''), ENT_QUOTES, 'UTF-8')) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
