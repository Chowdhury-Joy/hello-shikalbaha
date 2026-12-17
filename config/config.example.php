<?php
// Copy to config/config.php (never committed) and fill in. The deploy script writes it for you.
return [
    // Public address of the site, no trailing slash. Used in share tags, sitemap and robots.txt.
    'base_url' => 'https://helloshikalbaha.com',

    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'helloshikalbaha',
        'user' => 'helloshikalbaha',
        'pass' => '',
    ],

    // Long random string. Used to hash IPs for rate limiting and to sign sessions.
    'app_secret' => 'change-me-to-a-long-random-string',

    // One-time code for creating the first admin at /admin/setup. Ignored once an admin exists.
    'setup_token' => 'change-me-too',

    // The site sits behind Cloudflare: take the visitor IP from CF-Connecting-IP.
    'trust_cloudflare' => true,

    // Show PHP errors in the browser. Keep false on the live server.
    'debug' => false,

    // Where uploaded photos are kept (outside the web folder).
    'storage_dir' => dirname(__DIR__) . '/storage',
];
