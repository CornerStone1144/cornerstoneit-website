<?php 
declare(strict_types=1);

$cfg = require __DIR__ . '/config.php';

require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/mail.php'; 
// only if this file calls send_mail_safe()

date_default_timezone_set($cfg['timezone'] ?? 'Europe/London');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = clean_line((string)($_POST['name'] ?? ''));
  $email = clean_line((string)($_POST['email'] ?? ''));
  $company = clean_line((string)($_POST['company'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));

  $errors = [];
  if ($name === '') $errors[] = 'Name is required.';
  if ($email === '' || !is_valid_email($email)) $errors[] = 'Valid email is required.';
  if ($company === '') $errors[] = 'Company is required.';
  if ($message === '') $errors[] = 'Message is required.';

  if (!$errors) {
    ensure_data_dir($cfg['data_dir']);
    $quoteId = make_ref('QTE');

    $row = [
      'type' => 'quote',
      'ref' => $quoteId,
      'createdAt' => date('c'),
      'name' => $name,
      'email' => $email,
      'company' => $company,
      'message' => $message,
      'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
      'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ];
    //append_jsonl($cfg['data_dir'] . '/quotes.jsonl', $row);

    // Email to support
    $subject = "New Quote Request {$quoteId}";
    $body =
      "Quote Ref: {$quoteId}\n" .
      "Name: {$name}\n" .
      "Email: {$email}\n" .
      "Company: {$company}\n\n" .
      "Message:\n{$message}\n\n" .
      "Time: " . date('Y-m-d H:i:s') . "\n";

    send_mail_safe($cfg, $cfg['support_email'], $subject, $body, $email, $name);

    // Confirmation to customer (optional, but good)
    $subject2 = "Quote request received: {$quoteId}";
    $body2 =
      "Thanks for your enquiry.\n\n" .
      "Your quote reference is: {$quoteId}\n" .
      "We’ll be in touch shortly.\n";

    send_mail_safe($cfg, $email, $subject2, $body2, $cfg['support_email'], $cfg['company_name']);

    header('Location: /success.php?type=quote&ref=' . urlencode($quoteId));
    exit;
  }
}

render_head($cfg, 'Request a quote | ' . $cfg['company_name'], 'Request a quote for managed IT support.');
render_header($cfg);
?>
<main class="container page">
  <div class="page-head">
    <h1>Request a quote</h1>
    <p class="muted">Short form. Clear next step. You receive a quote reference by email.</p>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert">
      <strong>Please fix:</strong>
      <ul>
        <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="card form" method="post" action="/quote.php" novalidate>
    <div class="grid-2">
      <label>
        <span>Name</span>
        <input name="name" autocomplete="name" required value="<?= h($_POST['name'] ?? '') ?>">
      </label>
      <label>
        <span>Email</span>
        <input name="email" type="email" autocomplete="email" required value="<?= h($_POST['email'] ?? '') ?>">
      </label>
    </div>

    <label>
      <span>Company</span>
      <input name="company" autocomplete="organization" required value="<?= h($_POST['company'] ?? '') ?>">
    </label>

    <label>
      <span>Message</span>
      <textarea name="message" rows="6" required value><?= h($_POST['message'] ?? '') ?></textarea>
    </label>

    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Send request</button>
      <a class="btn btn-ghost" href="/index.php">Back</a>
    </div>

    <p class="fineprint muted">
      Emails <?= h($cfg['support_email']) ?> and redirects to a confirmation page.
    </p>
  </form>
</main>
<?php render_footer($cfg); ?>
