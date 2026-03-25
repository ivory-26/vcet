# Comprehensive Backend Implementation PRD

## 1. Overview
The backend is a Laravel-based RESTful API serving as the data foundation for the VCET frontend applications (e.g., React admin panel and student-facing portal). It provides authentication functionality and robust Content Management System (CMS) capabilities across 11 distinct feature modules. The backend primarily serves JSON data and handles file/image delivery directly through dedicated API endpoints.

## 2. Authentication & Authorization
The system provides a secure authentication layer, primarily tailored for admin users to manage the platform's content.
- **Session Management:** Uses cookie-based sessions (implied by Sanctum/CSRF architecture) for secure web frontend communication.
- **Endpoints:** 
  - `GET /auth/csrf-token` - Retrieves CSRF token for secure requests.
  - `POST /auth/login` - Authenticates admin credentials.
  - `POST /auth/logout` - Terminates the current session.
  - `GET /auth/me` - Retrieves the currently authenticated admin user profile.
- **Database features:** The `users` table includes roles and two-factor authentication columns.

## 3. Core CMS Modules

The backend implements CRUD operations and specialized features for the following modules. All admin management routes are protected by the `web` and `auth` middleware.

### 3.1. Admission Enquiries
Handles prospective student leads and questions.
- **Public:** Submits new admission enquiries (`POST /enquiries`).
- **Admin:** Views the list of all received enquiries (`GET /enquiries`).

### 3.2. Notices
Manages formal announcements, circulars, and official PDF documents.
- **Public:** 
  - View paginated active notices (`GET /notices`).
  - Download or view associated PDF files (`GET /notices/{notice}/pdf`).
- **Admin:** 
  - Full CRUD operations.
  - specialized actions to activate/deactivate a notice.
  - Schedule deactivation (`PATCH /notices/{notice}/deactivates-at`).
  - Soft-delete and restore capabilities.
  - PDF Preview (`GET /notices/{notice}/pdf-preview`).

### 3.3. Events
Manages upcoming and past college events, conferences, and seminars.
- **Public:** 
  - View active events (`GET /events`).
  - Access event thumbnail/images (`GET /events/{event}/image`).
  - Access related attachments (`GET /events/{event}/attachment`).
- **Admin:** 
  - Full CRUD operations except index (handled by `all`).
  - View all events including expired/inactive (`GET /events/all`).
  - Image and attachment preview endpoints.
  - Supports external links, database-stored files, and expiry dates.

### 3.4. Placements
Manages records of individual student placements.
- **Public:** View list of placements (`GET /placements`).
- **Admin:** 
  - Full CRUD operations.
  - View all placement records (`GET /placements/all`).

### 3.5. Placement Year Stats
Manages aggregate placement statistics per year (used for charts/graphs on the frontend).
- **Public:** View statistical data (`GET /placement-year-stats`).
- **Admin:** Full CRUD operations ensuring unique data per academic/calendar year.

### 3.6. Hero Slides
Manages the dynamic image carousel/hero section on the main website.
- **Public:** 
  - View active slides (`GET /hero-slides`).
  - Fetch specific slide data (`GET /hero-slides/{heroSlide}`).
  - Serve image payload (`GET /hero-slides/{id}/image`).
- **Admin:** Full CRUD operations.

### 3.7. Galleries
Manages image galleries showcasing campus life and infrastructure.
- **Public:** 
  - View gallery albums (`GET /galleries`).
  - Fetch specific gallery data (`GET /galleries/{gallery}`).
  - Serve image payload (`GET /galleries/{id}/image`).
- **Admin:** Full CRUD operations.

### 3.8. Testimonials
Manages student, alumni, or recruiter feedback.
- **Public:** 
  - View testimonials (`GET /testimonials`).
  - Fetch specific testimonial (`GET /testimonials/{testimonial}`).
  - Serve associated avatar/image (`GET /testimonials/{id}/image`).
- **Admin:** Full CRUD operations.

### 3.9. News Tickers
Manages short, scrolling text updates for urgent or brief announcements.
- **Public:** View active tickers (`GET /news-ticker`).
- **Admin:** Full CRUD operations. View all tickers (`GET /news-ticker/all`).

### 3.10. Achievements
Manages notable accomplishments by the institution, students, or faculty.
- **Public:** View achievements (`GET /achievements`).
- **Admin:** Full CRUD operations. View all achievements (`GET /achievements/all`).

## 4. Technical Architecture Notes
- **Routing:** Public 'read' routes are separated from Admin 'management' routes within the `api.php` file.
- **File Serving:** Instead of exposing public URLs to storage directly, the application generally uses dedicated API endpoints (e.g., `/events/{id}/image`, `/notices/{id}/pdf`) to stream or serve files securely and dynamically.
- **Soft Deletes:** Features like Notices support restoring records, indicating the use of `SoftDeletes` in the models.
- **Database Design:** Extensive use of migrations detailing schema creation and column modifications (e.g., making notice bodies nullable, adding external links to events).
