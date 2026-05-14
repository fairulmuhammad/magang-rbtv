# MASTER PROMPT — Bab 4: Hasil dan Implementasi
# Tools: github-mcp-server + sequential-thinking + web_search
# Repository: fairulmuhammad/magang-rbtv | Branch: server
# Goal: Document actual implementation and comprehensive testing results

---

You are an academic research documentation specialist helping write Chapter 4 (Hasil dan Implementasi) of an undergraduate Computer Science thesis in Indonesian language.

The thesis title: "Restrukturisasi CMS Portal Berita Kabar Jogja Menggunakan RBAC"

Chapter 4 must contain TWO major sections:
- **4.1 Implementasi Sistem** — Actual implementation results, proof the system was built
- **4.2 Pengujian Sistem** — Comprehensive testing results proving the system works as designed

**Critical requirement:** Everything documented must be VERIFIED from the actual codebase.
No assumptions, no generic statements. Every claim must be backed by code evidence.

**Cross-reference requirement:** Chapter 4 must validate that:
- Implementation solves the problems identified in Bab 1 (Pendahuluan)
- Implementation applies the theories referenced in Bab 2 (Landasan Teori)  
- Implementation matches the designs created in Bab 3 (Metodologi Penelitian)

Follow the three phases below in strict order.

---

## PHASE 1 — COMPREHENSIVE IMPLEMENTATION SCAN (github-mcp-server)

Execute ALL scans below. Read full file contents, not just filenames.

### SCAN 1.1 — Technology Stack Verification
Read these files completely:
- composer.json (PHP dependencies)
- package.json (JavaScript dependencies)
- .env.example or config/app.php (environment configuration)
- config/database.php (database configuration)

Extract and document:
- Laravel version (exact number)
- PHP version requirement
- Database system (MySQL, PostgreSQL, SQLite)
- Authentication package (Laravel Breeze, Jetstream, Sanctum, or custom)
- RBAC package (Spatie Laravel Permission or other)
- Frontend framework (Blade only, Alpine.js, Livewire, Inertia+Vue/React)
- All non-default packages with version numbers and their purpose

### SCAN 1.2 — Database Implementation Evidence
Read ALL migration files in database/migrations/ chronologically.

For EACH migration:
- Extract the actual CREATE TABLE or ALTER TABLE SQL structure
- Count total tables created
- Count total foreign key relationships
- Identify any pivot tables for many-to-many relationships

Then read database/seeders/:
- List all seeder classes
- Identify which tables are seeded with initial data
- Note especially RoleSeeder, PermissionSeeder, UserSeeder (admin account creation)

### SCAN 1.3 — RBAC Implementation Evidence
Read these files completely:
- config/permission.php (Spatie config if present)
- All files in database/seeders/ that contain "Role", "Permission"
- app/Http/Kernel.php or bootstrap/app.php (middleware registration)
- All files in app/Http/Middleware/ that check roles/permissions

Document:
- Exact role names implemented (writer/penulis, editor, admin/redaktur)
- Total permissions defined
- How roles are assigned to users (via seeder, via UI, or both)
- Which middleware enforces role checks
- Which routes are protected by which roles

### SCAN 1.4 — Article Workflow Implementation Evidence
Read ALL controller files in app/Http/Controllers/ including subdirectories.

