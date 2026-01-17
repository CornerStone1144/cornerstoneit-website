<?php 
declare(strict_types=1);

return [
  // Change these any time (domain changes etc.)
  'company_name' => 'Cornerstone IT Services',
  'tagline' => 'Managed Microsoft 365 + Office IT Support',
  'primary_domain' => 'cornerstone-it.co.uk',

  // Where quotes/tickets go
  'support_email' => 'support@cornerstone-it.co.uk',

  // Used as a default From (some hosts need a domain email)
  'from_email' => 'no-reply@cornerstone-it.co.uk',

  // Storage
'data_dir' => __DIR__ . '/data',
'db_path' => __DIR__ . '/data/cornerstone.sqlite',


  // Basic security
  'timezone' => 'Europe/London',

  // Admin login
  'admin_user' => 'admin',
  // Put your bcrypt hash here (password_hash('YOURPASSWORD', PASSWORD_BCRYPT))
  'admin_pass_hash' => '$2y$10$csKYOXw.6554Kd4nWPhzlOLSM6FeNQMKzCi5SegVmfhBdtPPwPHYa',
  
];
