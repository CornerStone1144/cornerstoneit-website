<?php 
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function render_head(array $cfg, string $title, string $description = ''): void
{
    $cssPath = __DIR__ . '/../assets/style.css';
    $jsPath = __DIR__ . '/../assets/app.js';

    $cssV = asset_ver($cssPath);
    $jsV = asset_ver($jsPath);
    ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($title) ?></title>
  <meta name="description" content="<?= h($description ?: ($cfg['tagline'] ?? '')) ?>" />
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml" />
  <link rel="stylesheet" href="/assets/style.css?v=<?= h($cssV) ?>" />
  <script defer src="/assets/app.js?v=<?= h($jsV) ?>"></script>
</head>
<body>
<?php
}

function render_header(array $cfg): void
{
    ?>
  <header class="site-header" data-header>
    <div class="container header-inner">
      <a class="brand" href="/index.php">
        <img class="brand-mark" src="/assets/logo.svg" alt="<?= h($cfg['company_name'] ?? 'Company') ?> Logo" width="36" height="36">
        <div class="brand-text">
          <div class="brand-name"><?= h($cfg['company_name'] ?? '') ?></div>
          <div class="brand-tag"><?= h($cfg['tagline'] ?? '') ?></div>
        </div>
      </a>

      <button class="nav-toggle" type="button" aria-label="Menu" data-nav-toggle>
        <span></span><span></span><span></span>
      </button>

      <nav class="nav" data-nav>
        <a href="/index.php#services">Services</a>
        <a href="/index.php#plans">Plans</a>
        <a href="/index.php#how">How it works</a>
        <a class="btn btn-small" href="/quote.php">Request a quote456</a>
        <a class="btn btn-small btn-ghost" href="/create-ticket.php">Create ticket</a>
      </nav>
    </div>
  </header>
<?php
}

function render_footer(array $cfg): void
{
    $year = date('Y');
    ?>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-left">
        <div class="footer-brand"><?= h($cfg['company_name'] ?? '') ?></div>
        <div class="muted">© <?= h((string)$year) ?>. All rights reserved.</div>
      </div>
      <div class="footer-right">
        <a href="/index.php#contact">Contact</a>
        <a href="/create-ticket.php">Support</a>
        <a href="/quote.php">Quotes</a>
      </div>
    </div>
  </footer>
</body>
</html>
<?php
}