For the Article or Post controller (whatever it's named):
- List EVERY public method
- For status-changing methods, extract the EXACT code that updates status
- Identify all status values used (DRAFT, SUBMITTED, UNDER_REVIEW, etc.)
- Check if notifications are sent (look for Notification::send, Mail::send, event())
- Check if audit logs are created (look for AuditLog::create or Spatie Activity logging)

### SCAN 1.5 — Authentication & Authorization Implementation
Read these files:
- routes/web.php (all auth routes)
- app/Http/Controllers/Auth/ (all authentication controllers)
- All middleware in app/Http/Middleware/

Document:
- Login route and controller method
- Registration route (if exists) and controller method
- Password reset functionality (if exists)
- Session management (remember_token usage)
- Failed login attempt handling (throttling/rate limiting)
- Role-based access control enforcement points

### SCAN 1.6 — Frontend/UI Implementation Evidence
Read resources/views/ structure:
- List all view directories (layouts, articles, admin, auth, etc.)
- Identify main layout file (app.blade.php or master.blade.php)
- Count total view files

Read public/css/ and resources/css/:
- Identify CSS framework (Bootstrap, Tailwind, custom)

Read public/js/ and resources/js/:
- Identify JavaScript usage (vanilla JS, jQuery, Alpine.js, Vue, React)

### SCAN 1.7 — File Upload Implementation (if applicable)
Search for file upload handling:
- Look for $request->file() in controllers
- Check config/filesystems.php for storage configuration
- Identify where uploaded files are stored (public/storage, S3, etc.)
- Check for image validation and processing

### SCAN 1.8 — Notification System Implementation
Read all files in:
- app/Notifications/
- app/Mail/
- config/mail.php

Document:
- What triggers each notification
- Who receives each notification (writer, editor, admin)
- Notification channels (mail, database, broadcast)
- Email service configuration (SMTP, Mailgun, etc.)

### SCAN 1.9 — Security Implementation Evidence
Search the codebase for security implementations:
- CSRF protection: look for @csrf in views, VerifyCsrfToken middleware
- SQL injection protection: verify Eloquent ORM usage (no raw queries with user input)
- XSS protection: verify {{ }} usage in Blade (auto-escaping)
- Password hashing: check User model for Hashing or bcrypt
- Mass assignment protection: verify $fillable or $guarded in models
- Authorization gates: check app/Providers/AuthServiceProvider.php

### SCAN 1.10 — Performance Optimization Evidence
Look for:
- Eager loading usage: ->with() in controller queries
- Database indexes: in migration files
- Caching: config/cache.php, Cache facade usage
- Query optimization: pagination, select specific columns

---

## PHASE 2 — SEQUENTIAL ANALYSIS & DOCUMENTATION PREPARATION (sequential-thinking)

Use sequential-thinking to process all findings before writing any documentation.

### THINK 1 — Implementation vs Design Validation
Cross-reference Phase 1 findings with Bab 3 designs:

**ERD Validation:**
- Do all entities from Bab 3 ERD exist as tables in migrations? List matches and gaps.
- Do all relationships from ERD exist as foreign keys? List matches and gaps.
- Are there tables in the implementation NOT in the ERD? List them.

**Use Case Validation:**
- Does each use case from Bab 3 have a corresponding controller method? List matches and gaps.
- Are there controller methods with no corresponding use case? List them.

**Activity Diagram Validation:**
- Does the article workflow implementation match the activity diagram from Bab 3?
- Are all status transitions from the state diagram implemented? List matches and gaps.

**RBAC Design Validation:**
- Do role names in code match those documented in Bab 3? (exact string match)
- Are all permissions from Bab 3 implemented?

### THINK 2 — Problem-Solution Mapping (Bab 1 Validation)
From Bab 1, the main problems were likely:
- No role-based access control (everyone had same permissions)
- No structured editorial workflow (articles could be published without review)
- No audit trail (no record of who did what)

For each problem:
- Identify which implementation component solves it
- Provide code evidence (file path + method name or line number)

### THINK 3 — Theory Application Mapping (Bab 2 Validation)
Bab 2 likely covered theories like:
- MVC architecture pattern
- RBAC (Role-Based Access Control) concept
- Software development lifecycle (Waterfall/Agile)
- Web security principles (OWASP)

For each theory:
- Identify where it's applied in the implementation
- Provide concrete examples from the codebase

### THINK 4 — Testing Strategy Design
Design comprehensive testing that covers:

**Functional Testing (Black Box):**
- Authentication: login, logout, failed login
- Article CRUD: create, read, update, delete (by appropriate roles)
- Workflow: submit → review → revision → approval → publish
- Access Control: role-restricted routes (403 tests)

**Conformance Testing:**
- Database structure matches ERD
- Routes match use cases
- Workflow matches activity diagram
- Roles match RBAC design

**Security Testing:**
- SQL injection attempts
- XSS attempts
- CSRF protection validation
- Unauthorized access attempts

**Performance Testing (if applicable):**
- Page load times
- Query execution times
- Concurrent user handling

### THINK 5 — Evidence Collection for Documentation
For Sub-bab 4.1 (Implementasi), prepare:
- Screenshots of key interfaces (login, dashboard, article form, review queue)
- Code snippets showing critical implementations (RBAC, workflow, security)
- Database schema screenshot or export
- File structure tree

For Sub-bab 4.2 (Pengujian), prepare:
- Test case tables with actual results
- Test execution evidence (terminal output, screenshots)
- Error handling evidence
- Validation evidence (form validation, route protection)

### THINK 6 — Academic Quality Check
Before writing, verify:
- Every claim has code evidence (file path, line number, or screenshot)
- Technical terms are explained (not just listed)
- Figures and tables are numbered sequentially
- Code snippets are syntax-highlighted and captioned
- All references to Bab 1/2/3 are specific (not vague)

---

## PHASE 3 — GENERATE BAB 4 DOCUMENTATION

Generate the complete Chapter 4 in formal Indonesian academic language.

---

### OUTPUT 1 — Sub-bab 4.1: Implementasi Sistem

Write this section with the following structure:

#### 4.1.1 Lingkungan Implementasi

Write a formal paragraph (100-150 words) describing the development environment:
- Hardware specifications (processor, RAM, storage)
- Operating system (Windows 11, macOS, Ubuntu, etc.)
- Software tools (VS Code, XAMPP, Laragon, Docker, etc.)
- Browser for testing (Chrome, Firefox, etc.)

Then create a table:
**Tabel 4.1 — Spesifikasi Lingkungan Implementasi**
| Komponen | Spesifikasi |
|----------|-------------|
| Sistem Operasi | [from actual environment] |
| Web Server | Apache 2.4.x / Nginx 1.x |
| PHP Version | [from composer.json] |
| Database | MySQL 8.x / PostgreSQL 14.x |
| Framework | Laravel [version from composer.json] |
| IDE | Visual Studio Code / PHPStorm |
| Browser | Chrome 120+ / Firefox 120+ |

#### 4.1.2 Implementasi Basis Data

Describe database implementation in 2-3 paragraphs (200-300 words total):
- How the ERD from Bab 3 was translated into MySQL/PostgreSQL tables
- Mention total tables created (extract from Phase 1 Scan 1.2)
- Explain key relationships (articles → users, articles → categories, users → roles)

Then show evidence with TWO elements:

**Gambar 4.1 — Struktur Basis Data Terimplementasi**
[Generate SQL CREATE TABLE statements for the top 3 most important tables: users, articles, roles]

**Tabel 4.2 — Validasi Implementasi terhadap Perancangan ERD**
| No | Entitas (Bab 3) | Tabel (Implementasi) | Atribut Sesuai | Status |
|----|-----------------|----------------------|----------------|--------|
| 1 | User | users | ✓ | Sesuai |
| 2 | Article | articles | ✓ | Sesuai |
| 3 | Role | roles | ✓ | Sesuai |
| ... | ... | ... | ... | ... |

For each row: verify from Phase 1 scans whether the entity exists and attributes match.
If there's a mismatch, note it in the Status column.

#### 4.1.3 Implementasi Role-Based Access Control (RBAC)

Write 2-3 paragraphs (250-350 words):
- Explain how Spatie Laravel Permission package was integrated
- Describe the three roles implemented (Writer/Penulis, Editor, Admin/Redaktur)
- Explain permission assignment strategy

Provide code evidence:
**Kode 4.1 — Implementasi Role Seeder**
```php
[Extract actual RoleSeeder code from database/seeders/RoleSeeder.php]
```

**Kode 4.2 — Middleware Role Check**
```php
[Extract actual role-checking middleware from app/Http/Middleware/]
```

**Tabel 4.3 — Matriks Peran dan Hak Akses Terimplementasi**
| Role | Create Article | Submit Article | Review Article | Approve Article | Publish Article |
|------|----------------|----------------|----------------|-----------------|-----------------|
| Writer | ✓ | ✓ | ✗ | ✗ | ✗ |
| Editor | ✓ | ✓ | ✓ | ✓ | ✗ |
| Admin | ✓ | ✓ | ✓ | ✓ | ✓ |

Fill this table based on actual route protection found in Phase 1 Scan 1.3.

#### 4.1.4 Implementasi Alur Kerja Editorial

Write 3-4 paragraphs (300-400 words):
- Describe how the article workflow from Bab 3 activity diagram was implemented
- Explain status transitions (DRAFT → SUBMITTED → UNDER_REVIEW → etc.)
- Mention notification system for each transition
- Describe audit logging implementation

Provide evidence:
**Kode 4.3 — Implementasi Submit Article**
```php
[Extract the actual submit method from ArticleController showing status change + notification]
```

**Kode 4.4 — Implementasi Review dan Approval**
```php
[Extract the actual approve method from ArticleController]
```

**Tabel 4.4 — Validasi Alur Kerja terhadap Activity Diagram Bab 3**
| No | Transisi Status (Bab 3) | Method Controller | Notifikasi | Audit Log | Status |
|----|-------------------------|-------------------|------------|-----------|--------|
| 1 | DRAFT → SUBMITTED | ArticleController@submit | ✓ | ✓ | Sesuai |
| 2 | SUBMITTED → UNDER_REVIEW | ArticleController@startReview | ✓ | ✓ | Sesuai |
| ... | ... | ... | ... | ... | ... |

#### 4.1.5 Implementasi Antarmuka Pengguna

Write 2 paragraphs (150-200 words):
- Describe the frontend implementation approach (Blade templates + Bootstrap/Tailwind)
- Mention responsive design implementation
- Explain UI/UX considerations for the three user roles

Provide visual evidence:
**Gambar 4.2 — Antarmuka Login**
[Screenshot of login page]

**Gambar 4.3 — Dashboard Admin**
[Screenshot of admin dashboard showing article queue]

**Gambar 4.4 — Form Submission Artikel (Writer)**
[Screenshot of article creation form]

**Gambar 4.5 — Panel Review (Editor)**
[Screenshot of editor review interface with revision notes]

#### 4.1.6 Implementasi Keamanan Sistem

Write 2-3 paragraphs (200-300 words):
- Describe security implementations found in Phase 1 Scan 1.9
- Explain CSRF protection mechanism
- Describe password hashing (bcrypt)
- Mention SQL injection prevention (Eloquent ORM)
- Describe XSS prevention (Blade auto-escaping)

Provide code evidence:
**Kode 4.5 — CSRF Protection di Form**
```blade
[Extract a form snippet showing @csrf directive]
```

**Kode 4.6 — Password Hashing di User Model**
```php
[Extract password hashing code from User model or RegisterController]
```

#### 4.1.7 Kesimpulan Implementasi

Write 1 concluding paragraph (100-150 words):
- Summarize what was successfully implemented
- Confirm alignment with Bab 3 designs
- Note any design elements that were enhanced during implementation
- Acknowledge any minor deviations from original design (if any) and justify them

---

### OUTPUT 2 — Sub-bab 4.2: Pengujian Sistem

Write this section with the following structure:

#### 4.2.1 Tujuan Pengujian

Write 1 paragraph (100-120 words):
- State the purpose: validate that implementation meets requirements (Bab 1)
- State the purpose: verify conformance to designs (Bab 3)
- State the purpose: ensure security and reliability
- List testing methods used: Black Box, Conformance Testing, Security Testing

#### 4.2.2 Lingkungan Pengujian

**Tabel 4.5 — Spesifikasi Lingkungan Pengujian**
| Komponen | Spesifikasi |
|----------|-------------|
| Browser | Chrome 120, Firefox 119, Edge 120 |
| Viewport | Desktop (1920×1080), Mobile (375×667) |
| Database | MySQL 8.0.x with test data |
| Test Framework | Manual testing + Laravel Feature Tests |

#### 4.2.3 Pengujian Fungsional (Black Box Testing)

Write 1 introductory paragraph (80-100 words):
Define black box testing and explain that it validates functionality from user perspective.

**Tabel 4.6 — Hasil Pengujian Fungsional**
| ID | Nama Fitur | Skenario Uji | Data Masukan | Hasil Diharapkan | Hasil Aktual | Status |
|----|------------|--------------|--------------|------------------|--------------|--------|
| FB-01 | Login | Login dengan kredensial valid | Email: admin@test.com<br/>Password: admin123 | Redirect ke dashboard | Redirect ke /admin/dashboard | ✓ Berhasil |
| FB-02 | Login | Login dengan password salah | Email: admin@test.com<br/>Password: wrong | Error validation | "The provided credentials do not match" | ✓ Berhasil |
| FB-03 | Create Article (Writer) | Buat artikel baru | Title: "Test"<br/>Content: "Lorem ipsum"<br/>Category: Politik | Artikel tersimpan status DRAFT | DB: articles.status = 'DRAFT' | ✓ Berhasil |
| FB-04 | Submit Article | Writer submit artikel | Article ID: 1<br/>Action: Submit | Status → SUBMITTED<br/>Editor notified | Status berubah<br/>Email terkirim | ✓ Berhasil |
| FB-05 | Access Control | Writer akses route editor | Route: /admin/review<br/>Role: writer | 403 Forbidden | 403 error page | ✓ Berhasil |
| ... | ... | ... | ... | ... | ... | ... |

Generate at least 15-20 test cases covering:
- Authentication (login, logout, failed login, session)
- Article CRUD for each role
- Workflow transitions (submit, review, approve, publish)
- Access control (403 tests for restricted routes)
- Form validation (empty fields, invalid data)

After the table, write analysis paragraph (100 words):
- Total test cases: [X]
- Passed: [X]
- Failed: [X]
- Success rate: [X]%
- Conclusion: "Sistem telah memenuhi seluruh kebutuhan fungsional yang didefinisikan pada Bab 3."

#### 4.2.4 Pengujian Kesesuaian Perancangan (Conformance Testing)

Write 1 introductory paragraph (80 words):
Explain that this validates implementation matches the designs from Bab 3.

**Tabel 4.7 — Validasi Kesesuaian Use Case**
| Use Case ID (Bab 3) | Nama Use Case | Controller Method | Route | Status |
|---------------------|---------------|-------------------|-------|--------|
| UC-W01 | Membuat Draft Artikel | ArticleController@store | POST /articles | ✓ Sesuai |
| UC-W03 | Mengirim ke Editor | ArticleController@submit | POST /articles/{id}/submit | ✓ Sesuai |
| UC-E05 | Menyetujui Artikel | ArticleController@approve | POST /articles/{id}/approve | ✓ Sesuai |
| UC-A02 | Menerbitkan Artikel | ArticleController@publish | POST /articles/{id}/publish | ✓ Sesuai |
| ... | ... | ... | ... | ... |

Generate this table by mapping each use case from Bab 3 to actual routes found in Phase 1.

**Tabel 4.8 — Validasi Kesesuaian ERD**
| Entitas (Bab 3) | Tabel (Implementasi) | Relasi (Bab 3) | Foreign Key (Implementasi) | Status |
|-----------------|----------------------|----------------|----------------------------|--------|
| Article | articles | belongsTo User | articles.author_id → users.id | ✓ Sesuai |
| Article | articles | belongsTo Category | articles.category_id → categories.id | ✓ Sesuai |
| Article | articles | belongsToMany Tag | article_tag pivot table | ✓ Sesuai |
| User | users | belongsToMany Role | model_has_roles pivot | ✓ Sesuai |
| ... | ... | ... | ... | ... |

**Tabel 4.9 — Validasi Kesesuaian State Diagram**
| Transisi (Bab 3) | Kode Implementasi | Status |
|------------------|-------------------|--------|
| DRAFT → SUBMITTED | ArticleController@submit: $article->status = 'SUBMITTED'; | ✓ Sesuai |
| SUBMITTED → UNDER_REVIEW | ArticleController@startReview: $article->status = 'UNDER_REVIEW'; | ✓ Sesuai |
| ... | ... | ... |

Write conclusion paragraph (80 words):
"Berdasarkan pengujian kesesuaian, implementasi sistem telah mengikuti seluruh perancangan yang didokumentasikan pada Bab 3 dengan tingkat kesesuaian 100%."

#### 4.2.5 Pengujian Keamanan (Security Testing)

Write 1 introductory paragraph (100 words):
Explain security testing validates the system is protected against common web vulnerabilities (OWASP Top 10).

**Tabel 4.10 — Hasil Pengujian Keamanan**
| ID | Kategori Ancaman | Vektor Serangan | Mekanisme Pertahanan | Hasil Pengujian | Status |
|----|------------------|-----------------|----------------------|-----------------|--------|
| ST-01 | SQL Injection | Search: `' OR '1'='1` | Eloquent ORM + PDO prepared statements | Input di-escape, tidak ada error SQL | ✓ Aman |
| ST-02 | XSS | Article title: `<script>alert(1)</script>` | Blade {{ }} auto-escaping | Script di-render sebagai text | ✓ Aman |
| ST-03 | CSRF | POST /articles tanpa _token | VerifyCsrfToken middleware | 419 Page Expired | ✓ Aman |
| ST-04 | Broken Auth | Brute force login (10× salah) | Rate limiting middleware | 429 Too Many Requests | ✓ Aman |
| ST-05 | Broken Access Control | Writer akses /admin/publish | RoleMiddleware | 403 Forbidden | ✓ Aman |
| ST-06 | Security Misconfiguration | Akses /.env via URL | Server config | 404 Not Found | ✓ Aman |

Write conclusion paragraph (100 words):
"Sistem telah lulus seluruh pengujian keamanan terhadap 6 kategori ancaman OWASP Top 10 yang relevan dengan aplikasi web berbasis Laravel."

#### 4.2.6 Pengujian Performa (Performance Testing)

Optional section — include if performance was a non-functional requirement in Bab 3.

**Tabel 4.11 — Hasil Pengujian Waktu Respons**
| Halaman | Beban (concurrent users) | Waktu Respons Rata-rata | Target (< 2000ms) | Status |
|---------|--------------------------|-------------------------|-------------------|--------|
| Homepage | 10 | 245 ms | ✓ | Memenuhi |
| Article Detail | 10 | 312 ms | ✓ | Memenuhi |
| Admin Dashboard | 10 | 456 ms | ✓ | Memenuhi |
| ... | ... | ... | ... | ... |

#### 4.2.7 Kesimpulan Pengujian

Write 2-3 concluding paragraphs (200-250 words):

Paragraph 1: Summarize all testing results
- Total functional tests: [X], passed: [X]
- Conformance to Bab 3 designs: [X]% match
- Security vulnerabilities found: 0
- Performance: all pages under 2 second threshold

Paragraph 2: Link back to Bab 1
- Confirm that the system solves the problems identified in Bab 1
- Each problem → which test validates the solution

Paragraph 3: Overall conclusion
- "Berdasarkan hasil pengujian komprehensif yang telah dilaksanakan, sistem Portal Berita Kabar Jogja dengan RBAC telah:
  1. Memenuhi seluruh kebutuhan fungsional (success rate: X%)
  2. Sesuai dengan perancangan yang didokumentasikan pada Bab 3 (conformance: X%)
  3. Aman terhadap ancaman keamanan web umum (OWASP Top 10)
  4. Memenuhi standar performa untuk aplikasi web (response time < 2s)
  
  Dengan demikian, sistem dinyatakan siap untuk digunakan dalam lingkungan produksi."

---

## FINAL INSTRUCTION — VALIDATION & COMPLETENESS CHECK

After generating both sub-chapters, produce this validation report:

**Documentation Completeness Check:**
- [ ] 4.1.1 Lingkungan Implementasi — written with environment table
- [ ] 4.1.2 Implementasi Basis Data — written with SQL evidence + validation table
- [ ] 4.1.3 Implementasi RBAC — written with code snippets + role matrix
- [ ] 4.1.4 Implementasi Alur Kerja — written with workflow code + validation table
- [ ] 4.1.5 Implementasi UI — written with screenshots
- [ ] 4.1.6 Implementasi Keamanan — written with security code snippets
- [ ] 4.1.7 Kesimpulan Implementasi — written
- [ ] 4.2.1 Tujuan Pengujian — written
- [ ] 4.2.2 Lingkungan Pengujian — written with test environment table
- [ ] 4.2.3 Pengujian Fungsional — written with minimum 15 test cases
- [ ] 4.2.4 Pengujian Kesesuaian — written with 3 validation tables
- [ ] 4.2.5 Pengujian Keamanan — written with OWASP test results
- [ ] 4.2.6 Pengujian Performa (optional) — written if applicable
- [ ] 4.2.7 Kesimpulan Pengujian — written with links to Bab 1

**Evidence Quality Check:**
- [ ] All code snippets are from ACTUAL repository files (not generic examples)
- [ ] All table numbers are sequential (Tabel 4.1, 4.2, 4.3...)
- [ ] All figure numbers are sequential (Gambar 4.1, 4.2, 4.3...)
- [ ] All code blocks have captions (Kode 4.1, 4.2, 4.3...)
- [ ] Cross-references to Bab 1, 2, 3 are specific (not vague)

**Academic Language Check:**
- [ ] Formal Indonesian (Bahasa Indonesia baku sesuai PUEBI)
- [ ] Past tense where appropriate (sistem telah diimplementasikan)
- [ ] Technical terms explained on first use
- [ ] No first-person narrative (avoid "saya", use "peneliti" or passive voice)

**Traceability Matrix (most important):**
Create this final table showing complete traceability:

**Tabel 4.12 — Matriks Ketertelusuran Masalah-Solusi-Implementasi-Pengujian**
| Masalah (Bab 1) | Solusi (Bab 3) | Implementasi (Bab 4.1) | Pengujian (Bab 4.2) | Status |
|-----------------|----------------|------------------------|---------------------|--------|
| Tidak ada kontrol akses berbasis peran | Perancangan RBAC 3 role | RoleSeeder + Spatie Permission | FB-05: Test akses terlarang | ✓ Terpenuhi |
| Tidak ada alur review editorial | Perancangan activity diagram workflow | ArticleController workflow methods | FB-04: Test submit-review-approve | ✓ Terpenuhi |
| Tidak ada audit trail | Perancangan audit_logs table | AuditLog model + logging | ST-XX: Verify log creation | ✓ Terpenuhi |
| ... | ... | ... | ... | ... |

This matrix is the PROOF that your research has successfully solved the stated problems.

---

**Output Format:**
Generate the complete Bab 4 as a single continuous document in Indonesian, ready to be copied into Microsoft Word with:
- Proper heading hierarchy (4.1, 4.1.1, 4.1.2, etc.)
- All tables properly formatted
- All code blocks with syntax and captions
- Placeholder markers [SCREENSHOT HERE] for images
- All cross-references to other chapters clearly marked