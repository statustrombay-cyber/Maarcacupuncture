# MAARC PHP Backend — Setup Guide (the proper database way) 💛
### MySQL via PHPMyAdmin (or SQLite if you prefer zero setup)

Your idea was right: a real **database on your hosting** is the correct way — and it's now
built and fully tested. You manage everything from a page on your own website (`admin.php`),
your data lives in a proper database (PHPMyAdmin), and the public website reads from it live.

---

## What you get

- 📅 **Appointments** — website bookings + phone/walk-ins, flag New → In Progress → Completed / Cancelled, Call / WhatsApp
- 👤 **Patients** — plan (sessions + visits/week), + Log Visit, Cancel mid-treatment
- 💰 **Payments** — Cash / UPI / Bank Transfer / Cheque, paid vs balance, discount %, **Receipt PDF** (Treatment Fees, ₹, words)
- 📄 **Report PDF** — Presenting Complaint / Doctor's Notes & Assessment / Follow-up, "Acupuncture & Homoeopathy", signed **"Digitally signed by Dr. Abdul Gafur"**
- 📊 Reports + **Excel download** · 🗣️ Testimonials · 🖼️ Gallery uploads · ⏰ Timings · 👁 Visits
- 🔐 **Admin login** on the website page itself (username + password, changeable in Settings)
- 🗄️ Everything visible/editable in **PHPMyAdmin** anytime

---

## The two options for the database

**OPTION A — MySQL via PHPMyAdmin** (use this if your hosting has cPanel/PHPMyAdmin — most do)
1. Log into your hosting cPanel → **MySQL Databases**
2. Create a database (e.g. `maarc_db`) and a user (e.g. `maarc_user` + a password)
3. Add the user to the database with **ALL PRIVILEGES**
4. Open `config.php` and fill in: engine `'mysql'`, host (usually `localhost`), database name, user, password
5. Upload the `maarc-php` folder → open `install.php` once → done

**OPTION B — SQLite** (zero setup, no PHPMyAdmin needed)
- Just leave `config.php` as `'engine' => 'sqlite'` — the database creates itself.
- Perfect if you don't have (or don't want to touch) PHPMyAdmin.

---

## Setup — 6 simple steps

**Step 1.** Decide Option A or B above (SQLite = nothing to do; MySQL = fill `config.php`).

**Step 2.** Upload the whole **`maarc-php`** folder to your hosting into your website folder
(e.g. `public_html/maarc-php` or just `public_html`). Use the hosting file manager or
FileZilla — same as you upload the website.

**Step 3.** Open this address in your browser (adjust to your folder):
```
https://your-site/maarc-php/install.php
```
You'll see **"✔ INSTALLED SUCCESSFULLY"** and your admin login:
- Username: **`admin`**
- Password: Check your `config.php` file (default password is defined there)

**Step 4.** Open the admin dashboard:
```
https://your-site/maarc-php/admin.php
```
Log in → **Settings** → change the username/password. Also set your clinic timings.

**Step 5.** (Connect the public website so it shows live data)
Open **`assets/js/maarc-backend.js`** in your website folder and paste:
```javascript
var MAARC_BACKEND = 'https://your-site/maarc-php/api.php';
```
Re-upload the website folder (to Netlify or the same PHP host) and hard-refresh.
Now the homepage top bar (Open/Closed + hours), testimonials and gallery come **live from
your database** — edit in `admin.php` → website updates instantly.

**Step 6.** For safety, **delete `install.php`** from the server after setup (it only needed
to run once). Keep `config.php` and `db.php` safe (`.htaccess` already blocks downloads).

---

## ✅ 5-second self-test
Open this (adjust the folder):
```
https://your-site/maarc-php/api.php?action=ping
```
You should see: `{"ok":true,"message":"MAARC backend is running","engine":"sqlite",...}` → it's alive!

---

## Where is my data?
- **MySQL:** log into **PHPMyAdmin** → your database → tables: `users`, `settings`,
  `patients`, `payments`, `appointments`, `testimonials`, `gallery`, `visits`.
  You can browse/edit everything there directly, or just use `admin.php`.
- **SQLite:** a file `data/maarc.db` inside the `maarc-php` folder (protected by .htaccess).

