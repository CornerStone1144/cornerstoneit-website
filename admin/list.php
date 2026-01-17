<?php 
declare(strict_types=1);

require __DIR__ . '/_guard.php';

$cfg = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/layout.php';

db_init($cfg);
$pdo = db($cfg);

$type = (string)($_GET['type'] ?? 'ticket');
$status = (string)($_GET['status'] ?? 'new');
$q = trim((string)($_GET['q'] ?? ''));

$allowedType = ['ticket','quote'];
$allowedStatus = ['new','open','closed'];

if (!in_array($type, $allowedType, true)) $type = 'ticket';
if (!in_array($status, $allowedStatus, true)) $status = 'new';

$params = [':type' => $type, ':status' => $status];
$where = "type = :type AND status = :status";

if ($q !== '') {
  $where .= " AND (ref LIKE :q OR name LIKE :q OR email LIKE :q OR company LIKE :q OR subject LIKE :q)";
  $params[':q'] = '%' . $q . '%';
}

$stmt = $pdo->prepare("SELECT * FROM requests WHERE $where ORDER BY created_at DESC LIMIT 200");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$title = ucfirst($type) . "s — " . ucfirst($status);

render_head($cfg, $title); render_header($cfg);
?>
<div class="card">
  <h1 style="margin:0 0 6px;"><?= h($title) ?></h1>

  <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin:10px 0 14px;">
    <a class="btn" href="/admin/index.php">← Dashboard</a>

    <form method="get" style="display:flex; gap:8px; align-items:center; margin:0;">
      <input type="hidden" name="type" value="<?= h($type) ?>">
      <input type="hidden" name="status" value="<?= h($status) ?>">
      <input name="q" value="<?= h($q) ?>" placeholder="Search ref/name/email/company/subject" style="min-width:280px;">
      <button class="btn" type="submit">Search</button>
      <?php if ($q !== ''): ?>
        <a class="btn" href="/admin/list.php?type=<?= h($type) ?>&status=<?= h($status) ?>">Clear</a>
      <?php endif; ?>
    </form>

    <div style="margin-left:auto; display:flex; gap:8px; flex-wrap:wrap;">
      <a class="chip" href="/admin/list.php?type=<?= h($type) ?>&status=new">New</a>
      <a class="chip" href="/admin/list.php?type=<?= h($type) ?>&status=open">Open</a>
      <a class="chip" href="/admin/list.php?type=<?= h($type) ?>&status=closed">Closed</a>
    </div>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>Ref</th>
        <th>Status</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Created</th>
      </tr>
    </thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="6" style="opacity:.75;">No results.</td></tr>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><a href="/admin/ticket.php?ref=<?= rawurlencode($r['ref']) ?>"><?= h($r['ref']) ?></a></td>
          <td><span class="badge"><?= h($r['status']) ?></span></td>
          <td><?= h($r['name']) ?></td>
          <td><?= h($r['email']) ?></td>
          <td><?= h((string)($r['subject'] ?? '')) ?></td>
          <td><?= h(uk_datetime($r['created_at'] ?? '')) ?></td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php
render_footer($cfg);
