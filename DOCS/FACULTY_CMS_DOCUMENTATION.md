# VCET Backend — Comprehensive API & Feature Documentation

> **Version:** 2.0 (Phase 2 — Faculty CMS + Department Integration)  
> **Last Updated:** March 26, 2026  
> **Stack:** Laravel 11 · MySQL (JSON columns) · Sanctum Auth · React 18 (TypeScript)

---

## Table of Contents

1. [Architecture Overview](#1-architecture-overview)
2. [Authentication System](#2-authentication-system)
3. [Faculty Module](#3-faculty-module)
4. [Department Module](#4-department-module)
5. [Notices Module](#5-notices-module)
6. [Events Module](#6-events-module)
7. [Placements Module](#7-placements-module)
8. [Hero Slides Module](#8-hero-slides-module)
9. [Galleries Module](#9-galleries-module)
10. [Testimonials Module](#10-testimonials-module)
11. [News Ticker Module](#11-news-ticker-module)
12. [Achievements Module](#12-achievements-module)
13. [Admission Enquiries Module](#13-admission-enquiries-module)
14. [Placement Year Stats Module](#14-placement-year-stats-module)
15. [Database Schema Reference](#15-database-schema-reference)
16. [Bug Fixes & Patches Applied](#16-bug-fixes--patches-applied)
17. [Deployment Notes (Bluehost / MySQL)](#17-deployment-notes-bluehost--mysql)

---

## 1. Architecture Overview

### Backend Stack
- **Framework:** Laravel 11 (PHP 8.2+)
- **Database:** MySQL 8.0 with native JSON column support
- **Authentication:** Laravel Sanctum (cookie-based SPA authentication)
- **Storage:** Local disk (`storage/app/public/`) with symbolic links for public access
- **API Prefix:** All routes are prefixed with `/api/`

### Data Design Philosophy
The Faculty module uses **deeply nested JSON columns** instead of traditional relational normalization. This approach allows:
- Flexible UI updates without requiring database migrations
- Direct 1:1 mapping between the React frontend payload and the database row
- Simplified CRUD operations (single row = single faculty member's entire profile)

### Frontend Stack
- **Framework:** React 18 with TypeScript
- **Routing:** React Router v6
- **API Communication:** Axios with `FormData` for multipart uploads
- **Admin Panel:** Custom CMS dashboard at `/admin/*`

---

## 2. Authentication System

**Controller:** `AdminAuthenticatedSessionController`  
**Middleware:** `web` (cookie/session) + `auth` (Sanctum guard)

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/auth/csrf-token` | No | Fetch the CSRF token for SPA cookie-based auth |
| `POST` | `/api/auth/login` | No | Admin login with email + password |
| `GET` | `/api/auth/me` | Yes | Get the currently authenticated admin user |
| `POST` | `/api/auth/logout` | Yes | Destroy the admin session |

### Authentication Flow
1. Frontend calls `GET /api/auth/csrf-token` to initialize the CSRF cookie
2. Frontend sends `POST /api/auth/login` with `{ email, password }`
3. On success, Sanctum sets a session cookie
4. All subsequent admin requests include the session cookie automatically
5. Protected routes use `middleware(['web', 'auth'])` to validate the session

---

## 3. Faculty Module

**Controller:** `FacultyController`  
**Model:** `Faculty` (`app/Models/Faculty.php`)  
**Migration:** `2026_03_25_133740_create_faculty_table.php`  
**Slug Migration:** `2026_03_26_133832_add_slug_to_faculty_table.php`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/faculty` | No | List all **active** faculty (filtered by `basicInfo->isActive`) |
| `GET` | `/api/faculty/{id_or_slug}` | No | Get a single faculty record by numeric ID or SEO slug |
| `GET` | `/api/faculty/all` | Yes | List **all** faculty (active + inactive) for admin dashboard |
| `POST` | `/api/faculty` | Yes | Create a new faculty member |
| `PUT/PATCH` | `/api/faculty/{faculty}` | Yes | Update an existing faculty member |
| `DELETE` | `/api/faculty/{faculty}` | Yes | Permanently delete a faculty member |

### Controller Functions

#### `index()` — Public Faculty Listing
- Queries `Faculty::where('basicInfo->isActive', true)` using MySQL JSON path syntax
- Returns only faculty members marked as active in their `basicInfo` JSON field

#### `all()` — Admin Faculty Listing
- Returns `Faculty::all()` without any filters
- Used by the admin dashboard to manage all faculty members

#### `show($identifier)` — Single Faculty Lookup (ID or Slug)
- Accepts either a numeric ID (`/faculty/1`) or an SEO-friendly slug (`/faculty/dr-yogesh-pingle`)
- Uses `Faculty::where('id', $identifier)->orWhere('slug', $identifier)->firstOrFail()`
- Returns a 404 JSON response if no match is found

#### `store(Request $request)` — Create Faculty
- Accepts `multipart/form-data` payloads
- Calls `decodeJsonFields()` to parse stringified JSON fields back into arrays
- Validates the `basicInfo` field as required; all other sections are nullable
- If `profileImage` file is attached, stores it using the **original filename** via `storeAs()`
- The storage path is `storage/app/public/faculty_images/`
- The `Faculty` model's `saving` event automatically generates a unique SEO slug

#### `update(Request $request, Faculty $faculty)` — Update Faculty
- Same `multipart/form-data` handling as `store()`
- If a new profile image is uploaded, the old image is **deleted from disk** before storing the new one
- The slug is automatically regenerated if the `fullName` changes

#### `destroy(Faculty $faculty)` — Delete Faculty
- Deletes the profile image from disk (if exists) before destroying the database record
- Returns a success message with HTTP 200

#### `decodeJsonFields(Request $request)` — Internal Helper
- Iterates over known JSON fields: `basicInfo`, `qualifications`, `experience`, `academic`, `publications`, `rolesAndAwards`, `onlineLinks`, `memberships`
- If any field is a string (because `FormData` stringifies objects), it runs `json_decode()` and merges the result back into the request

### Model Features (`Faculty.php`)

#### JSON Casting
```php
protected $casts = [
    'basicInfo'      => 'array',
    'qualifications' => 'array',
    'experience'     => 'array',
    'academic'       => 'array',
    'publications'   => 'array',
    'rolesAndAwards' => 'array',
    'onlineLinks'    => 'array',
    'memberships'    => 'array',
];
```

#### Auto-Slug Generation
On every `saving` event, the model extracts `basicInfo.fullName`, converts it to a URL-safe slug using `Str::slug()`, and ensures uniqueness by appending a counter if needed.

#### Profile Image Accessor
The `getProfileImageAttribute()` accessor dynamically generates a full public URL from the stored relative path:
```php
// Input:  faculty_images/Dr-Yogesh-Pingle.jpg
// Output: { url: "http://localhost:8000/storage/faculty_images/Dr-Yogesh-Pingle.jpg" }
```

### Faculty JSON Payload Structure

```json
{
  "id": 1,
  "slug": "dr-yogesh-pingle",
  "basicInfo": {
    "fullName": "Dr. Yogesh Pingle",
    "designation": "Professor & HOD",
    "department": "Computer Science & Engineering (Data Science)",
    "email": "yogesh.pingle@vcet.edu.in",
    "dob": "1975-07-07",
    "joinDate": "2007-07-07",
    "isActive": true
  },
  "profileImage": {
    "url": "http://localhost:8000/storage/faculty_images/Dr-Yogesh-Pingle.jpg"
  },
  "qualifications": {
    "degrees": ["Ph.D. in Computer Science", "M.E. in Computer Engineering"],
    "specialization": "Machine Learning & Data Science"
  },
  "experience": {
    "teachingYears": 18,
    "industryYears": 3,
    "totalPapers": 25,
    "totalBooks": 2
  },
  "academic": {
    "pgProjects": "Supervised 15+ M.E. dissertations",
    "researchDomains": ["Machine Learning", "Data Mining", "Cloud Computing"],
    "consultancyProjects": ["Industry 4.0 Analytics for ABC Corp"]
  },
  "publications": {
    "books": [{ "title": "Data Science Fundamentals", "publisher": "Springer", "year": "2023" }],
    "patents": [{ "title": "ML-based Anomaly Detection", "number": "IN202100012345", "status": "Granted" }],
    "researchPapers": [{ "title": "Deep Learning Approaches", "journal": "IEEE Access", "year": "2024" }]
  },
  "rolesAndAwards": {
    "roles": ["HOD - CS&DS", "NBA Coordinator"],
    "awards": ["Best Teacher Award 2022"]
  },
  "onlineLinks": {
    "website": "https://yogeshpingle.com",
    "youtube": "",
    "github": "https://github.com/ypingle"
  },
  "memberships": {
    "organizations": ["IEEE", "CSI", "ISTE"]
  }
}
```

---

## 4. Department Module

**Controller:** `DepartmentController`  
**Model:** `Department` (`app/Models/Department.php`)  
**Migration:** `2026_03_25_131655_create_departments_table.php`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/departments` | No | List all active departments |
| `GET` | `/api/departments/{department}` | No | Get a single department by ID |
| `GET` | `/api/departments/slug/{slug}` | No | Get a single department by URL slug |
| `GET` | `/api/departments/all` | Yes | List all departments (admin) |
| `POST` | `/api/departments` | Yes | Create a new department |
| `PUT/PATCH` | `/api/departments/{department}` | Yes | Update a department |
| `DELETE` | `/api/departments/{department}` | Yes | Delete a department |

### Controller Functions
- `index()` — Returns active departments ordered by name
- `all()` — Returns all departments for the admin dashboard
- `show(Department $department)` — Returns a single department by ID
- `showBySlug($slug)` — Returns a single department matching the given URL slug
- `store(Request $request)` — Creates a new department with validation
- `update(Request $request, Department $department)` — Updates department fields
- `destroy(Department $department)` — Deletes a department record

---

## 5. Notices Module

**Controller:** `NoticeController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/notices` | No | List active notices (public) |
| `GET` | `/api/notices/{notice}/pdf` | No | Download/view a notice PDF |
| `GET` | `/api/notices/all` | Yes | List all notices (admin) |
| `GET` | `/api/notices/{notice}/pdf-preview` | Yes | Preview PDF before publishing |
| `POST` | `/api/notices` | Yes | Create a new notice |
| `PATCH` | `/api/notices/{notice}` | Yes | Update a notice |
| `PATCH` | `/api/notices/{notice}/activate` | Yes | Activate a notice |
| `PATCH` | `/api/notices/{notice}/deactivate` | Yes | Deactivate a notice |
| `PATCH` | `/api/notices/{notice}/deactivates-at` | Yes | Set auto-deactivation date |
| `DELETE` | `/api/notices/{notice}` | Yes | Soft delete a notice |
| `POST` | `/api/notices/{id}/restore` | Yes | Restore a soft-deleted notice |

---

## 6. Events Module

**Controller:** `EventController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/events` | No | List active events (public) |
| `GET` | `/api/events/{event}/image` | No | Serve event image |
| `GET` | `/api/events/{event}/attachment` | No | Download event attachment |
| `GET` | `/api/events/all` | Yes | List all events (admin) |
| `GET` | `/api/events/{event}/image-preview` | Yes | Preview event image |
| `GET` | `/api/events/{event}/attachment-preview` | Yes | Preview event attachment |
| `POST` | `/api/events` | Yes | Create a new event |
| `PUT/PATCH` | `/api/events/{event}` | Yes | Update an event |
| `DELETE` | `/api/events/{event}` | Yes | Delete an event |

---

## 7. Placements Module

**Controller:** `PlacementController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/placements` | No | List active placements (public) |
| `GET` | `/api/placements/all` | Yes | List all placements (admin) |
| `POST` | `/api/placements` | Yes | Create a new placement |
| `PUT/PATCH` | `/api/placements/{placement}` | Yes | Update a placement |
| `DELETE` | `/api/placements/{placement}` | Yes | Delete a placement |

---

## 8. Hero Slides Module

**Controller:** `HeroSlideController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/hero-slides` | No | List all hero slides (public) |
| `GET` | `/api/hero-slides/{heroSlide}` | No | Get a single hero slide |
| `GET` | `/api/hero-slides/{id}/image` | No | Serve the hero slide image |
| `POST` | `/api/hero-slides` | Yes | Create a new hero slide |
| `POST/PUT/PATCH` | `/api/hero-slides/{heroSlide}` | Yes | Update a hero slide |
| `DELETE` | `/api/hero-slides/{heroSlide}` | Yes | Delete a hero slide |

---

## 9. Galleries Module

**Controller:** `GalleryController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/galleries` | No | List all galleries (public) |
| `GET` | `/api/galleries/{gallery}` | No | Get a single gallery |
| `GET` | `/api/galleries/{id}/image` | No | Serve gallery image |
| `POST` | `/api/galleries` | Yes | Create a new gallery entry |
| `POST/PUT/PATCH` | `/api/galleries/{gallery}` | Yes | Update a gallery |
| `DELETE` | `/api/galleries/{gallery}` | Yes | Delete a gallery |

---

## 10. Testimonials Module

**Controller:** `TestimonialController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/testimonials` | No | List all testimonials (public) |
| `GET` | `/api/testimonials/{testimonial}` | No | Get a single testimonial |
| `GET` | `/api/testimonials/{id}/image` | No | Serve testimonial image |
| `POST` | `/api/testimonials` | Yes | Create a testimonial |
| `POST/PUT/PATCH` | `/api/testimonials/{testimonial}` | Yes | Update a testimonial |
| `DELETE` | `/api/testimonials/{testimonial}` | Yes | Delete a testimonial |

---

## 11. News Ticker Module

**Controller:** `NewsTickerController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/news-ticker` | No | List active ticker items (public) |
| `GET` | `/api/news-ticker/all` | Yes | List all ticker items (admin) |
| `GET` | `/api/news-ticker/{newsTicker}` | Yes | Get a single ticker item |
| `POST` | `/api/news-ticker` | Yes | Create a ticker item |
| `POST/PUT/PATCH` | `/api/news-ticker/{newsTicker}` | Yes | Update a ticker item |
| `DELETE` | `/api/news-ticker/{newsTicker}` | Yes | Delete a ticker item |

---

## 12. Achievements Module

**Controller:** `AchievementController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/achievements` | No | List achievements (public) |
| `GET` | `/api/achievements/all` | Yes | List all achievements (admin) |
| `GET` | `/api/achievements/{achievement}` | Yes | Get a single achievement |
| `POST` | `/api/achievements` | Yes | Create an achievement |
| `POST/PUT/PATCH` | `/api/achievements/{achievement}` | Yes | Update an achievement |
| `DELETE` | `/api/achievements/{achievement}` | Yes | Delete an achievement |

---

## 13. Admission Enquiries Module

**Controller:** `AdmissionEnquiryController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `POST` | `/api/enquiries` | No | Submit a new admission enquiry (public form) |
| `GET` | `/api/enquiries` | Yes | List all submitted enquiries (admin) |

---

## 14. Placement Year Stats Module

**Controller:** `PlacementYearStatController`

### API Endpoints

| Method | Endpoint | Auth Required | Description |
|:-------|:---------|:-------------|:------------|
| `GET` | `/api/placement-year-stats` | No | Get yearly placement statistics (homepage chart) |
| `POST` | `/api/placement-year-stats` | Yes | Create a new year stat entry |
| `PATCH` | `/api/placement-year-stats/{stat}` | Yes | Update a stat entry |
| `DELETE` | `/api/placement-year-stats/{stat}` | Yes | Delete a stat entry |

---

## 15. Database Schema Reference

### `faculty` Table
| Column | Type | Description |
|:-------|:-----|:------------|
| `id` | `BIGINT (PK, AI)` | Primary key |
| `slug` | `VARCHAR (UNIQUE)` | Auto-generated SEO-friendly URL slug |
| `profile_image` | `VARCHAR (NULL)` | Relative path to uploaded profile image |
| `basicInfo` | `JSON` | Name, designation, department, email, DOB, join date, active status |
| `qualifications` | `JSON` | Degrees array, specialization string |
| `experience` | `JSON` | Teaching years, industry years, total papers, total books |
| `academic` | `JSON` | PG projects, research domains, consultancy projects |
| `publications` | `JSON` | Books, patents, research papers (each as arrays of objects) |
| `rolesAndAwards` | `JSON` | Roles and awards (arrays of strings) |
| `onlineLinks` | `JSON` | Website, YouTube, GitHub URLs |
| `memberships` | `JSON` | Organizations array |
| `is_active` | `BOOLEAN` | Default `true` |
| `created_at` | `TIMESTAMP` | Auto-managed by Laravel |
| `updated_at` | `TIMESTAMP` | Auto-managed by Laravel |

### `departments` Table
| Column | Type | Description |
|:-------|:-----|:------------|
| `id` | `BIGINT (PK, AI)` | Primary key |
| `name` | `VARCHAR` | Department name |
| `slug` | `VARCHAR (UNIQUE)` | URL-friendly identifier |
| `description` | `TEXT (NULL)` | Department description |
| `hod_name` | `VARCHAR (NULL)` | Head of Department name |
| `is_active` | `BOOLEAN` | Default `true` |
| `created_at` | `TIMESTAMP` | Auto-managed |
| `updated_at` | `TIMESTAMP` | Auto-managed |

---

## 16. Bug Fixes & Patches Applied

### Bug 1: Undefined Property Infinite Recursion
- **File:** `app/Models/Faculty.php`
- **Issue:** `getProfileImageAttribute()` accessed `$this->profile_image`, which triggered itself recursively
- **Fix:** Changed to `$this->attributes['profile_image']` to read the raw database value

### Bug 2: React White Screen on Empty JSON Arrays
- **File:** `pages/FacultyProfile.tsx`
- **Issue:** Calling `.map()` on `null` or `undefined` nested properties crashed the entire React app
- **Fix:** Added optional chaining (`?.`) and fallback empty arrays (`|| []`) for all nested iterations

### Bug 3: Faculty Links Resolving to `/faculty/undefined`
- **File:** `components/DepartmentFacultySection.tsx`
- **Issue:** Legacy MongoDB `f._id` property was used instead of MySQL `f.id`
- **Fix:** Replaced `f._id` with `f.slug || f.id` to use SEO-friendly slugs

### Bug 4: CSS Reset Breaking Global Navigation
- **File:** `pages/FacultyProfile.tsx`
- **Issue:** `.faculty-profile-root * { margin: 0; padding: 0 }` overrode the `PageLayout` navbar styles
- **Fix:** Moved `<PageLayout>` outside the `.faculty-profile-root` wrapper so it is not affected by the reset

### Bug 5: Faculty API Client Using JSON Instead of FormData
- **File:** `admin/api/faculty.ts`
- **Issue:** Could not upload profile images because the API client sent `Content-Type: application/json`
- **Fix:** Switched to `FormData` payloads with `JSON.stringify()` for nested object fields

---

## 17. Deployment Notes (Bluehost / MySQL)

### Prerequisites
- PHP 8.2+ with extensions: `pdo_mysql`, `mbstring`, `openssl`, `json`, `fileinfo`
- MySQL 8.0+ (supports native JSON columns)
- Composer 2.x
- Node.js 18+ (for frontend build only)

### Deployment Steps

1. **Upload the Laravel project** to your Bluehost hosting directory
2. **Configure `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```
3. **Install dependencies:**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```
4. **Run migrations:**
   ```bash
   php artisan migrate
   ```
5. **Create storage symlink:**
   ```bash
   php artisan storage:link
   ```
6. **Generate application key:**
   ```bash
   php artisan key:generate
   ```
7. **Build frontend:**
   ```bash
   cd ../vcet.edu.in
   npm install
   npm run build
   ```

### MySQL Compatibility
All JSON columns used in this project are fully supported by MySQL 5.7.8+ and MySQL 8.0. The `JSON` data type provides:
- Native JSON validation on insert/update
- Indexed JSON path queries (e.g., `WHERE basicInfo->isActive = true`)
- Efficient storage and retrieval

---

*Document generated on March 26, 2026 — VCET Developer Team*
