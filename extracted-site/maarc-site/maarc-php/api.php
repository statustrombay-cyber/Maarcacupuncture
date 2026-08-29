<?php
/* ============================================================
   MAARC PHP BACKEND — API
   ------------------------------------------------------------
   Public actions (no login):   ping, getSettings, getTestimonials,
                                getGallery, visit, submitAppointment
   Admin actions (login):       login, logout, checkSession, getAll,
                                listAppointments, setApptStatus,
                                addAppointment, savePatient, listPatients,
                                addVisit, cancelPatient, deletePatient,
                                addPayment, deletePayment, listPayments,
                                saveTestimonial, deleteTestimonial,
                                uploadImage, deleteGalleryItem,
                                saveSettings, changePassword, getVisits
   ============================================================ */
require_once __DIR__ . '/db.php';

/* CORS — allows your static site (e.g. Netlify) to call this API */
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

/* auto-initialize database if not installed */
function ensure_db() {
    if (db_installed()) {
        /* auto-migrate older databases: add columns that newer versions need.
           This is idempotent — safe to run on every request. */
        $pdo = db();
        $adds = [
            'patients' => ['email' => 'TEXT', 'home_visit' => 'TEXT'],
        ];
        foreach ($adds as $table => $cols) {
            foreach ($cols as $col => $type) {
                try { $pdo->exec("ALTER TABLE $table ADD COLUMN $col $type"); } catch (Exception $e) { /* exists */ }
            }
        }
        return;
    }
    
    /* Database not installed - auto-create tables and seed data */
    $pdo = db();
    $engine = $GLOBALS['DB']['engine'];
    $auto  = ($engine === 'mysql') ? 'INTEGER PRIMARY KEY AUTO_INCREMENT' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id $auto,
            username TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS patients (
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
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
            id TEXT PRIMARY KEY,
            patient_id TEXT,
            pay_date TEXT,
            amount REAL DEFAULT 0,
            method TEXT DEFAULT 'Cash',
            note TEXT DEFAULT '',
            created_at TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
            id $auto,
            appt_ts TEXT,
            source TEXT DEFAULT 'Website',
            name TEXT, phone TEXT, email TEXT, age TEXT, sex TEXT,
            concern TEXT, home_visit TEXT, address TEXT,
            status TEXT DEFAULT 'New',
            note TEXT DEFAULT '',
            updated_at TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials (
            id $auto,
            name TEXT, text TEXT, rating INTEGER DEFAULT 5,
            condition TEXT, created_at TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
            id $auto,
            category TEXT, url TEXT, caption TEXT, created_at TEXT
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS visits (
            id $auto,
            visit_date TEXT UNIQUE,
            count INTEGER DEFAULT 0
        )");
        
        /* Seed admin user */
        $st = $pdo->prepare("INSERT INTO users (username, password_hash, created_at) VALUES (?,?,?)");
        $st->execute([DEFAULT_ADMIN, password_hash(DEFAULT_PASSWORD, PASSWORD_DEFAULT), now_ts()]);
        
        /* Seed default settings */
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
        
        /* Create uploads directory */
        if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0775, true); }
        @file_put_contents(UPLOAD_DIR . '/.htaccess', "Options -Indexes\n<FilesMatch \"\\.(php|phtml)$\">\n  Deny from all\n</FilesMatch>\n");
        
    } catch (Exception $e) {
        json_out(['ok' => false, 'error' => 'Database initialization failed: ' . $e->getMessage()]);
    }
}
ensure_db();

session_start();

