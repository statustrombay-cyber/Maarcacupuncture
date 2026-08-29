<?php
/* ============================================================
   MAARC PHP BACKEND — CONFIGURATION
   ------------------------------------------------------------
   DATABASE — you have TWO choices:

   OPTION A — MySQL via PHPMyAdmin (recommended if your host has it)
     • In cPanel → MySQL Databases, create a database and a user,
       then fill in the details below and set engine to 'mysql'.
     • You can then browse/edit everything in PHPMyAdmin anytime.

   OPTION B — SQLite (zero setup, no PHPMyAdmin needed)
     • Just leave engine as 'sqlite'.
     • The database file creates itself in the 'data' folder
       on the first run. Nothing else to do.
   ============================================================ */

$DB = [
  'engine' => 'sqlite',          // 'mysql'  or  'sqlite'
  'host'   => 'localhost',
  'name'   => 'maarc_db',        // MySQL database name
  'user'   => 'maarc_user',      // MySQL user
  'pass'   => 'change_me',       // MySQL password
];

/* Folder where gallery photos are saved (created automatically). */
define('UPLOAD_DIR', __DIR__ . '/uploads');

/* Default admin login — CHANGE THE PASSWORD IMMEDIATELY AFTER FIRST LOGIN */
define('DEFAULT_ADMIN',    'admin');
define('DEFAULT_PASSWORD', 'maarc@2026Admin#Secure');

/* Clinic timezone for all open/closed & timestamps. */
date_default_timezone_set('Asia/Kolkata');
