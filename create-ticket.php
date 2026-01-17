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
  $subject = clean_line((string)($_POST['subject'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));

  $errors = [];
  if ($name === '') $errors[] = 'Name is required.';
  if ($email === '' || !is_valid_email($email)) $errors[] = 'Valid email is required.';
  if ($company === '') $errors[] = 'Company is required.';
  if ($subject === '') $errors[] = 'Subject is required.';
  if ($message === '') $errors[] = 'Message is required.';

  if (!$errors) {
    ensure_data_dir();
    $ticketId = make_ref('TCK');

    $row = [
      'type' => 'ticket',
      'ref' => $ticketId,
      'createdAt' => date('c'),
      'name' => $name,
      'email' => $email,
      'company' => $company,
      'subject' => $subject,
      'message' => $message,
      'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
      'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
      'status' => 'open',
    ];
    //append_jsonl($cfg['data_dir'] . '/tickets.jsonl', $row);

    // Email support
    $mailSubject = "New Support Ticket {$ticketId} — {$subject}";
    $body =
      "Ticket Ref: {$ticketId}\n" .
      "Name: {$name}\n" .
      "Email: {$email}\n" .
      "Company: {$company}\n" .
      "Subject: {$subject}\n\n" .
      "Message:\n{$message}\n\n" .
      "Time: " . date('Y-m-d H:i:s') . "\n";

    send_mail_safe($cfg, $cfg['support_email'], $mailSubject, $body, $email, $name);

    // Confirmation to customer
    $subject2 = "Ticket received: {$ticketId}";
    $body2 =
      "We have received your support request.\n\n" .
      "Your ticket reference is: {$ticketId}\n" .
      "We’ll respond based on your plan.\n";

    send_mail_safe($cfg, $email, $subject2, $body2, $cfg['support_email'], $cfg['company_name']);

    header('Location: /success.php?type=ticket&ref=' . urlencode($ticketId));
    exit;
  }
}

render_head($cfg, 'Create a support ticket | ' . $cfg['company_name'], 'Create a support ticket and receive a reference.');
render_header($cfg);
?>
<main class="container page">
  <div class="page-head">
    <h1>Create a support ticket</h1>
    <p class="muted">You’ll receive a ticket reference. Use it for follow-ups.</p>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert">
      <strong>Please fix:</strong>
      <ul>
        <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="card form" method="post" action="/create-ticket.php" novalidate>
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
      <span>Subject</span>
      <input name="subject" required value="<?= h($_POST['subject'] ?? '') ?>">
    </label>

    <label>
      <span>Message</span>
      <textarea name="message" rows="6" required value><?= h($_POST['message'] ?? '') ?></textarea>
    </label>

    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Create ticket</button>
      <a class="btn btn-ghost" href="/index.php">Back</a>
    </div>

    <p class="fineprint muted">
      Emails <?= h($cfg['support_email']) ?> and redirects to a confirmation page.
    </p>
  </form>
</main>
<?php render_footer($cfg); ?>
