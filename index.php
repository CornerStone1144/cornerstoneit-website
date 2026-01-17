<?php 
declare(strict_types=1);

$cfg = require __DIR__ . '/config.php';

require __DIR__ . '/includes/layout.php';

render_head($cfg, $cfg['company_name'] . ' | Managed IT Support', 'Reliable IT support for small businesses in Derby & Nottingham.');
render_header($cfg);
?>
<main id="top">
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy reveal">
        <div class="pill">Operational continuity</div>
        <h1>IT support built for businesses that can’t afford downtime.</h1>
        <p class="lead">
          Managed Microsoft 365, devices, and office IT for small professional teams.
          Clear boundaries, predictable pricing, and response options that match business impact.
        </p>
        <div class="hero-cta">
          <a class="btn btn-primary" href="/quote.php">Request a quote</a>
          <a class="btn btn-ghost" href="/create-ticket.php">Create a support ticket</a>
        </div>

        <div class="hero-cards">
          <div class="mini-card">
            <div class="mini-title">Primary areas</div>
            <div class="mini-value">Derby & Nottingham</div>
          </div>
          <div class="mini-card">
            <div class="mini-title">Delivery model</div>
            <div class="mini-value">Remote-first • On-site when required</div>
          </div>
          <div class="mini-card">
            <div class="mini-title">Designed for</div>
            <div class="mini-value">Small teams (5–25 users)</div>
          </div>
        </div>
      </div>

      <aside class="hero-side reveal">
        <div class="card glass">
          <h3>Fast clarity, not IT drama.</h3>
          <ul class="check">
            <li>Microsoft 365 user + email support</li>
            <li>Device troubleshooting and setup</li>
            <li>Printer and connectivity support</li>
            <li>Clear response expectations by plan</li>
            <li>On-site available (plan dependent)</li>
          </ul>
          <div class="note">
            Existing client?<br>
            <a href="/create-ticket.php">Create ticket</a>
          </div>
          <div class="note muted">
            Contact: <?= h($cfg['support_email']) ?>
          </div>
        </div>
      </aside>
    </div>

    <div class="hero-bg" aria-hidden="true"></div>
  </section>

  <section id="services" class="section">
    <div class="container">
      <div class="section-head">
        <h2>Services</h2>
        <p class="muted">Support that fits small business reality: steady, measurable, and accountable.</p>
      </div>

      <div class="grid-3">
        <div class="card reveal">
          <h3>Microsoft 365 management</h3>
          <p>Users, mailboxes, MFA, password resets, onboarding/offboarding, and day-to-day admin.</p>
        </div>
        <div class="card reveal">
          <h3>Remote helpdesk</h3>
          <p>Fast triage, clear comms, sensible escalation. Tickets tracked with references.</p>
        </div>
        <div class="card reveal">
          <h3>Devices & office IT</h3>
          <p>Windows builds, endpoint setup, printers, Wi-Fi troubleshooting, and basic network support.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="plans" class="section section-alt">
    <div class="container">
      <div class="section-head">
        <h2>Support plans</h2>
        <p class="muted">Simple tiers. Clear response expectations. Upgrade anytime.</p>
      </div>

      <div class="grid-3">
        <div class="card pricing reveal">
          <div class="price-top">
            <h3>Essential</h3>
            <div class="price">From <strong>£55</strong><span>/user/month</span></div>
          </div>
          <ul class="check">
            <li>Remote support</li>
            <li>Business-hours response</li>
            <li>Email + ticket portal</li>
            <li>No on-site</li>
          </ul>
          <a class="btn btn-primary btn-full" href="/quote.php">Request a quote</a>
        </div>

        <div class="card pricing featured reveal">
          <div class="badge">Most popular</div>
          <div class="price-top">
            <h3>Business</h3>
            <div class="price">From <strong>£85</strong><span>/user/month</span></div>
          </div>
          <ul class="check">
            <li>Faster response</li>
            <li>Priority handling</li>
            <li>On-site available (chargeable)</li>
            <li>Basic reporting</li>
          </ul>
          <a class="btn btn-primary btn-full" href="/quote.php">Request a quote</a>
        </div>

        <div class="card pricing reveal">
          <div class="price-top">
            <h3>Premium</h3>
            <div class="price">From <strong>£115</strong><span>/user/month</span></div>
          </div>
          <ul class="check">
            <li>Agreed response targets</li>
            <li>On-site included (agreed hours)</li>
            <li>Monthly reviews</li>
            <li>Roadmap & standardisation</li>
          </ul>
          <a class="btn btn-primary btn-full" href="/quote.php">Request a quote</a>
        </div>
      </div>
    </div>
  </section>

  <section id="how" class="section">
    <div class="container">
      <div class="section-head">
        <h2>How it works</h2>
        <p class="muted">No fluff. A straightforward process your team understands.</p>
      </div>

      <div class="steps">
        <div class="step card reveal">
          <div class="step-num">1</div>
          <h3>Request a quote</h3>
          <p>Tell us your size, setup, and priorities. You’ll receive a quote reference.</p>
        </div>
        <div class="step card reveal">
          <div class="step-num">2</div>
          <h3>Onboarding</h3>
          <p>We document essentials, confirm access, and set expectations clearly.</p>
        </div>
        <div class="step card reveal">
          <div class="step-num">3</div>
          <h3>Support via tickets</h3>
          <p>Requests become tickets with references. You can track them and we can audit them.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="section section-alt">
    <div class="container">
      <div class="section-head">
        <h2>Contact</h2>
        <p class="muted">For support, use the ticket form. For pricing, request a quote.</p>
      </div>

      <div class="grid-2">
        <div class="card reveal">
          <h3>Request a quote</h3>
          <p>Best for new clients and pricing questions.</p>
          <a class="btn btn-primary" href="/quote.php">Go to quote form</a>
        </div>
        <div class="card reveal">
          <h3>Create a support ticket</h3>
          <p>Best for active issues and ongoing support.</p>
          <a class="btn btn-ghost" href="/create-ticket.php">Go to ticket form</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php render_footer($cfg); ?>