/* ================= helpers ================= */
function body() {
    $raw = file_get_contents('php://input');
    $d = json_decode($raw, true);
    return is_array($d) ? $d : [];
}
function logged_in() { return !empty($_SESSION['maarc_user']); }
function require_admin() {
    if (!logged_in()) json_out(['ok' => false, 'error' => 'auth']);
}
function setting($key, $default = '') {
    $st = db()->prepare('SELECT value FROM settings WHERE key = ?');
    $st->execute([$key]);
    $v = $st->fetchColumn();
    return ($v === false || $v === null) ? $default : $v;
}
function save_setting($key, $value) {
    $st = db()->prepare("INSERT INTO settings (key,value) VALUES (?,?)
                         ON CONFLICT(key) DO UPDATE SET value=excluded.value");
    $st->execute([$key, $value]);
}
function all_settings() {
    $out = [];
    $rows = db()->query('SELECT key, value FROM settings')->fetchAll();
    foreach ($rows as $r) $out[$r['key']] = $r['value'];
    if (isset($out['timings'])) {
        $j = json_decode($out['timings'], true);
        if (is_array($j)) $out['timings'] = $j;
    }
    return $out;
}
function fmt_time($x) {
    $p = explode(':', (string)($x ?: '19:00'));
    $h = (int)$p[0]; $m = $p[1] ?? '00';
    $ap = $h >= 12 ? 'PM' : 'AM';
    $h12 = $h % 12; if ($h12 === 0) $h12 = 12;
    return $h12 . ':' . $m . ' ' . $ap;
}
function to_mins($x) {
    $p = explode(':', (string)($x ?: '00:00'));
    return (int)$p[0] * 60 + (int)($p[1] ?? 0);
}
function today_status() {
    $t = setting('timings', '{}');
    $t = json_decode($t, true) ?: [];
    $now = new DateTime();
    $day = strtolower($now->format('D')); // mon..sun
    $mins = (int)$now->format('H') * 60 + (int)$now->format('i');
    $dd = $t[$day] ?? [];
    $open = $dd['open'] ?? '19:00';
    $close = $dd['close'] ?? '22:00';
    $closed = !empty($dd['closed']);
    if ($closed || $mins < to_mins($open) || $mins >= to_mins($close)) {
        $txt = ($day === 'sun') ? 'Closed · Sunday' : 'Closed · Opens ' . fmt_time($open);
    } else {
        $txt = 'Open · ' . fmt_time($open) . ' – ' . fmt_time($close);
    }
    return ['statusText' => $txt, 'day' => $day, 'now' => now_ts(), 'closed' => $closed];
}
function hours_summary() {
    $t = json_decode(setting('timings', '{}'), true) ?: [];
    $order = ['mon','tue','wed','thu','fri','sat','sun'];
    $short = ['mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat','sun'=>'Sun'];
    /* Open days only (closed days omitted entirely). */
    $openDays = [];
    foreach ($order as $i => $k) {
        $dd = $t[$k] ?? [];
        if (empty($dd['closed'])) {
            $openDays[] = ['i'=>$i, 'l'=>$short[$k], 'o'=>$dd['open'] ?? '19:00', 'c'=>$dd['close'] ?? '22:00'];
        }
    }
    /* All days closed -> just "Clinic Closed". */
    if (!$openDays) {
        return ['week' => 'Clinic Closed', 'sun' => ''];
    }
    /* Group only CONSECUTIVE days with the same time. */
    $groups = []; $cur = [$openDays[0]];
    for ($i=1; $i<count($openDays); $i++) {
        $prev = $cur[count($cur)-1];
        $sameTime = ($openDays[$i]['o'] === $prev['o'] && $openDays[$i]['c'] === $prev['c']);
        $contig   = ($openDays[$i]['i'] === $prev['i'] + 1);
        if ($sameTime && $contig) $cur[] = $openDays[$i];
        else { $groups[] = $cur; $cur = [$openDays[$i]]; }
    }
    $groups[] = $cur;
    $oneTime = true;
    foreach ($groups as $g) {
        if ($g[0]['o'] !== $groups[0][0]['o'] || $g[0]['c'] !== $groups[0][0]['c']) { $oneTime = false; break; }
    }
    $parts = [];
    foreach ($groups as $g) {
        $names = (count($g) === 1) ? $g[0]['l'] : $g[0]['l'] . ' – ' . $g[count($g)-1]['l'];
        $parts[] = $names . ($oneTime ? '' : ': ' . fmt_time($g[0]['o']) . ' – ' . fmt_time($g[0]['c']));
    }
    $week = implode(' · ', $parts);
    if ($oneTime) $week .= ': ' . fmt_time($groups[0][0]['o']) . ' – ' . fmt_time($groups[0][0]['c']);
    return ['week' => $week, 'sun' => ''];
}
function stats_all() {
    $pdo = db();
    $today = today_key(); $month = substr($today, 0, 7);
    $paidToday = 0; $paidMonth = 0; $paidAll = 0;
    $rows = $pdo->query('SELECT pay_date, amount FROM payments')->fetchAll();
    foreach ($rows as $r) {
        $d = substr((string)$r['pay_date'], 0, 10); $a = (float)$r['amount'];
        if ($d === $today) $paidToday += $a;
        if (substr($d, 0, 7) === $month) $paidMonth += $a;
        $paidAll += $a;
    }
    $inprogress=0; $completed=0; $cancelled=0; $sessions=0; $totalFee=0; $balance=0;
    $payMap = [];
    foreach ($pdo->query('SELECT patient_id, amount FROM payments') as $r) {
        $payMap[$r['patient_id']] = ($payMap[$r['patient_id']] ?? 0) + (float)$r['amount'];
    }
    foreach ($pdo->query('SELECT status, visits_done, fee, discount_pct, id FROM patients') as $r) {
        $st = $r['status'];
        if ($st === 'In Progress') $inprogress++;
        elseif ($st === 'Completed') $completed++;
        elseif ($st === 'Cancelled') $cancelled++;
        $sessions += (int)$r['visits_done'];
        $fee = (float)$r['fee']; $disc = (float)$r['discount_pct'];
        $net = $fee - $fee * $disc / 100; $totalFee += $net;
        $balance += max(0, $net - ($payMap[$r['id']] ?? 0));
    }
    $apptNew = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status='New'")->fetchColumn();
    $apptCount = (int)$pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
    $patCount  = (int)$pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
    $visTotal = (int)$pdo->query('SELECT COALESCE(SUM(count),0) FROM visits')->fetchColumn();
    return [
        'patients' => $patCount, 'activePatients' => $inprogress, 'completed' => $completed,
        'cancelled' => $cancelled, 'sessions' => $sessions, 'paidToday' => $paidToday,
        'paidMonth' => $paidMonth, 'outstanding' => round($balance, 2), 'totalFee' => round($totalFee, 2),
        'totalPaidAll' => $paidAll, 'appointments' => $apptCount, 'appointmentsNew' => $apptNew,
        'visits' => $visTotal,
    ];
}

/* ---- shape mappers: DB rows -> admin-UI camelCase ---- */
function map_patient($r) {
    return [
        'id' => $r['id'], 'name' => $r['name'], 'phone' => $r['phone'],
        'email' => $r['email'] ?? '', 'age' => $r['age'],
        'sex' => $r['sex'], 'concern' => $r['concern'], 'address' => $r['address'],
        'startDate' => $r['start_date'], 'status' => $r['status'],
        'totalSessions' => (int)$r['total_sessions'], 'visitsPerWeek' => (int)$r['visits_per_week'],
        'visitsDone' => (int)$r['visits_done'], 'visitsLog' => $r['visits_log'],
        'fee' => (float)$r['fee'], 'discountPct' => (float)$r['discount_pct'],
        'notes' => $r['notes'], 'createdAt' => $r['created_at'], 'updatedAt' => $r['updated_at'],
        'homeVisit' => $r['home_visit'] ?? '',
    ];
}
function map_payment($r) {
    return [
        'id' => $r['id'], 'patientId' => $r['patient_id'], 'date' => $r['pay_date'],
        'amount' => (float)$r['amount'], 'method' => $r['method'],
        'note' => $r['note'], 'createdAt' => $r['created_at'],
    ];
}
function map_appt($r) {
    return [
        'id' => (int)$r['id'], 'key' => (string)$r['id'], 'timestamp' => $r['appt_ts'],
        'source' => $r['source'], 'name' => $r['name'], 'phone' => $r['phone'],
        'email' => $r['email'], 'age' => $r['age'], 'sex' => $r['sex'],
        'concern' => $r['concern'], 'homeVisit' => $r['home_visit'], 'address' => $r['address'],
        'status' => $r['status'], 'note' => $r['note'], 'updatedAt' => $r['updated_at'],
    ];
}

/* ================= PUBLIC ACTIONS ================= */
$action = $_GET['action'] ?? (body()['action'] ?? '');
switch ($action) {

/* ---- ping: the 5-second alive test ---- */
case 'ping':
    json_out(['ok' => true, 'message' => 'MAARC backend is running', 'engine' => $GLOBALS['DB']['engine'], 'time' => now_ts()]);

/* ---- getSettings: live open/closed + hours + clinic info ---- */
case 'getSettings':
    $s = all_settings();
    json_out([
        'ok' => true,
        'today' => today_status(),
        'hoursSummary' => hours_summary(),
        'settings' => $s,
    ]);

/* ---- getTestimonials ---- */
case 'getTestimonials':
    $items = db()->query('SELECT name, text, rating, condition FROM testimonials ORDER BY id DESC')->fetchAll();
    json_out(['ok' => true, 'items' => $items]);

/* ---- getGallery ---- */
case 'getGallery':
    $base = base_url();
    $rows = db()->query('SELECT category, url, caption FROM gallery ORDER BY id DESC')->fetchAll();
    $items = [];
    $cats = [];
    foreach ($rows as $r) {
        $url = $r['url'];
        if ($url && strpos($url, '://') === false) $url = $base . '/' . $url;
        $items[] = ['category' => $r['category'], 'url' => $url, 'caption' => $r['caption']];
        if (!in_array($r['category'], $cats)) $cats[] = $r['category'];
    }
    json_out(['ok' => true, 'categories' => $cats, 'items' => $items]);

/* ---- visit: count once per device per day ---- */
case 'visit':
    $pdo = db(); $t = today_key();
    $st = $pdo->prepare("INSERT INTO visits (visit_date, count) VALUES (?,1)
                         ON CONFLICT(visit_date) DO UPDATE SET count=count+1");
    $st->execute([$t]);
    $q = $pdo->prepare('SELECT count FROM visits WHERE visit_date=?'); $q->execute([$t]);
    $c = (int)$q->fetchColumn();
    json_out(['ok' => true, 'today' => $c]);

/* ---- submitAppointment: from the website booking form ---- */
case 'submitAppointment':
    $b = body();
    $name = trim((string)($b['name'] ?? '')); $phone = trim((string)($b['phone'] ?? ''));
    if ($name === '') json_out(['ok' => false, 'error' => 'Name is required']);
    $st = db()->prepare('INSERT INTO appointments
        (appt_ts, source, name, phone, email, age, sex, concern, home_visit, address, status)
        VALUES (?,?,?,?,?,?,?,?,?,?,\'New\')');
    $st->execute([
        now_ts(), 'Website', $name, $phone,
        trim((string)($b['email'] ?? '')), trim((string)($b['age'] ?? '')),
        trim((string)($b['sex'] ?? '')), trim((string)($b['concern'] ?? '')),
        !empty($b['homeVisit']) ? 'Yes' : '', trim((string)($b['address'] ?? ''))
    ]);
    json_out(['ok' => true]);

/* ---- admin: login ---- */
case 'login':
    $b = body();
    $u = trim((string)($b['username'] ?? ''));
    $p = (string)($b['password'] ?? '');
    $st = db()->prepare('SELECT password_hash FROM users WHERE username = ?');
    $st->execute([$u]);
    $hash = $st->fetchColumn();
    if ($hash && password_verify($p, $hash)) {
        session_regenerate_id(true);
        $_SESSION['maarc_user'] = $u;
        json_out(['ok' => true, 'token' => session_id(), 'version' => '1.0.0', 'url' => base_url()]);
    }
    json_out(['ok' => false, 'error' => 'Wrong username or password']);

case 'logout':
    session_destroy();
    json_out(['ok' => true]);

case 'checkSession':
    json_out(['ok' => logged_in()]);

/* ---- admin: everything ---- */
case 'getAll':
    require_admin();
    $pdo = db();
    $appts = array_map('map_appt', $pdo->query('SELECT * FROM appointments ORDER BY id DESC')->fetchAll());
    $patients = array_map('map_patient', $pdo->query('SELECT * FROM patients ORDER BY created_at DESC')->fetchAll());
    $payments = array_map('map_payment', $pdo->query('SELECT * FROM payments ORDER BY id DESC')->fetchAll());
    $testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC')->fetchAll();
    $g = $pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll();
    $vis = $pdo->query('SELECT visit_date, count FROM visits ORDER BY id DESC LIMIT 14')->fetchAll();
    $s = all_settings();
    $base = base_url();
    foreach ($g as &$gi) { if ($gi['url'] && strpos($gi['url'], '://') === false) $gi['url'] = $base . '/' . $gi['url']; }
    json_out([
        'ok' => true,
        'stats' => stats_all(),
        'appointments' => $appts,
        'patients' => $patients,
        'payments' => $payments,
        'testimonials' => $testimonials,
        'gallery' => ['items' => $g],
        'settings' => ['today' => today_status(), 'settings' => $s],
        'visits' => ['total' => stats_all()['visits'], 'today' => 0, 'items' => $vis],
    ]);

case 'listAppointments': require_admin();
    json_out(['ok' => true, 'items' => array_map('map_appt', db()->query('SELECT * FROM appointments ORDER BY id DESC')->fetchAll())]);

case 'setApptStatus': require_admin();
    $b = body();
    $st = db()->prepare('UPDATE appointments SET status=?, note=?, updated_at=? WHERE id=?');
    $st->execute([(string)($b['status'] ?? 'New'), (string)($b['note'] ?? ''), now_ts(), (int)($b['key'] ?? 0)]);
    json_out(['ok' => true]);

case 'addAppointment': require_admin();
    $b = body();
    $st = db()->prepare('INSERT INTO appointments
        (appt_ts, source, name, phone, email, age, sex, concern, home_visit, address, status)
        VALUES (?,?,?,?,?,?,?,?,?,?,\'New\')');
    $st->execute([
        (string)($b['timestamp'] ?? now_ts()), 'Manual',
        trim((string)($b['name'] ?? '')), trim((string)($b['phone'] ?? '')),
        trim((string)($b['email'] ?? '')), trim((string)($b['age'] ?? '')),
        trim((string)($b['sex'] ?? '')), trim((string)($b['concern'] ?? '')),
        !empty($b['homeVisit']) ? 'Yes' : '', trim((string)($b['address'] ?? ''))
    ]);
    json_out(['ok' => true]);

case 'listPatients': require_admin();
    json_out(['ok' => true, 'items' => array_map('map_patient', db()->query('SELECT * FROM patients ORDER BY created_at DESC')->fetchAll())]);

case 'savePatient': require_admin();
    $b = body();
    $id = trim((string)($b['id'] ?? ''));
    $name = trim((string)($b['name'] ?? ''));
    $phone = trim((string)($b['phone'] ?? ''));
    $email = trim((string)($b['email'] ?? ''));
    $age = trim((string)($b['age'] ?? ''));
    /* ----- validation (same as the website booking form) ----- */
    if ($name === '') json_out(['ok' => false, 'error' => 'Name is required']);
    $phoneDigits = preg_replace('/\D/', '', $phone);
    if ($phone === '' || strlen($phoneDigits) !== 10) json_out(['ok' => false, 'error' => 'Enter a valid 10-digit mobile number']);
    $phone = $phoneDigits;
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Enter a valid email address']);
    if ($age !== '') {
        if (!ctype_digit($age) || strlen($age) > 3 || (int)$age < 1 || (int)$age > 120)
            json_out(['ok' => false, 'error' => 'Age must be a number up to 3 digits (1-120)']);
    }
    if ($id === '') $id = 'P' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    $homeVisit = !empty($b['homeVisit']) ? 'Yes' : '';
    $fields = [
        'name' => $name, 'phone' => $phone, 'email' => $email, 'age' => $age,
        'sex' => (string)($b['sex'] ?? ''), 'concern' => trim((string)($b['concern'] ?? '')),
        'address' => trim((string)($b['address'] ?? '')), 'start_date' => (string)($b['startDate'] ?? today_key()),
        'status' => (string)($b['status'] ?? 'New'), 'total_sessions' => (int)($b['totalSessions'] ?? 0),
        'visits_per_week' => (int)($b['visitsPerWeek'] ?? 0), 'visits_done' => (int)($b['visitsDone'] ?? 0),
        'visits_log' => (string)($b['visitsLog'] ?? ''), 'fee' => (float)($b['fee'] ?? 0),
        'discount_pct' => (float)($b['discountPct'] ?? 0), 'notes' => trim((string)($b['notes'] ?? '')),
        'home_visit' => $homeVisit,
    ];
    $exists = db()->prepare('SELECT id FROM patients WHERE id=?'); $exists->execute([$id]);
    if ($exists->fetchColumn()) {
        $set = ''; $vals = [];
        foreach ($fields as $k => $v) { $set .= ($set ? ',' : '') . $k . '=?'; $vals[] = $v; }
        $vals[] = now_ts();   /* updated_at */
        $vals[] = $id;        /* where */
        $st = db()->prepare("UPDATE patients SET $set, updated_at=? WHERE id=?");
        $st->execute($vals);
    } else {
        $cols = array_keys($fields);
        $ph = implode(',', array_fill(0, count($cols), '?'));
        $vals = array_values($fields);
        $vals[] = now_ts();   /* created_at */
        $vals[] = now_ts();   /* updated_at */
        $st = db()->prepare("INSERT INTO patients (id," . implode(',', $cols) . ",created_at,updated_at) VALUES (?,$ph,?,?)");
        array_unshift($vals, $id);
        $st->execute($vals);
    }
    json_out(['ok' => true, 'id' => $id]);

case 'addVisit': require_admin();
    $b = body();
    $pdo = db();
    $pid = (string)($b['patientId'] ?? '');
    $st = $pdo->prepare('SELECT * FROM patients WHERE id=?'); $st->execute([$pid]);
    $p = $st->fetch();
    if (!$p) json_out(['ok' => false, 'error' => 'Patient not found']);
    $done = (int)$p['visits_done'] + 1;
    $log = (string)$p['visits_log'];
    $t = today_key();
    if ($log) { $dates = explode('|', $log); if (!in_array($t, $dates)) $log = $t . '|' . $log; }
    else $log = $t;
    $st = $pdo->prepare('UPDATE patients SET visits_done=?, visits_log=?, status=CASE WHEN status=\'New\' THEN \'In Progress\' ELSE status END, updated_at=? WHERE id=?');
    $st->execute([$done, $log, now_ts(), $pid]);
    json_out(['ok' => true, 'visitsDone' => $done]);

case 'undoVisit': require_admin();
    $b = body();
    $pdo = db();
    $pid = (string)($b['patientId'] ?? '');
    $st = $pdo->prepare('SELECT * FROM patients WHERE id=?'); $st->execute([$pid]);
    $p = $st->fetch();
    if (!$p) json_out(['ok' => false, 'error' => 'Patient not found']);
    $done = (int)$p['visits_done'];
    $log = (string)$p['visits_log'];
    if ($done > 0) {
        $dates = array_filter(explode('|', $log));
        $dates = array_slice($dates, 1);
        $st = $pdo->prepare('UPDATE patients SET visits_done=?, visits_log=?, updated_at=? WHERE id=?');
        $st->execute([$done - 1, implode('|', $dates), now_ts(), $pid]);
    }
    json_out(['ok' => true, 'visitsDone' => max(0, $done - 1)]);

case 'deleteAppointment': require_admin();
    $st = db()->prepare('DELETE FROM appointments WHERE id=?');
    $st->execute([(int)(body()['id'] ?? 0)]);
    json_out(['ok' => true]);

case 'clearAppointments': require_admin();
    db()->exec('DELETE FROM appointments');
    json_out(['ok' => true]);

case 'clearPatients': require_admin();
    db()->exec('DELETE FROM patients');
    json_out(['ok' => true]);

case 'cancelPatient': require_admin();
    $b = body();
    $pid = (string)($b['patientId'] ?? '');
    $notes = trim((string)($b['reason'] ?? '')) ?: 'Cancelled in between treatment';
    $st = db()->prepare("UPDATE patients SET status='Cancelled', notes=CASE WHEN notes='' THEN ? ELSE notes || char(10) || ? END, updated_at=? WHERE id=?");
    $st->execute([$notes, $notes, now_ts(), $pid]);
    json_out(['ok' => true]);

case 'deletePatient': require_admin();
    $st = db()->prepare('DELETE FROM patients WHERE id=?');
    $st->execute([(string)(body()['patientId'] ?? '')]);
    json_out(['ok' => true]);

case 'listPayments': require_admin();
    json_out(['ok' => true, 'items' => array_map('map_payment', db()->query('SELECT * FROM payments ORDER BY id DESC')->fetchAll())]);

case 'addPayment': require_admin();
    $b = body();
    $id = 'R' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    $st = db()->prepare('INSERT INTO payments (id, patient_id, pay_date, amount, method, note, created_at) VALUES (?,?,?,?,?,?,?)');
    $st->execute([
        $id, (string)($b['patientId'] ?? ''), (string)($b['date'] ?? today_key()),
        (float)($b['amount'] ?? 0), (string)($b['method'] ?? 'Cash'),
        trim((string)($b['note'] ?? '')), now_ts()
    ]);
    json_out(['ok' => true, 'id' => $id]);

case 'deletePayment': require_admin();
    $st = db()->prepare('DELETE FROM payments WHERE id=?');
    $st->execute([(string)(body()['paymentId'] ?? '')]);
    json_out(['ok' => true]);

case 'saveTestimonial': require_admin();
    $b = body();
    $name = trim((string)($b['name'] ?? '')); $text = trim((string)($b['text'] ?? ''));
    if ($name === '' || $text === '') json_out(['ok' => false, 'error' => 'Name and text are required']);
    $rating = (int)($b['rating'] ?? 5); if ($rating < 1 || $rating > 5) $rating = 5;
    $st = db()->prepare('SELECT id FROM testimonials WHERE name=?'); $st->execute([$name]);
    if ($st->fetchColumn()) {
        $u = db()->prepare('UPDATE testimonials SET text=?, rating=?, condition=? WHERE name=?');
        $u->execute([$text, $rating, trim((string)($b['condition'] ?? '')), $name]);
    } else {
        $i = db()->prepare('INSERT INTO testimonials (name, text, rating, condition, created_at) VALUES (?,?,?,?,?)');
        $i->execute([$name, $text, $rating, trim((string)($b['condition'] ?? '')), now_ts()]);
    }
    json_out(['ok' => true]);

case 'deleteTestimonial': require_admin();
    $st = db()->prepare('DELETE FROM testimonials WHERE name=?');
    $st->execute([(string)(body()['name'] ?? '')]);
    json_out(['ok' => true]);

case 'uploadImage': require_admin();
    $b = body();
    $data = (string)($b['image'] ?? '');
    if (preg_match('/^data:image\/([a-z+]+);base64,(.*)$/s', $data, $m)) {
        $ext = strtolower($m[1]); if (strpos($ext, '+') !== false) $ext = substr($ext, 0, strpos($ext, '+'));
        if (!in_array($ext, ['jpg','jpeg','png','gif','webp','bmp'])) $ext = 'jpg';
        $bin = base64_decode($m[2]);
        if (!is_dir(UPLOAD_DIR)) { if (!@mkdir(UPLOAD_DIR, 0775, true)) json_out(['ok'=>false,'error'=>'Could not create uploads folder — set it writable (chmod 775)']); }
        $name = 'gallery_' . date('Ymd_His') . '_' . substr(bin2hex(random_bytes(3)),0,5) . '.jpg';

        /* ---- server-side auto resize + compress (GD) ----
           Phones send huge photos — we scale to max 900px, straighten rotation,
           flatten transparency, and save as quality-78 JPEG so the website
           loads fast. If GD is missing, we keep the original bytes. */
        $processed = null;
        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($bin);
            if ($src) {
                /* fix EXIF orientation so phone photos aren't sideways */
                if (function_exists('exif_read_data') && in_array($ext, ['jpg','jpeg'])) {
                    $tmp = tempnam(sys_get_temp_dir(), 'maarc');
                    file_put_contents($tmp, $bin);
                    $ex = @exif_read_data($tmp);
                    @unlink($tmp);
                    if (!empty($ex['Orientation'])) {
                        $o = (int)$ex['Orientation'];
                        if ($o == 3) $src = imagerotate($src, 180, 0);
                        elseif ($o == 6) $src = imagerotate($src, -90, 0);
                        elseif ($o == 8) $src = imagerotate($src, 90, 0);
                    }
                }
                $w = imagesx($src); $h = imagesy($src);
                $max = 900;
                if ($w > $max || $h > $max) {
                    $r = min($max / $w, $max / $h);
                    $nw = max(1, (int)round($w * $r)); $nh = max(1, (int)round($h * $r));
                    $dst = imagecreatetruecolor($nw, $nh);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    imagedestroy($src); $src = $dst;
                }
                /* flatten transparency onto a light background */
                $w2 = imagesx($src); $h2 = imagesy($src);
                $flat = imagecreatetruecolor($w2, $h2);
                $bg = imagecolorallocate($flat, 13, 11, 8); /* matches the dark site bg */
                imagefill($flat, 0, 0, $bg);
                imagecopy($flat, $src, 0, 0, 0, 0, $w2, $h2);
                ob_start();
                imagejpeg($flat, null, 78);
                $processed = ob_get_clean();
                imagedestroy($src); imagedestroy($flat);
            }
        }
        if ($processed !== null && strlen($processed) > 0) {
            file_put_contents(UPLOAD_DIR . '/' . $name, $processed);
        } else {
            /* GD unavailable or failed — keep original (use proper extension) */
            if ($ext !== 'jpg') { $name = 'gallery_' . date('Ymd_His') . '_' . substr(bin2hex(random_bytes(3)),0,5) . '.' . $ext; }
            file_put_contents(UPLOAD_DIR . '/' . $name, $bin);
        }
        $url = 'uploads/' . $name;
        $st = db()->prepare('INSERT INTO gallery (category, url, caption, created_at) VALUES (?,?,?,?)');
        $st->execute([trim((string)($b['category'] ?? 'Treatments')), $url, trim((string)($b['caption'] ?? '')), now_ts()]);
        json_out(['ok' => true, 'url' => $url]);
    }
    json_out(['ok' => false, 'error' => 'No image data']);

case 'deleteGalleryItem': require_admin();
    $url = (string)(body()['url'] ?? '');
    $st = db()->prepare('DELETE FROM gallery WHERE url=?'); $st->execute([$url]);
    $file = UPLOAD_DIR . '/' . basename($url);
    if (is_file($file)) @unlink($file);
    json_out(['ok' => true]);

case 'saveSettings': require_admin();
    $b = body();
    foreach (['clinic_name','tagline','phone','whatsapp','email','address','maps_url','currency'] as $k) {
        if (isset($b[$k])) save_setting($k, (string)$b[$k]);
    }
    if (!empty($b['timings']) && is_array($b['timings'])) save_setting('timings', json_encode($b['timings']));
    json_out(['ok' => true]);

case 'changePassword': require_admin();
    $b = body();
    $cur = (string)($b['current'] ?? ''); $neu = (string)($b['password'] ?? '');
    $st = db()->prepare('SELECT password_hash FROM users WHERE username=?');
    $st->execute([$_SESSION['maarc_user']]);
    if (!password_verify($cur, $st->fetchColumn())) json_out(['ok' => false, 'error' => 'Current password is wrong']);
    if (strlen($neu) < 6) json_out(['ok' => false, 'error' => 'New password must be at least 6 characters']);
    $u = db()->prepare('UPDATE users SET password_hash=? WHERE username=?');
    $u->execute([password_hash($neu, PASSWORD_DEFAULT), $_SESSION['maarc_user']]);
    json_out(['ok' => true]);

case 'clearTestimonials': require_admin();
    db()->exec('DELETE FROM testimonials');
    json_out(['ok' => true, 'cleared' => 'testimonials']);

case 'clearGallery': require_admin();
    $rows = db()->query('SELECT url FROM gallery')->fetchAll();
    foreach ($rows as $r) {
        $f = UPLOAD_DIR . '/' . basename($r['url']);
        if (is_file($f)) @unlink($f);
    }
    db()->exec('DELETE FROM gallery');
    json_out(['ok' => true, 'cleared' => 'gallery']);

case 'getVisits': require_admin();
    $rows = db()->query('SELECT visit_date, count FROM visits ORDER BY id DESC LIMIT 14')->fetchAll();
    $total = (int)db()->query('SELECT COALESCE(SUM(count),0) FROM visits')->fetchColumn();
    json_out(['ok' => true, 'total' => $total, 'today' => 0, 'items' => $rows]);

case 'saveAccount': require_admin();
    $b = body();
    $cur = (string)($b['current'] ?? '');
    $st = db()->prepare('SELECT password_hash FROM users WHERE username=?');
    $st->execute([$_SESSION['maarc_user']]);
    if (!password_verify($cur, $st->fetchColumn())) json_out(['ok' => false, 'error' => 'Current password is wrong']);
    $u = trim((string)($b['username'] ?? ''));
    if ($u !== '' && $u !== $_SESSION['maarc_user']) {
        $c = db()->prepare('SELECT id FROM users WHERE username=?'); $c->execute([$u]);
        if ($c->fetchColumn()) json_out(['ok' => false, 'error' => 'Username already taken']);
        $up = db()->prepare('UPDATE users SET username=? WHERE username=?');
        $up->execute([$u, $_SESSION['maarc_user']]);
        $_SESSION['maarc_user'] = $u;
    }
    $neu = (string)($b['password'] ?? '');
    if ($neu !== '') {
        if (strlen($neu) < 6) json_out(['ok' => false, 'error' => 'New password must be at least 6 characters']);
        $up = db()->prepare('UPDATE users SET password_hash=? WHERE username=?');
        $up->execute([password_hash($neu, PASSWORD_DEFAULT), $_SESSION['maarc_user']]);
    }
    json_out(['ok' => true]);

default:
    json_out(['ok' => false, 'error' => 'Unknown action: ' . $action]);
}
