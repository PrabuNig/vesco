# VESCO Robotic Welding Institute – Demo Website (PHP + MySQL / XAMPP)

> Phase 5 (Dec 2026): rebranded to the client, VESCO, using its brochure and company profile. All content is in `database/vesco.sql` (database `vesco`).

## Phase 1 – Analysis ✅ DONE

### Reference 1: humanweld.com (primary, the client)
- **Business:** Human Weld Skill Development Testing Engineering Works, Visakhapatnam (est. 2012).
  Welding / fabrication / electrical / site-trade training institute, plus weld skill testing & engineering works.
- **Navigation:** Home · About · Courses · Skill Testing · Services · Facilities · Placements · Gallery · Blog · Admissions · Contact, plus an "Enroll Now" button.
- **Homepage flow:** Hero (6 USP bullets, Enroll / Brochure / Contact CTAs) → stats bar → about + mission/vision →
  Why Choose Us (6 cards) → Training Programs (4 categories) → 7-step training process →
  Industries served → testimonials → FAQ accordion → CTA → 4-column footer.
- **Content:** 22 courses in 4 categories (Welding 10, Fabrication 7, Electrical 2, Site Trades 3), 12 services,
  a 4-step skill-testing process.
- **Features:** admission form (course + batch), contact form, WhatsApp click-to-chat, tel links, FAQ.
- **Gaps found:** the site is static (no admin panel). "Download Brochure" has no PDF behind it. Figures conflict (15+ vs 22+ courses).
  There is no map, the gallery and blog are thin, and no course fees are shown.

### Reference 2: andt.co.in (feature reference)
- NDT inspection & training institute, multi-branch.
- **Features worth borrowing:** admin-managed (DB-driven) courses, services and testimonials; testimonials with photos;
  course packages with price / offer price; a booking form with branch, month and batch; blog/news; branch contact cards.
- **Avoid:** cluttered mega-menus, template leftovers and typos, and an over-long booking form.

### Decisions for the demo
| Area | Decision |
|---|---|
| Stack | Plain PHP 8 + PDO + MySQL (XAMPP). No framework, runs straight from `htdocs`. |
| Content | Every listing is DB-driven and editable from an admin panel. |
| Design | Industrial look: navy `#0b1f3a`, weld-orange `#f26b1d`, steel grey. Barlow font. Responsive. |
| Fixes vs live site | Working brochure download, a single source of truth for stats, a map embed, optional fees, real gallery and blog. |

## Phase 2 – Planning ✅ DONE

### Sitemap
```
/                     Home
/about.php            About, mission, vision, values
/courses.php          All courses, filter by category
/course.php?slug=     Course detail + enquiry
/testing.php          Skill testing & certification + booking form
/services.php         Services
/facilities.php       Facilities
/placements.php       Placements, industries, recruiters
/gallery.php          Gallery with category filter
/blog.php, post.php   Blog
/admissions.php       Admission form
/contact.php          Contact form, map, details
/privacy.php, terms.php
/admin/               Admin panel
```

### Database (`database/vesco.sql`, database `vesco`)
`admins, settings, course_categories, courses, services, testimonials, gallery, posts, faqs, enquiries, admissions`

### Admin panel
Login · Dashboard (counts + latest leads) · Admissions & Enquiries (view, change status, CSV export) ·
CRUD for Courses, Categories, Services, Testimonials, FAQs, Blog posts, Gallery (with image upload) · Site settings.

### Security
PDO prepared statements, CSRF tokens on every form, output escaping, `password_hash`, a session-based admin with
ID regeneration, an upload whitelist (jpg/png/webp/pdf, MIME-checked, random names), and a honeypot anti-spam field.

## Phase 3 – Development
| # | Module | Status |
|---|---|---|
| 3.1 | Core: config, DB, helpers, layout (header/footer), CSS/JS | ✅ |
| 3.2 | Database schema + seed data (22 courses, services, FAQs, testimonials, posts) | ✅ |
| 3.3 | Public pages (15) | ✅ |
| 3.4 | Forms: admission, contact, testing booking, course enquiry → DB | ✅ |
| 3.5 | Admin panel: auth, dashboard, leads, generic CRUD, gallery upload, settings | ✅ |
| 3.6 | Testing (PHP lint, page smoke test) | ✅ |

## Phase 4 – Delivery
See `README.md` for XAMPP install steps. Admin username: `admin`; the password is set in the admin panel (not stored in plain text anywhere).
