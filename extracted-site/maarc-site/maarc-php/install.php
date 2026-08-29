<?php
/* ============================================================
   MAARC PHP BACKEND — DATABASE INSTALLER
   ------------------------------------------------------------
   NOTE: The database now auto-initializes on first API request.
   You only need to run this manually if you want to re-initialize
   or reset your database.
   
   Visit this page (https://your-host/maarc/install.php) to manually
   create all database tables (MySQL or SQLite), add the default
   admin login and default clinic settings.
   ============================================================ */
require_once __DIR__ . '/db.php';

$pdo = db();
$engine = $GLOBALS['DB']['engine'];
$auto  = ($engine === 'mysql') ? 'INTEGER PRIMARY KEY AUTO_INCREMENT' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
$log   = [];

function up($pdo, $sql) {
    try { $pdo->exec($sql); return true; }
    catch (Exception $e) { return false; }   // table may already exist
}

/* ---- users ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS users (
    id $auto,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TEXT
)");

/* ---- settings ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT
)");

/* ---- patients ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS patients (
    id TEXT PRIMARY KEY,
    name TEXT, phone TEXT, age TEXT, sex TEXT,
    concern TEXT, address TEXT,
    start_date TEXT, status TEXT DEFAULT 'New',
    total_sessions INTEGER DEFAULT 0,
    visits_per_week INTEGER DEFAULT 0,
    visits_done INTEGER DEFAULT 0,
    visits_log TEXT DEFAULT '',
    fee REAL DEFAULT 0,
    discount_pct REAL DEFAULT 0,
    notes TEXT DEFAULT '',
    created_at TEXT, updated_at TEXT
)");

/* ---- payments ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS payments (
    id TEXT PRIMARY KEY,
    patient_id TEXT,
    pay_date TEXT,
    amount REAL DEFAULT 0,
    method TEXT DEFAULT 'Cash',
    note TEXT DEFAULT '',
    created_at TEXT
)");

/* ---- appointments ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS appointments (
    id $auto,
    appt_ts TEXT,
    source TEXT DEFAULT 'Website',
    name TEXT, phone TEXT, email TEXT, age TEXT, sex TEXT,
    concern TEXT, home_visit TEXT, address TEXT,
    status TEXT DEFAULT 'New',
    note TEXT DEFAULT '',
    updated_at TEXT
)");

/* ---- testimonials ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS testimonials (
    id $auto,
    name TEXT, text TEXT, rating INTEGER DEFAULT 5,
    condition TEXT, created_at TEXT
)");

/* ---- gallery ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS gallery (
    id $auto,
    category TEXT, url TEXT, caption TEXT, created_at TEXT
)");

/* ---- visits ---- */
up($pdo, "CREATE TABLE IF NOT EXISTS visits (
    id $auto,
    visit_date TEXT UNIQUE,
    count INTEGER DEFAULT 0
)");

/* ---- seed admin user (only if no user exists) ---- */
$c = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ((int)$c === 0) {
    $st = $pdo->prepare("INSERT INTO users (username, password_hash, created_at) VALUES (?,?,?)");
    $st->execute([DEFAULT_ADMIN, password_hash(DEFAULT_PASSWORD, PASSWORD_DEFAULT), now_ts()]);
    $log[] = "Default admin user created with username: <b>" . DEFAULT_ADMIN . "</b>. Password is set in config.php - change it immediately after first login.";
} else {
    $log[] = "Admin user already exists (kept as-is).";
}

/* ---- seed default settings (only missing keys) ---- */
$defaults = [
    'clinic_name' => 'MAARC — Mumbai Alternative Acupuncture Research Center',
    'tagline'     => 'Rooted in Tradition · The Tao Way of Life',
    'phone'       => '+91 92244 11644',
    'whatsapp'    => '919224411644',
    'email'       => 'maarcgafur@gmail.com',
    'address'     => 'Ground Floor, Habib Manzil, Plot No. A77/78, Behind SBI Bank, Sector-20, Nerul West, Navi Mumbai, Maharashtra-400706',
    'maps_url'    => 'https://maps.app.goo.gl/vQEskhCkC6g6Jaed6',
    'currency'    => '₹',
    'timings'     => json_encode([
        'mon' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'tue' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'wed' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'thu' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'fri' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'sat' => ['closed'=>false,'open'=>'19:00','close'=>'22:00'],
        'sun' => ['closed'=>true, 'open'=>'09:00','close'=>'13:00'],
    ]),
    'installed'   => '1',
];
$ins = $pdo->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?,?)");
foreach ($defaults as $k => $v) { $ins->execute([$k, $v]); }
$log[] = "Default clinic settings added.";

/* uploads dir */
if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0775, true); }
@file_put_contents(UPLOAD_DIR . '/.htaccess', "Options -Indexes\n<FilesMatch \"\\.(php|phtml)$\">\n  Deny from all\n</FilesMatch>\n");
$log[] = "Uploads folder ready.";

$engineName = ($engine === 'mysql') ? 'MySQL (via PHPMyAdmin)' : 'SQLite (automatic)';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>MAARC Backend — Installer</title>
<style>
  body{background:#0d0b08;color:#f3ead4;font-family:Georgia,serif;text-align:center;padding:40px 18px}
  .card{max-width:520px;margin:0 auto;background:#191409;border:1px solid rgba(201,162,75,.35);border-radius:16px;padding:28px}
  h1{color:#c9a24b} .ok{color:#8fae5f;font-weight:bold;font-size:20px}
  ul{text-align:left;color:#a99c81;line-height:1.9;font-size:14px}
  a{color:#e6cf8f} code{background:#201a0e;border:1px solid rgba(201,162,75,.3);padding:2px 8px;border-radius:6px}
  .btn{display:inline-block;margin-top:16px;background:linear-gradient(135deg,#e6cf8f,#c9a24b);color:#141009;
       font-weight:bold;padding:12px 22px;border-radius:10px;text-decoration:none}
</style></head><body>
<div class="card">
  <h1>MAARC Backend</h1>
  <p class="ok">✔ INSTALLED SUCCESSFULLY</p>
  <p style="color:#a99c81">Database engine: <b style="color:#e6cf8f"><?php echo $engineName; ?></b></p>
  <ul>
    <?php foreach ($log as $l) echo "<li>$l</li>"; ?>
  </ul>
  <p style="color:#a99c81;font-size:13px">Next steps:<br>
  1. Open the dashboard: <a href="admin.php"><b>admin.php</b></a><br>
  2. Log in with the admin details above, then change the password in <b>Settings</b>.<br>
  3. For safety, delete this file (<code>install.php</code>) from your server.</p>
  <a class="btn" href="admin.php">Open Admin Dashboard →</a>
</div>
</body></html>
