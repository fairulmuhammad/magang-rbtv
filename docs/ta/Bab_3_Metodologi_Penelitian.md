# BAB III: METODOLOGI PENELITIAN

## 3.1 Pengumpulan Kebutuhan Sistem

### 3.1.1 Sistem yang Sedang Berjalan

Saat ini, Kabar Jogja menggunakan sistem Content Management System (CMS) berbasis WordPress untuk mengelola konten berita. Dalam sistem tersebut, alur kerja pengelolaan berita mengikuti pola sebagai berikut:

1. **Tahap Penulisan**: Pengguna dengan role Penulis membuat konten berita melalui dashboard WordPress, mengisi judul, isi artikel, kategori, tag, dan informasi metadata lainnya.

2. **Tahap Penyuntingan**: Konten yang telah dibuat dapat langsung diakses oleh role Editor untuk melakukan penyuntingan terhadap struktur, tata bahasa, dan kelayakan berita.

3. **Tahap Publikasi**: Setelah penyuntingan, konten dapat dipublikasikan ke publik. Namun, sistem saat ini masih memiliki kelemahan dimana role Penulis memiliki hak akses untuk langsung mempublikasikan berita tanpa melalui proses verifikasi dari Editor. Hal ini dapat menyebabkan konten yang tidak layak atau belum melalui kontrol redaksional dapat tersebar ke publik.

4. **Tahap Pengelolaan Administrator**: Role Administrator bertanggung jawab mengelola pengguna, pengaturan sistem, dan monitoring keseluruhan CMS.

**Permasalahan pada Sistem Saat Ini:**
- Ketiadaan pemisahan tugas yang ketat antara Penulis, Editor, dan Administrator
- Penulis dapat mempublikasikan berita tanpa verifikasi Editor, meniadakan tahapan kontrol redaksional
- Sistem tidak memberikan batasan otomatis terhadap tindakan pengguna sesuai perannya
- Ketiadaan workflow terstruktur yang memaksa setiap tahapan redaksi harus dilalui secara berurutan
- Log audit dan tracking perubahan konten terbatas

### 3.1.2 Sistem yang Diusulkan

Untuk mengatasi permasalahan tersebut, penelitian ini mengusulkan restrukturisasi CMS Kabar Jogja menggunakan framework Laravel 12 dengan implementasi Role-Based Access Control (RBAC) yang terintegrasi dengan workflow redaksi. Sistem yang diusulkan memiliki fitur-fitur berikut:

**Fitur Utama Sistem:**
1. **Role-Based Access Control (RBAC)**
   - Role Administrator: Hak akses penuh untuk mengelola sistem, pengguna, dan konfigurasi
   - Role Editor: Hak akses untuk menerima, menyunting, menyetujui, atau menolak berita dari Penulis
   - Role Penulis: Hak akses terbatas hanya untuk membuat, mengedit draf pribadi, dan mengirim berita untuk dikaji Editor

2. **Workflow Redaksi Terstruktur**
   - Tahap Draft: Penulis membuat dan mengedit konten dalam status Draft
   - Tahap Submission: Penulis mengirim konten untuk dikaji Editor
   - Tahap Review: Editor menerima notifikasi dan melakukan peninjauan konten
   - Tahap Approval/Rejection: Editor dapat menyetujui konten untuk publikasi atau menolak dengan alasan
   - Tahap Publication: Konten yang disetujui Editor dipublikasikan ke publik
   - Tahap Archive: Editor dapat mengarsipkan konten lama

3. **Mekanisme Keamanan dan Otorisasi**
   - Middleware khusus untuk validasi role pada setiap route
   - Laravel Policies untuk mengontrol akses berbasis model (contoh: Penulis hanya dapat mengedit artikel miliknya sendiri)
   - Gates untuk otorisasi tindakan spesifik (contoh: izin publikasi hanya dimiliki Editor dan Administrator)
   - Enkripsi data sensitif dan hashing password menggunakan algoritma bcrypt

4. **Audit dan Tracking**
   - Log aktivitas setiap perubahan konten (siapa, kapan, apa yang diubah)
   - Versioning konten untuk melacak riwayat perubahan
   - Dashboard monitoring untuk Administrator

