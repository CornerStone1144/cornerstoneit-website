<?php 
declare(strict_types=1);

$cfg = require __DIR__ . '/config.php';
date_default_timezone_set($cfg['timezone'] ?? 'Europe/London');
require __DIR__ . '/includes/layout.php';

$type = $_GET['type'] ?? 'request';
$ref = $_GET['ref'] ?? null;

$title = match ($type) {
  'quote' => 'Quote request received',
  'ticket' => 'Support ticket created',
  default => 'Request received',
};

render_head($cfg, $title, 'Confirmation');
render_header($cfg);
?>
<main class="container page">
  <section class="card success-card">
    <div class="success-icon" aria-hidden="true">✓</div>
    <h1><?= h($title) ?></h1>

    <?php if ($ref): ?>
      <p class="success-ref"><strong>Reference:</strong> <?= h($ref) ?></p>
      <p class="muted">Keep this reference for follow-ups.</p>
    <?php else: ?>
      <p class="muted">Thanks — we’ve received your request.</p>
    <?php endif; ?>

    <div class="success-actions">
      <a class="btn btn-primary" href="/index.php">Back to homepage</a>
      <a class="btn btn-ghost" href="/create-ticket.php">Create a support ticket</a>
      <a class="btn btn-ghost" href="/quote.php">Request a quote</a>
    </div>
  </section>
</main>
<?php render_footer($cfg); ?>