---

## Daily use
| Tab | What it does |
|---|---|
| Home | New appointments, patients in progress, collected today, balance due, website visits |
| Appointments | Filter + flag statuses, **+ New Appointment**, Call, WhatsApp, **→ Patient** |
| Patients | **+ New Patient**, plan (sessions/visits/week/fee/discount), **+ Log Visit**, Cancel |
| Payments | **+ Payment** (Cash/UPI/Bank Transfer/Cheque) → balance updates, **Receipt PDF** |
| Reports | Pick patient → **Clinic Report PDF** or **Receipt PDF**, summary, **Excel download** |
| Content | Testimonials + Gallery upload → go live on the website |
| Settings | Timings per day, clinic details + full address (letterhead), username & password |

---

## Troubleshooting
| Problem | Fix |
|---|---|
| api.php says "Not installed" | The database auto-initializes on first request. If you see this error, check file permissions or run `install.php` manually |
| Wrong password | Default username is `admin`. Password is in `config.php`. Reset: in PHPMyAdmin (or delete `data/maarc.db` for SQLite) then run `install.php` again |
| MySQL "connection failed" | Check `config.php` details; make sure the DB user has ALL PRIVILEGES |
| Site still shows old hours | Hard-refresh; check the ping test; make sure `maarc-backend.js` has the right `api.php` URL |
| Uploads not showing on site | Photos are at `your-site/maarc-php/uploads/...` — the site fetches their full URL from the API |
| I want to start fresh | Delete the tables (or the `.db` file) and run `install.php` again |

---

*Made with 💛 for Dr. Abdul Gafur & the MAARC family. Keep healing!*


---

## ⚠️ IMPORTANT — read this before uploading

1. **You do NOT need WordPress.** WordPress is optional and would fight with our files.
   If the host asks about "htdocs already exists" or offers to install WordPress — **skip it /
   cancel it**. You only upload two folders into htdocs: `maarc-website` and `maarc-php`.

2. **phpLiteAdmin** (and "my website SQL") are just database *viewers* — you do NOT need to
   log into them. Our system creates its database automatically (SQLite) or uses the MySQL
   database you create in cPanel. There is no "set up phpMyAdmin login" step.

