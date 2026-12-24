# VESCO Robotic Welding Institute – Demo Website (PHP + MySQL)

Demo website for VESCO Robotic Welding Institute of Technology, Visakhapatnam. The layout is modelled on
humanweld.com, admin features are borrowed from andt.co.in, and the content comes from the client's brochure
and company profile. Analysis and phase plan: see `PLAN.md`. The folder and the database are both named `vesco`.

**Database:** `database/vesco.sql` is the complete database: schema plus all client content (settings, courses,
services, gallery, blog, FAQs) and the admin login. The lead tables (admissions, enquiries) are created empty.
Importing it again replaces every table, so export your data first on a site that is in use.

## Setup on XAMPP (Windows / macOS / Linux)
1. Copy the `vesco` folder into XAMPP's `htdocs`:
   - Windows: `C:\xampp\htdocs\vesco`
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/vesco`
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin → **Import** → choose `database/vesco.sql` → **Go**.
   This creates the `vesco` database with all the content.
4. Open the site: http://localhost/vesco/
5. Admin panel: http://localhost/vesco/admin/
   **Username:** `admin`. The password is the one set in *Admin → Change Password* when `vesco.sql` was exported
   (it is stored only as a hash, so ask the site owner for it). Change it after the first login.

On macOS, make `uploads/` writable by Apache: `chmod -R 777 uploads` (demo only).

## Configuration (.env)
Settings live in a `.env` file in the project root (it ships with XAMPP defaults).
For a new server, copy the template and edit it:
```
cp .env.example .env
```
| Key | Meaning |
|---|---|
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL connection (XAMPP: `root`, empty password) |
| `APP_DEBUG` | `true` shows PHP errors; set `false` on a live server |
| `CLEAN_URLS` | `true` gives links without `.php` (e.g. `/courses/6g-welding`); needs Apache mod_rewrite. Set `false` if pages give 404 |
| `SITE_URL` | Public address for sitemap/robots, e.g. `https://www.vescondt.com`. Empty = taken from the request |
| `ALLOW_INDEXING` | `false` tells search engines not to index the site (use on demo/staging) |
| `APP_TIMEZONE` | PHP timezone (default `Asia/Kolkata`) |
| `BASE_URL` | Leave empty to detect automatically; e.g. `/vesco/` or `/` if links break |

`.env` is blocked from the web by `.htaccess` and listed in `.gitignore`, so it is never served or committed.
Real server environment variables override values in `.env`.

## Clean URLs
| Clean URL | Served by |
|---|---|
| `/about`, `/contact`, `/blog` … | `about.php`, `contact.php`, `blog.php` … |
| `/courses/6g-welding` | `course.php?slug=6g-welding` |
| `/courses/category/welding` | `courses.php?cat=welding` |
| `/blog/tig-vs-mig-vs-arc` | `post.php?slug=tig-vs-mig-vs-arc` |
| `/admin/`, `/admin/leads` … | `admin/index.php`, `admin/leads.php` … |

Old `.php` links are permanently redirected (301) to the clean form.
Any address that does not exist shows the branded `404.php` page with a real 404 status; unknown courses,
categories and blog posts use the same page with their own message. Rules are in `.htaccess`;
in PHP code, keep linking with `url('page.php?...')`: `url()` produces the clean form.

## SEO: sitemap.xml and robots.txt
- `/sitemap.xml` (from `sitemap.php`) lists all public pages, course categories, active courses and published blog posts,
  built from the database, so new content appears automatically.
- `/robots.txt` (from `robots.php`) blocks the admin and internal folders and points to the sitemap.
  With `ALLOW_INDEXING=false` it blocks everything.
- Search engines only read `robots.txt` at the root of a domain (`https://www.vescondt.com/robots.txt`), so install
  the site at the domain root and set `SITE_URL`. Then submit `https://www.vescondt.com/sitemap.xml` in Google Search Console.

## Features
**Website (15 pages):** Home, About, Courses (category filter), Course detail (syllabus, fee, enquiry, WhatsApp),
Skill Testing (book a test slot), Services, Facilities, Placements, Gallery (filter + lightbox),
Blog + articles, Admissions form, Contact (form + Google Map), Privacy, Terms.
Responsive layout, sticky header, floating WhatsApp and Call buttons, animated counters.

**Admin panel:**
- Dashboard: new leads, monthly leads, most-requested courses
- Admissions & Enquiries: search, filter by status, follow-up notes, one-click call/WhatsApp, CSV export
- Content management: Courses, Categories, Services, Testimonials, Gallery (photo upload), Blog posts, FAQs
- Site settings: contact details, social links, stats, about text, brochure PDF upload
- Change password

**Security:** PDO prepared statements, CSRF tokens, output escaping, bcrypt passwords, a login attempt limit,
MIME-checked uploads, no script execution in `/uploads`, and a honeypot anti-spam field.

## Folder structure
```
vesco/
├── index.php, about.php, courses.php, course.php, ...   public pages
├── includes/      config, helpers, header/footer, reusable partials
├── assets/        css, js, svg images
├── admin/         admin panel (crud.php drives all content screens)
├── uploads/       uploaded images and brochure
└── database/      vesco.sql
```

## Adding a new content type in the admin panel
Add a table to `database/vesco.sql`, then add one entry to the `$schema` array in `admin/crud.php`
(fields, list columns, sort order) and a menu link in `admin/_top.php`. The list, add, edit and delete screens are generated.

## Before going live
- Replace the placeholder images: upload course, gallery and testimonial photos from the admin panel.
- Upload the brochure PDF in Site Settings.
- Replace the demo Privacy and Terms text with the client's approved wording.
- Change the admin password and set `APP_DEBUG=false` in `.env`.
- The logos in `assets/img/brand/` were extracted from the company-profile PDF (about 180 px). Ask VESCO for the
  original high-resolution logo files (SVG or large PNG) and replace them with the same file names.
- Confirm with VESCO: the WhatsApp number, working hours, welding / fitter / electrician fees (not readable
  in the brochure scan), the QA/QC duration (brochure says both 7 and 10 days), and the electrician syllabus.
- Add real trainee testimonials in Admin → Testimonials (the demo ones are hidden) and social media links in Settings.
# vesco
