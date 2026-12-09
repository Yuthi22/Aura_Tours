<?php
// Copy this file to admin_config.php and set your own admin login.
// admin_config.php is listed in .gitignore, so the password never goes to GitHub.
//
// To make a password hash, run this in a terminal and paste the result below:
//   C:\xampp\php\php.exe -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"

define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', 'paste-the-hash-here');
