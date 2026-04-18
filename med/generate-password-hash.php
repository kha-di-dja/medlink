<?php
declare(strict_types=1);



if ($argc < 2 || trim((string) $argv[1]) === "") {
  echo "Usage: php generate-password-hash.php \"YourPassword123!\"\n";
  exit(1);
}

$plainPassword = (string) $argv[1];
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

echo "Password: " . $plainPassword . PHP_EOL;
echo "Hash: " . $hash . PHP_EOL;
echo PHP_EOL;
echo "SQL example:" . PHP_EOL;
echo "UPDATE users SET password_hash = '" . addslashes($hash) . "' WHERE email = 'user@example.com';" . PHP_EOL;