5. **User Interface Intuitif**
   - Dashboard berbeda untuk setiap role
   - Interface yang dirancang menggunakan prinsip UI/UX berdasarkan prototype Figma
   - Navigasi yang jelas sesuai dengan tugas dan tanggung jawab masing-masing role

### 3.1.3 Alur Kerja Perbandingan Sistem Lama dan Sistem Baru

#### Sistem Saat Ini (WordPress):
```
Penulis membuat artikel 
        ↓
Penulis dapat langsung publish
        ↓
Editor dapat menyunting setelah publikasi
        ↓
Konten tayang di publik (tanpa kontrol redaksi yang ketat)
```

#### Sistem yang Diusulkan (Laravel + RBAC):
```
Penulis membuat artikel (status: Draft)
        ↓
Penulis submit artikel untuk review
        ↓
Editor menerima notifikasi submission
        ↓
Editor melakukan review dan edit
        ↓
Editor: Approve → Artikel status "Approved"
        ↓
Artikel dipublikasikan otomatis atau manual oleh Admin
        ↓
Konten tayang di publik (dengan kontrol redaksi ketat)

Alternatif jika Editor Reject:
Editor: Reject dengan komentar → Artikel kembali ke status Draft
        ↓
Penulis menerima notifikasi penolakan
        ↓
Penulis merevisi dan resubmit
```

### 3.1.4 Alat dan Bahan Penelitian

#### Perangkat Keras:
- Personal Computer/Laptop dengan spesifikasi minimal: Processor Intel i5 atau AMD Ryzen 5, RAM 8GB, Storage SSD 256GB
- Monitor dengan resolusi minimal 1920x1080px

#### Perangkat Lunak dan Framework:
1. **Laravel 12**: Framework PHP modern dengan arsitektur MVC untuk pengembangan aplikasi
2. **PHP 8.2**: Bahasa pemrograman server-side
3. **MySQL 8.0**: Sistem manajemen basis data relasional
4. **Redis 7**: In-memory data store untuk caching dan session management
5. **Docker**: Containerization platform untuk menjalankan aplikasi dalam lingkungan terisolasi
6. **Filament**: Admin panel framework berbasis Laravel untuk membangun interface administratif
7. **Laravel Octane dengan FrankPHP**: Runtime PHP berkinerja tinggi untuk meningkatkan kecepatan aplikasi
8. **Tailwind CSS 4.1**: Utility-first CSS framework untuk styling
9. **Vite**: Modern frontend build tool untuk asset bundling
10. **Composer**: Dependency manager untuk PHP
11. **Node.js & npm**: Runtime JavaScript dan package manager untuk mengelola dependensi frontend

#### Tools Pengembangan dan Testing:
1. **PHPUnit 11.5.3**: Unit testing framework untuk PHP
2. **Pest PHP**: Testing framework PHP dengan sintaks yang lebih sederhana dan ekspresif
3. **Laravel Pint**: Code formatting dan linting tool untuk menjaga konsistensi kode
4. **Laravel Telescope**: Debug tool untuk monitoring query, events, dan performance
5. **Git & GitHub**: Version control system untuk manajemen kode
6. **VS Code**: Text editor untuk pengembangan kode
7. **Figma**: Design tool untuk membuat UI/UX wireframe dan mockup

#### Lingkungan Pengembangan:
- **Development Environment**: Menggunakan Docker Compose untuk membuat environment yang konsisten di antara developer
- **Database Migration**: Laravel migrations untuk version control database schema
- **Seeding**: Database seeding untuk menginisialisasi data testing

---

## 3.2 Metodologi Penelitian

Penelitian ini menggunakan metodologi **Waterfall** sebagai pendekatan pengembangan sistem. Model Waterfall dipilih karena:
- Kebutuhan sistem sudah terdefinisi dengan jelas berdasarkan BAB I dan II
- Setiap fase memiliki deliverable yang terukur dan dokumentasi lengkap
- Cocok untuk proyek dengan timeline tetap dan requirement yang stabil