3. **If edits are not showing on your website**, in this order:
   - Open the backend test: `https://your-domain/maarc-php/api.php?action=ping` — you must see `{"ok":true,...}`.
   - Make sure `assets/js/maarc-backend.js` on the **uploaded website** contains your api.php URL.
   - **Re-upload the website files** (the backend edits alone don't change the site).
   - **Hard-refresh** the website (phone: pull down / clear cache · computer: Ctrl+F5).
     The browser caches old files — the site now loads the config with `?v=2026b` to help, but
     a hard refresh is still the fastest way to see updates.

4. **Photos you upload are now automatically resized & compressed on the server** (max 900px,
   quality-78 JPEG, phone-rotation fixed) so they display fast on the website.

5. In the admin dashboard: **to add a patient, use Patients → + New Patient** (appointments
   arrive automatically from the website booking form). Gallery categories are only:
   Treatments, Awards, Teachings.


---

## ✅ NEW in this version (re-upload to get them)

1. **Login screen now shows the admin username** (default: `admin`). Password is set in `config.php`. If your screen still
   says "doctor", you're running an old file — replace `admin.php` with the one in this zip
   (keep your `data` folder — that's your database).
2. **Patient Email field** — when adding/editing a patient you can enter both
   **Phone/WhatsApp** and **Email**.
3. **Send WhatsApp / Send Email / Send Both Files** buttons on each patient card:
   - **Send WhatsApp** (needs the phone number) — opens WhatsApp with a pre-filled message:
     "Hello [name], this is MAARC… please find your report/receipt for [date]… thank you for
     visiting, we look forward to seeing you again."
   - **Send Email** (needs the email) — opens your email app with subject
     *"MAARC Acupuncture Clinic — Clinic Report / Receipt for [name]"* and the same message.
   - **Send Both Files** — builds BOTH the Report and the Receipt PDF, then on your phone opens
     the share sheet (WhatsApp / Gmail / any app) with both files attached. On a computer it
     downloads both PDFs and opens WhatsApp/Email with the message.
4. Photos are auto-resized & compressed (max 900px, JPEG) on upload.
5. To re-upload safely: replace `admin.php`, `api.php`, `install.php`, `config.php`, `db.php`
   with the new ones — **do NOT delete your `data` folder** (your patients/payments are there).
   Run `install.php` again once (it won't erase anything — it only adds missing columns).


---

## 🚀 NEW in this update (v3) — fixes "old photos / old testimony keep coming back"

**Why it happened:** the old website files had 6 built-in sample testimonial cards and sample
gallery photos baked into them. If the database data was slow or a phone loaded a cached copy,
those OLD samples appeared instead of yours — and sometimes the live data "vanished" back to them.

**What I changed (all tested):**
1. **Removed ALL built-in sample testimonials & sample gallery photos from the website.** Now the
   site shows ONLY what is in your admin database (admin.php). If the database is empty, the
   testimonials section hides and the gallery shows a "no photos yet" note — it can never fall
   back to old samples again.
2. **Stronger cache control:** every request now adds a cache-buster, uses `no-store`, and the
   pages send no-cache headers. Your testimonial/photo changes now appear on every phone quickly.
3. **Auto re-sync:** the homepage re-checks the database whenever the tab becomes visible, so a
   phone left open also picks up your latest changes.
4. **Your real data is safe:** the testimonial ("Shams…") and photo ("Dr. Abdul Gafur") you added
   in admin are already in your database — they will show on the website after you re-upload.
5. **Clear buttons:** in admin → Content, you now have **Clear All Testimonials** and
   **Clear All Photos** if you ever want to wipe everything.

**To update your live site (safe, ~3 minutes):**
1. Upload the new **`maarc-website.zip`** into your web root (this is the site files). Hard-refresh.
2. Upload the new **`maarc-php-backend.zip`** files over your existing `maarc-php` folder —
   BUT **do not delete your `data` folder** (that's your database with patients/payments).
   Simplest: overwrite `admin.php`, `api.php`, `install.php`, `config.php`, `db.php` only.
3. Open `install.php` once again (it only adds missing bits, never erases).
4. On the phone that showed old content: **clear the browser cache once** (or use a private tab),
   then open the site. After that it will always show fresh data.


---

## 🔄 NEW in this update (v4)

**Fixed:**
1. **Editing a patient no longer fails** ("network error / run install.php") — that was a bug in
   the save function; editing names/phones/emails now saves correctly.
2. **Phone number in name column / mixed-up fields** — fixed. When you tap **→ Patient** on an
   appointment, ALL details are pre-filled correctly (name, phone, email, age, sex, concern,
   home address, home-visit tick) — nothing lands in the wrong field.
3. **Home address** — now saved, shown on the patient card, and shown under home-visit bookings
   in the Appointments list. It auto-fills when converting a booking.

**New:**
4. **Data validation** (same as the website booking form): phone must be 10 digits, email must be
   valid, age up to 3 digits (1–120). Checked both on screen and on the server.
5. **Back button** inside every pop-up (patient, preview, send-both) so on mobile you can go back
   without being logged out.
6. **Home tiles are clickable** — tap "New Appointments" to open Appointments, "Patients In
   Progress" to open Patients, etc.
7. **Delete**: each appointment has a ✕ delete; each patient has Delete; plus **Delete All
   Appointments** and **Delete All Patients**. Every delete asks "Are you sure?" — no reasons.
8. **− Visit** button to undo a logged visit (alongside + Log Visit).
9. **Preview instead of download**: Preview Receipt / Preview Report open the PDF in the browser
   with **Send WhatsApp · Send Email · Download** buttons.
10. **Send Both Files** opens a chooser (WhatsApp or Email); both PDFs are attached together with
    the message template. On the doctor's phone this uses the system share sheet (attach both
    files), on a computer it downloads both and opens the app.
11. **Smart message template**: it now says "your Payment Receipt", "your Clinic Report", or
    "your Clinic Report & Payment Receipt" — depending on what you're sending.
12. **Home-visit tick on the patient form** → the receipt then includes the line
    "Inclusive of home visit charges". When converting a home-visit booking, the tick is
    pre-selected.
13. Appointments you convert to patients are marked **Converted** (shown in the filter).

**To update:** overwrite `admin.php` and `api.php` (keep your `data` folder), open `install.php`
once (adds the home_visit column — your data is untouched).


---

## ✳️ NEW in this update (v5)

1. **Appointment list shows the address** under home-visit bookings (and any booking that has an
   address). Tap **→ Patient** and everything (including the address + home-visit tick) is
   pre-filled.
2. **Every popup now has a ✕ cross at the top-right** to close it (New/Edit Patient, previews,
   Send Both, reports) — on mobile you no longer have to hunt for a back button.
3. **PDF filenames now include the patient name and date** — e.g.
   `MAARC_Receipt_Ramesh_Kumar_2026-08-16.pdf` / `MAARC_Report_Ramesh_Kumar_2026-08-16.pdf`.
4. **Real PDF attachment on WhatsApp / Email:**
   - On your **phone**: tapping Send WhatsApp / Send Email (or Send Both) opens your phone's
     **share sheet with the PDF already attached** — you just choose WhatsApp or Gmail and hit
     send. That is the only way WhatsApp allows attachments (a `wa.me` link can only carry text).
   - On a **computer**: it downloads the PDF and opens WhatsApp/Email with the message pre-filled;
     you attach the PDF from your Downloads (browsers can't inject files into WhatsApp Web).
5. **Open/Closed hours look clean now** — the top bar shows one short line, e.g.
   `Mon – Wed – Sat: 7:00 PM – 10:00 PM · Closed Tue` and a separate `Sunday: 9:00 AM – 1:00 PM`
   (or `Sunday Closed`). No more double "Sunday" or long awkward lines. This works for any mix of
   open/closed days.

**To update:** overwrite `admin.php` and `api.php` (keep your `data` folder), and re-upload the
website files. No need to re-run install.


---

## ✳️ NEW in this update (v6)

1. **Appointments list no longer shows the address** — it only shows "🏠 Home visit" or
   "Clinic". The address appears only when you tap **→ Patient** (pre-filled in the form).
2. **Mobile button alignment fixed** — the action buttons (In Progress / Done / Cancel / Call /
   WhatsApp / → Patient / ✕) now wrap neatly into rows instead of squeezing; no more
   misalignment or page overflow.
3. **Open/Closed hours — one clean short line at the top of the website.** Closed days are
   simply omitted. Examples:
   - Sunday closed → `Mon – Sat: 7:00 PM – 10:00 PM`
   - all days open → `Mon – Sun: 7:00 PM – 10:00 PM`
   - Tuesday closed → `Mon · Wed – Sun: 7:00 PM – 10:00 PM`
   - Sunday open at different time → `Mon – Sat: 7:00 PM – 10:00 PM · Sun: 9:00 AM – 1:00 PM`
   No more double "Sunday", no long two-line list, works on phone and desktop.

**To update:** overwrite `admin.php` and `api.php` (keep your `data` folder), re-upload the
website files, hard-refresh.


---

## ✳️ Hours display — final logic (v7)

- **Closed days are omitted.** Only open days are listed.
- **One time = one line** with the time at the end.
- **Two (or more) different times = each group shows its own time.**
- **All days closed = the top bar just says "Clinic Closed"** — no days, no time.
- If the line is long on a narrow phone, it wraps naturally and the time lands on the
  second line — still clean.

Examples (verified on the live website layout, mobile + desktop):
- Sunday closed → `Mon – Sat: 7:00 PM – 10:00 PM`
- All open, one time → `Mon – Sun: 7:00 PM – 10:00 PM`
- Tuesday + Thursday closed → `Mon · Wed · Fri – Sun: 7:00 PM – 10:00 PM`
- Two times → `Mon – Sat: 7:00 PM – 10:00 PM · Sun: 9:00 AM – 1:00 PM`
- Midweek two times → `Mon – Wed: 10:00 AM – 2:00 PM · Thu – Sat: 7:00 PM – 10:00 PM`
- All closed → `Clinic Closed`

**To update:** overwrite `api.php` (keep your `data` folder), re-upload the website files,
hard-refresh. No need to re-run install.


---

## ✳️ NEW in this update (v8)

1. **Website bookings verified landing in admin.** I booked a test appointment through your
   live website and it appeared instantly in the admin Appointments (status New, source
   "Website"). If a booking you made earlier didn't appear, your phone was showing the **old
   cached website** (which sent bookings to the Google Sheet instead). Fix: **hard-refresh** the
   website once (pull down on phone / Ctrl+F5). After that, every booking goes straight to the
   database and shows in admin.

2. **Preview removed — one-click downloads.** The patient card now has:
   - **Download Receipt** — downloads the Payment Receipt PDF directly
   - **Download Report** — downloads the Clinic Report PDF directly
   - **Send Both Files** — chooser (WhatsApp / Email), both PDFs attached + template
   - **Send WhatsApp** / **Send Email** — sends BOTH files with the message template
   (on a phone this opens the share sheet with both PDFs already attached; on a computer it
   downloads them and opens WhatsApp/Email with the message).
   - File names include the patient name + date, e.g.
     `MAARC_Receipt_Download_Test_2026-08-16.pdf`.

**To update:** overwrite `admin.php` in your `maarc-php` folder (keep `data`). Re-upload the
website files if you haven't already. No need to re-run install.


---

## 📦 ONE FOLDER NOW (merged)

Everything is now in a **single `maarc-site` folder** — no more separate website/backend zips.

```
maarc-site/
├── index.html          ← the website
├── gallery.html
├── condition.html / therapy.html
├── assets/             ← site images, css, js (includes maarc-backend.js)
└── maarc-php/          ← the backend (admin.php, api.php, install.php, data/, uploads/)
```

**How to deploy:** upload the whole `maarc-site` folder into your web root (htdocs/public_html).
Then open `https://your-site/maarc-site/maarc-php/install.php` once → login at
`.../maarc-php/admin.php` with the credentials from your `config.php`. The website auto-connects to the backend.

> If you already have the site files at the web root and just want to update the backend,
> you can still just replace the `maarc-php` folder as before.

**Removed (no longer needed):** `gallery-tool.html`, the old Google-Sheet gallery tool,
`GALLERY-SHEET-SETUP.md`, `HOW-TO-GO-LIVE.md` (Netlify-era), `netlify.toml`, and the
`assets/gallery/` fallback files. The gallery is 100% database-driven now.


---

## 🖥️ IMPORTANT — why install.php / admin.php DOWNLOAD on Vercel & Netlify (and how to host properly)

**The reason:** Vercel and Netlify (free plans) are **static hosts** — they can only serve
HTML/CSS/JS files. They have **no PHP engine**. So when your browser asks for `install.php` or
`admin.php`, the static server can't run it — it just hands you the raw file, which your browser
downloads. That is normal and cannot be "fixed" on Netlify/Vercel; **PHP needs a server that has
PHP installed.**

**Where PHP works (free options):**
- **Your current PHP host** (e.g. `site.je`, or cPanel hosts) — the best place for `maarc-php/`.
- **InfinityFree / other free PHP hosts** — they run PHP, but sometimes have restrictions
  (see troubleshooting below).
- **XAMPP on your own computer** — only for local testing, not for the public site.

**Best setup (what I recommend):**
1. Keep **everything together on one PHP host** (simplest): upload the whole `maarc-site` folder;
   `install.php` and `admin.php` run there normally.
2. **If you want the public site on Netlify/Vercel anyway:** upload ONLY the static part
   (`index.html`, `gallery.html`, `assets/`…) to Netlify, and keep `maarc-php/` on the PHP host.
   The site already knows how to call the PHP API from another domain (CORS is open), so it works.
   Just make sure `assets/js/maarc-backend.js` points to `https://your-php-host/maarc-php/api.php`.

**InfinityFree "malfunction" — likely causes (check these):**
- Did `install.php` run once and show "INSTALLED SUCCESSFULLY"? If not, open it again.
- The `data/` folder must be writable (InfinityFree: set permissions 755/775, or re-upload the
  folder after extracting).
- PHP version must be 7.4+ with SQLite enabled (InfinityFree supports this).
- Some free hosts throttle large sites — keep images compressed (they already are).

---

## 📱 Use the admin like an APP on your phone (PWA) + LIVE appointment notifications

The dashboard is now a **Progressive Web App** — you can "install" it on your phone like a real
app (icon on the home screen, fullscreen, no browser bar):

**Install it:**
- **Android (Chrome):** open `https://your-host/maarc-php/admin.php` → menu (⋮) →
  **"Add to Home screen"** or **"Install app"** → Add. An app icon appears on your home screen.
- **iPhone (Safari):** open the admin → **Share** (box-with-arrow) → **"Add to Home Screen"** →
  Add. (If the option is missing, first tap Share → **Add to Home Screen** — it's there.)
- It opens like an app, remembers your login for a while, and works offline for the shell.

**Live appointment notifications:**
- Tap the **🔔 bell** in the top bar once → allow notifications.
- The dashboard then **checks for new bookings every 45 seconds** and:
  - Shows a **red badge with the number** on the "Appointments" tab,
  - Shows a toast, and if you allowed it, a **phone notification** ("MAARC — New Appointment").
- It also refreshes as soon as you come back to the tab, so new bookings never go unnoticed.

> Honest note: these notifications work while the app is open or in the background on your phone.
> True "push" notifications that arrive even when the app is fully closed need a paid push
> service (or a small extra setup). If you want that later, tell me and I'll wire it up.

---

## 📦 Files in `maarc-php/` related to the app
- `manifest.json` — makes it installable as an app
- `sw.js` — offline app shell + notifications helper
- `icons/icon-192.png`, `icons/icon-512.png` — the app icon (your MAARC yin-yang)

**To update:** upload the new `admin.php`, `manifest.json`, `sw.js` and the `icons/` folder over
your existing `maarc-php/` (keep `data/`). Re-install the app is not needed — just refresh.


---

## 📱 Using the admin as an APP + notifications — the honest full picture

**1) It's a "PWA", not a Play Store app.** When you "Add to Home Screen" (iPhone) or
"Install app" (Android Chrome), you get an **icon on your home screen** that opens the admin
fullscreen — there is **no separate app-store listing and no photo/gallery of an app**. The icon
is your MAARC yin-yang (already included). That's normal for this kind of app.

**2) Why it says "Notification permission denied":** your phone's browser asked "Allow
notifications?" and either you didn't see it, or you (or the browser) chose "Block". Fix:
- iPhone/Safari: open the admin → **aA / lock icon → Website Settings → Notifications → Allow**.
- Android/Chrome: lock icon in the address bar → **Site settings → Notifications → Allow**.
- Then tap the **🔔 Notifications** button again — it turns into **"✅ Notifications On"**.

**3) How the notification actually works (tested):**
- The app checks for **new bookings every 45 seconds** while it's open (or sitting in the
  background).
- A new website booking → the **Appointments tab shows a red badge with the count**, a toast
  pops, and if you allowed notifications a **phone notification** appears ("MAARC — New
  Appointment").
- Verified end-to-end in a browser with permission granted: button shows "✅ Notifications On",
  badge updates to 1, flag enabled.

**4) The honest limit:** this works while the app is open or in the background on your phone.
If you **fully close** the app, the 45-second timer can't run, so no notification arrives until
you reopen it. To get true "push" notifications that arrive even when the app is closed, we
need an extra push service (free options exist — e.g. a small Firebase/OneSignal setup). Say
the word and I'll add it as a separate step; the badge + toast already cover 99% of the daily
use.

**5) "Can I make an app that shows when a booking is created?" — YES:**
- Install the admin as an app (step above).
- Patients book on your website → the booking goes to your database → the app's Appointments
  tab shows it (with badge + notification).
- You open the app, tap the booking → **→ Patient** → everything pre-filled → you're done.
  That's the whole loop — website → database → app.

---

## 🔧 Latest fixes (v10)
- Removed the weird "uxuww" button (it was a mis-encoded bell emoji — now a proper 🔔).
- Removed the red "Closed" pill from the admin header (it belongs on the public site only).
- **No sideways scroll on mobile** — the admin now scrolls only top-to-bottom.
- **Gold tab underline aligns perfectly** on mobile (full button width, no offset).
- **Logout & buttons are close and visible** on mobile (compact header).
- Text overflow fixed across panels (word-wrap everywhere).
- Notification permission now shows helpful guidance + turns into "✅ Notifications On".
