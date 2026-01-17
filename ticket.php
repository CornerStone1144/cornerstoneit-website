<?php 
declare(strict_types=1);
$cfg = require __DIR__ . '/config.php';
require __DIR__ . '/includes/layout.php';

render_head($cfg, 'Create Ticket | '.$cfg['company_name'], 'Create a support ticket and receive a reference by email.');
render_header($cfg, 'ticket');
?>

<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <h2>Create a support ticket</h2>
      <p class="muted">You will receive a reference by email. Use that reference for tracking.</p>
    </div>

    <div class="formwrap reveal">
      <form class="form" action="create-ticket.php" method="post">
        <label><span>Name</span><input name="name" required></label>
        <label><span>Email</span><input name="email" type="email" required></label>
        <label><span>Company</span><input name="company" required></label>
        <label><span>Issue</span><textarea name="issue" required placeholder="What’s broken, who is affected, any error message, what changed."></textarea></label>
        <button class="btn" type="submit">Submit ticket</button>
        <p class="muted small">Tickets improve traceability and reduce repeat diagnostics.</p>
      </form>

      <div class="contactcard">
        <h3>Support notes</h3>
        <ul class="bullets">
          <li>Include screenshots if relevant (attach via reply email).</li>
          <li>If it’s business-down, state impact in the first line.</li>
          <li>Urgency is handled according to plan level and business impact.</li>
        </ul>
        <div class="contactcard__hr"></div>
        <p class="small muted"><strong>Contact:</strong> <?= h($cfg['support_email']) ?></p>
      </div>
    </div>
  </div>
</section>

<?php render_footer($cfg); ?>
