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
