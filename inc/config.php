<?php
declare(strict_types=1);
/* Settings come from environment variables when deployed (Aiven, Elastic Beanstalk, Render, Docker)
   and fall back to XAMPP/MAMP defaults when running locally. */
function env(string $key, string $default = ''): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}
define('DB_HOST', env('DB_HOST', 'sql.freedb.tech'));
define('DB_PORT', env('DB_PORT', '3306'));          // Aiven uses a custom port
define('DB_NAME', env('DB_NAME', 'freedb_kmghdgEA'));
define('DB_USER', env('DB_USER', 'u_NkKN28'));          // XAMPP default
define('DB_PASS', env('DB_PASS', 'VxscF0BzFwkb'));              // XAMPP default is empty
define('DB_SSL',  env('DB_SSL', 'false') === 'true'); // set true for Aiven / AWS RDS
define('DB_SSL_CA', env('DB_SSL_CA', __DIR__ . '/../certs/ca.pem'));
define('ADMIN_USER', env('ADMIN_USER', 'admin'));
define('ADMIN_PASSWORD', env('ADMIN_PASSWORD', 'ChangeMe123!')); // override in production