Tahapan Waterfall terdiri dari lima fase utama: Analisis, Desain, Implementasi, Pengujian, dan Deployment, yang dijelaskan sebagai berikut:

### 3.2.1 Alur Metodologi Penelitian (Flowchart)

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                   MULAI                                         │
│                    │                                            │
│                    ↓                                            │
│         ┌──────────────────────┐                               │
│         │ FASE 1: ANALISIS     │                               │
│         │ • Pengumpulan        │                               │
│         │   Kebutuhan          │                               │
│         │ • Analisis Sistem    │                               │
│         │   Lama & Baru        │                               │
│         │ • Spesifikasi        │                               │
│         │   Fungsional         │                               │
│         │ • Identifikasi Use   │                               │
│         │   Case               │                               │
│         └──────────────────────┘                               │
│                    │                                            │
│                    ↓                                            │
│         ┌──────────────────────┐                               │
│         │ FASE 2: DESAIN       │                               │
│         │ • Desain Arsitektur  │                               │
│         │ • Desain Database    │                               │
│         │ • Desain Interface   │                               │
│         │   (UI/UX)            │                               │
│         │ • Pemodelan Proses   │                               │
│         │   (UML)              │                               │
│         └──────────────────────┘                               │
│                    │                                            │
│                    ↓                                            │
│         ┌──────────────────────┐                               │
│         │ FASE 3:              │                               │
│         │ IMPLEMENTASI         │                               │
│         │ • Development Setup  │                               │
│         │ • Coding & Dev       │                               │
│         │ • RBAC Implementation│                               │
│         │ • Workflow Dev       │                               │
│         │ • Integration        │                               │
│         └──────────────────────┘                               │
│                    │                                            │
│                    ↓                                            │
│         ┌──────────────────────┐                               │
│         │ FASE 4: PENGUJIAN    │                               │
│         │ • Unit Testing       │                               │
│         │ • Integration Test   │                               │
│         │ • Black Box Testing  │                               │
│         │ • UAT                │                               │
│         └──────────────────────┘                               │
│                    │                                            │
│           Semua test pass?                                      │
│            /        \                                           │
│          TIDAK      YA                                          │
│          /            \                                         │
│         ↓              ↓                                        │
│    [Bug Fix]    ┌──────────────────┐                          │
│         │       │ FASE 5:          │                          │
│         └──────→│ DEPLOYMENT       │                          │
│                 │ • Server Setup   │                          │
│                 │ • Database Setup │                          │
│                 │ • Data Migration │                          │
│                 │ • Go Live        │                          │
│                 │ • Documentation  │                          │
│                 └──────────────────┘                          │
│                         │                                      │
│                         ↓                                      │
│                     SELESAI                                    │
│                                                                │
└─────────────────────────────────────────────────────────────────┘
```

### 3.2.2 Fase 1: Analisis

**Tujuan Fase:**
Mengidentifikasi kebutuhan fungsional dan non-fungsional sistem, serta mendefinisikan spesifikasi yang akan digunakan sebagai foundation untuk fase desain.

**Kegiatan Utama:**

1. **Pengumpulan Kebutuhan Fungsional**
   - Melakukan wawancara dengan stakeholder (Administrator Kabar Jogja, Editor, Penulis)
   - Mengidentifikasi fitur-fitur yang harus ada dalam sistem CMS baru
   - Mendokumentasikan use case dari setiap role pengguna
   - Menentukan alur workflow berita dari draft hingga publikasi

2. **Analisis Sistem Saat Ini**
   - Evaluasi kelemahan WordPress CMS yang digunakan
   - Identifikasi data yang perlu dimigrasikan dari sistem lama
   - Dokumentasi proses bisnis yang sedang berjalan

3. **Spesifikasi Kebutuhan Sistem**
   - **Kebutuhan Fungsional**:
     - Manajemen user dengan role-based access
     - CRUD (Create, Read, Update, Delete) artikel
     - Workflow submission dan approval berita
     - Sistem notifikasi real-time
     - Dashboard monitoring
     - Audit trail untuk semua aktivitas
   
   - **Kebutuhan Non-Fungsional**:
     - Sistem harus dapat menangani 100+ concurrent users
     - Response time untuk setiap request < 2 detik
     - Uptime 99.5% untuk production environment
     - Data integrity dan backup rutin
     - Security: Enkripsi password, SQL injection prevention, CSRF protection

4. **Identifikasi Use Case**
   - Use case diagram menggambarkan interaksi antara aktor (Administrator, Editor, Penulis) dengan sistem
   - Setiap use case dideskripsikan dengan detail: precondition, flow utama, flow alternatif, postcondition

**Output Fase 1:**
- Specification Document berisi kebutuhan fungsional dan non-fungsional
- Use Case Diagram dan Use Case Description
- Entity Relationship Diagram (ERD) awal
- Dokumentasi Analisis dan Rekomendasi

### 3.2.3 Fase 2: Desain

**Tujuan Fase:**
Merancang arsitektur sistem, database, interface, dan alur proses yang akan menjadi panduan implementasi.

**Kegiatan Utama:**

1. **Desain Arsitektur Sistem**
   - **Arsitektur Layered**: 
     - Presentation Layer: Interface berbasis Filament Admin Panel
     - Business Logic Layer: Services dan Controllers untuk mengelola logika bisnis
     - Data Access Layer: Models dan Database queries
     - Database Layer: MySQL 8.0
   
   - **Technology Stack**:
     - Backend: Laravel 12 dengan PHP 8.2
     - Frontend: Blade templates dengan Tailwind CSS
     - Runtime: Laravel Octane dengan FrankPHP
     - Caching: Redis 7
     - Containerization: Docker

2. **Desain Database**
   - Merancang schema database yang mendukung:
     - Manajemen user dan roles
     - RBAC dengan permissions
     - Workflow status dan transitions
     - Audit trail untuk setiap perubahan
     - Article management dengan versioning
   
   - ERD mencakup table-table:
     - users, roles, permissions
     - articles, article_versions, article_status
     - article_workflows, notifications
     - activity_logs

3. **Desain Interface (UI/UX)**
   - Membuat wireframe dan prototype menggunakan Figma
   - Desain dashboard untuk setiap role (Administrator, Editor, Penulis)
   - Desain form untuk input artikel, review, approval
   - Desain notification dan alert systems
   - Memastikan aksesibilitas dan user experience yang intuitif

4. **Pemodelan Proses dengan UML**
   - **Use Case Diagram**: Menggambarkan aktor, use case, dan relasi mereka
   - **Activity Diagram**: Menggambarkan alur workflow berita dari draft hingga publikasi
   - **Sequence Diagram**: Menggambarkan interaksi antar komponen sistem dalam melaksanakan use case
   - **Class Diagram**: Menggambarkan struktur kelas dan relasi dalam Laravel Models

5. **Desain RBAC**
   - Mendefinisikan roles: Administrator, Editor, Penulis
   - Mendefinisikan permissions untuk setiap role:
     - Administrator: create_user, edit_user, delete_user, manage_roles, view_logs, publish_article
     - Editor: review_article, approve_article, reject_article, edit_article, publish_article
     - Penulis: create_article, edit_own_article, submit_article, view_notifications
   - Merancang policy classes untuk model authorization

**Output Fase 2:**
- Architecture Design Document
- Database Schema dan ERD lengkap
- UI/UX Mockup dan Wireframe dari Figma
- UML Diagrams (Use Case, Activity, Sequence, Class)
- RBAC Policy Documentation
- Technical Specification Document

### 3.2.4 Fase 3: Implementasi

**Tujuan Fase:**
Mengubah desain menjadi kode yang functional, mengikuti spesifikasi yang telah dirancang.

**Kegiatan Utama:**

1. **Setup Lingkungan Pengembangan**
   - Konfigurasi Docker Compose dengan Laravel app, MySQL, Redis
   - Setup version control menggunakan Git
   - Inisialisasi Laravel project dengan dependencies (Composer dan npm)
   - Konfigurasi environment variables (.env file)
   - Setup database migrations dan seeding

2. **Implementasi RBAC**
   - Membuat Model untuk User, Role, Permission
   - Implementasi middleware custom untuk validasi role pada routes
   - Membuat Policies untuk authorization berbasis model
   - Membuat Gates untuk authorization tindakan umum
   - Testing RBAC dengan unit tests

3. **Implementasi Database**
   - Membuat migrations untuk semua table
   - Membuat seeders untuk data awal (roles, permissions, test users)
   - Mengoptimalkan query dengan indexing
   - Implementasi soft deletes untuk audit trail

4. **Implementasi Controllers dan Services**
   - ArticleController: CRUD article, status transitions
   - WorkflowController: Mengelola workflow submission dan approval
   - UserController: Manajemen user dan roles
   - NotificationController: Sistem notifikasi
   - ReportController: Audit trail dan monitoring
   - Services untuk business logic yang kompleks

5. **Implementasi Views dan UI**
   - Setup Filament Admin Panel untuk administrator
   - Membuat dashboard untuk setiap role
   - Implementasi form untuk article creation dan editing
   - Implementasi workflow UI (submission, review, approval)
   - Styling dengan Tailwind CSS
   - Setup asset pipeline dengan Vite

6. **Implementasi Fitur Workflow**
   - State machine untuk article status
   - Notification system saat ada submission dan approval
   - Audit logging untuk track perubahan
   - Email notifications ke pengguna terkait

7. **Implementasi Testing Framework**
   - Setup PHPUnit dan Pest PHP
   - Membuat Unit Tests untuk Models dan Services
   - Membuat Feature Tests untuk Controllers dan workflows
   - Test fixtures dan factories menggunakan Faker

**Output Fase 3:**
- Source code aplikasi Laravel CMS
- Database migrations dan seeders
- API documentation (jika ada)
- Deployment scripts
- Development documentation

### 3.2.5 Fase 4: Pengujian

**Tujuan Fase:**
Memastikan sistem berfungsi sesuai spesifikasi dan siap untuk production.

**Kegiatan Utama:**

1. **Unit Testing**
   - Testing individual functions dan methods
   - Testing Models untuk business logic
   - Testing Services untuk edge cases
   - Coverage target: 80% dari critical code paths
   - Tools: PHPUnit

2. **Integration Testing**
   - Testing interaction antar komponen
   - Testing database transactions
   - Testing API endpoints
   - Testing workflow transitions
   - Tools: Pest PHP, Laravel Testing Utilities

3. **Black Box Testing**
   - Testing tanpa pengetahuan internal code
   - Fokus pada fungsionalitas dari perspektif user
   - **Test Scenarios**:
     
     **Scenario 1: Article Creation and Submission Workflow**
     - Input: Penulis membuat artikel dengan judul, konten, kategori, tag
     - Proses: Article tersimpan dalam status Draft, notifikasi dikirim ke system
     - Output: Artikel muncul di dashboard Penulis, dapat di-edit atau di-submit
     
     **Scenario 2: Article Review and Approval by Editor**
     - Input: Editor menerima notifikasi ada article untuk di-review
     - Proses: Editor membaca artikel, melakukan markup/comment, memilih approve/reject
     - Output: Jika approve, artikel status berubah ke Approved dan siap publikasi
     - Output: Jika reject, Penulis notifikasi dan dapat merevisi
     
     **Scenario 3: Access Control Validation**
     - Input: Penulis mencoba mengakses menu Administrator
     - Proses: Sistem validasi role Penulis
     - Output: Access denied, redirect ke allowed page
     
     **Scenario 4: Data Integrity in Audit Trail**
     - Input: Editor melakukan perubahan pada artikel yang di-submit
     - Proses: Sistem mencatat siapa, kapan, dan apa yang diubah
     - Output: Activity log menampilkan history lengkap perubahan

   - Tools: Manual testing dengan test case documentation, Pest PHP untuk automation

4. **User Acceptance Testing (UAT)**
   - Melibatkan stakeholder dari Kabar Jogja
   - Testing dengan data real dari WordPress lama (setelah migration)
   - Validasi bahwa sistem memenuhi kebutuhan bisnis
   - Feedback dan minor bug fixes
   - Sign-off dari stakeholder

5. **Performance Testing**
   - Testing response time dengan load sedang (50 concurrent users)
   - Monitoring memory usage dan database query performance
   - Optimization jika ditemukan bottleneck
   - Tools: Laravel Telescope, browser developer tools

6. **Security Testing**
   - Testing CSRF protection
   - Testing SQL injection prevention
   - Testing password hashing dan session security
   - Testing unauthorized access attempts

**Output Fase 4:**
- Test Plan Document
- Test Case Documentation
- Test Results dan Bug Report
- Performance Metrics
- UAT Sign-off

### 3.2.6 Fase 5: Deployment

**Tujuan Fase:**
Memindahkan sistem dari development ke production environment dan memastikan operasional berjalan smooth.

**Kegiatan Utama:**

1. **Persiapan Production Server**
   - Setup VPS atau cloud server (AWS, Digital Ocean, etc.)
   - Konfigurasi Docker Compose untuk production
   - Setup reverse proxy (Nginx/Caddy)
   - Konfigurasi SSL/TLS certificates
   - Setup automated backups

2. **Database Migration**
   - Backup database WordPress lama
   - Data transformation dan mapping ke schema baru
   - Migrasi user, artikel, dan metadata
   - Validation data integrity setelah migrasi
   - Rollback plan jika ada masalah

3. **Pre-Launch Activities**
   - Final sanity checks pada production environment
   - Koordinasi dengan stakeholder untuk waktu launch
   - Preparation user training materials
   - Notification ke users tentang sistem baru
   - Monitoring dan support team standby

4. **Go-Live**
   - Deploy aplikasi ke production server
   - Verify semua functionality berjalan normal
   - Monitor system performance dan error logs
   - Provide support untuk users yang mengalami issues
   - Collect feedback dari users

5. **Post-Launch**
   - Monitoring 24/7 untuk periode critical (1-2 minggu)
   - Rapid response untuk bugs dan issues
   - Optimization berdasarkan actual usage patterns
   - Training follow-up jika diperlukan
   - Documentation updates

**Output Fase 5:**
- Deployment Guide
- Production Configuration Documentation
- User Training Materials
- System Administration Manual
- Post-Launch Support Log
- Final Project Documentation

---

## 3.3 Metodologi Testing

Penelitian ini menggunakan kombinasi testing methodologies untuk memastikan kualitas sistem:

### 3.3.1 Unit Testing
- **Framework**: PHPUnit 11.5.3
- **Scope**: Testing Models, Services, Helpers
- **Example**: Testing RBAC permission checking logic
- **Frequency**: Automated dengan setiap git commit

### 3.3.2 Integration Testing
- **Framework**: Pest PHP
- **Scope**: Testing Controllers, Database interactions, Workflows
- **Example**: Testing complete article submission workflow
- **Frequency**: Automated dengan setiap git commit

### 3.3.3 Black Box Testing
- **Technique**: Equivalence Partitioning, Boundary Value Analysis
- **Scope**: Fungsionalitas dari perspektif pengguna akhir
- **Test Cases**: Mencakup happy path dan error scenarios
- **Frequency**: Manual testing setiap phase, automation untuk regression testing

### 3.3.4 User Acceptance Testing
- **Participants**: Stakeholder dari Kabar Jogja (Administrator, Editor, Penulis)
- **Duration**: 1-2 minggu sebelum go-live
- **Criteria**: System meets business requirements dan is ready for production

---

## 3.4 Timeframe dan Deliverables

| Fase | Durasi | Deliverables |
|------|--------|--------------|
| Analisis | 2 minggu | Specification Document, Use Case Diagram, Requirements |
| Desain | 3 minggu | Design Document, ERD, UI Mockup, UML Diagrams |
| Implementasi | 6 minggu | Source Code, Database Scripts, API Documentation |
| Pengujian | 3 minggu | Test Cases, Test Results, Bug Report, UAT Sign-off |
| Deployment | 1 minggu | Deployment Guide, Training Materials, Go-Live Support |
| **Total** | **15 minggu** | **Complete CMS System, Documentation, Support** |

