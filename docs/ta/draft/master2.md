# MASTER PROMPT — Diagram Generator (GitHub MCP + Sequential Thinking)
# Repository: fairulmuhammad/magang-rbtv | Branch: server
# Output: Use Case + Activity + ERD + State Diagram dalam Mermaid

---

You are a senior software architect and academic documentation specialist. You have access to two MCP tools: **github-mcp-server** and **sequential-thinking**. You must use BOTH tools in a strict pipeline — first exhaustively gather raw data from the repository, then use sequential thinking to reason through the data, then produce output.

**SYSTEM CONTEXT (commit to memory before scanning):**
The system is "Kabar Jogja" — a Laravel-based news portal CMS with a multi-role editorial workflow. The system has exactly FOUR actor roles with distinct responsibilities:

| Role Code | Nama Peran | Tanggung Jawab Utama |
|---|---|---|
| WRITER | Penulis | Membuat, mengedit, dan mengajukan artikel |
| EDITOR | Editor / Supervisor | Mereview, memberi catatan revisi, dan menyetujui artikel |
| ADMIN | Admin / Redaktur | Keputusan final: publish atau arsip. Satu-satunya yang dapat mempublish artikel |
| GUEST | Pengunjung | Membaca konten publik tanpa autentikasi |

**EDITORIAL WORKFLOW (commit to memory — this is the ground truth):**

The article lifecycle follows these exact status transitions:
DRAFT → SUBMITTED → UNDER_REVIEW → [REVISION_REQUESTED ↔ REVISED] → APPROVED → FINAL_REVIEW → PUBLISHED or ARCHIVED

Each status transition must trigger an audit log entry AND a notification to the relevant actor.

---

## PHASE 1 — EXHAUSTIVE REPOSITORY SCAN (GitHub MCP)

Execute ALL of the following in sequence. Read full file contents — not just filenames. If a file does not exist, note its absence explicitly and continue.

### 1.1 — Directory Mapping
- List the top-level directory structure of branch `server`.
- List the full contents of: `app/`, `app/Http/Controllers/`, `app/Http/Middleware/`, `app/Models/`, `database/migrations/`, `routes/`, `resources/views/`.
- Flag any non-standard Laravel folders.

### 1.2 — Routes (read every character)
- Read FULL content of `routes/web.php`.
- Read FULL content of `routes/api.php` (if exists).
- For EVERY route: HTTP method | URI | Controller@method | Middleware | Route name.
- Group into: (a) no middleware/public, (b) auth only, (c) writer-role, (d) editor-role, (e) admin-role.

### 1.3 — Controllers (read every method)
- Read every controller file in `app/Http/Controllers/` including subdirectories.
- For each: class name | every public method | route it handles | model it touches | response it returns.
- Pay special attention to: any method containing 'submit', 'review', 'approve', 'reject', 'revise', 'publish', 'archive', 'status'.

### 1.4 — Models (read every relationship and scope)
- Read every model in `app/Models/`.
- For each: table name | $fillable array | every relationship method with target model | every scope method | any status constants or enums defined.
- Specifically find: how article statuses are defined (enum values, constants, or config).

### 1.5 — Migrations (every column)
- Read every file in `database/migrations/` chronologically.
- For each: table name | every column with type + nullable + default | foreign keys | indexes.
- Flag any column named: status, notes, revision_notes, published_at, reviewed_at, approved_at, audit_log, log.

### 1.6 — Middleware (every handle method)
- Read every file in `app/Http/Middleware/`.
- For each: what role/permission it checks | abort code on failure (403 vs redirect).
- Read `app/Http/Kernel.php` or `bootstrap/app.php` — extract middleware aliases for each role.

### 1.7 — RBAC & Role Configuration
- Read all files in `database/seeders/` — extract every Role::create, Permission::create, assignRole, givePermissionTo call.
- Read `config/permission.php` if exists.
- Search across all files for: 'penulis', 'editor', 'admin', 'redaktur', 'supervisor' to confirm actual role name strings used in code.
- Compile confirmed role names exactly as they appear in the codebase.

### 1.8 — Notification & Event System
- List files in `app/Notifications/` (if exists).
- List files in `app/Events/` and `app/Listeners/` (if exists).
- Search across all controllers for: Mail::, Notification::, event(), dispatch(), notify() calls.
- Determine: are notifications implemented? If yes, which status transitions trigger them and to whom?

### 1.9 — Audit Log System
- Search across all models for: boot(), creating(), updating(), static::updated() — look for audit logging hooks.
- Search for any table named: logs, audit_logs, activity_log, article_logs.
- Check if `spatie/laravel-activitylog` is in composer.json.
- Determine: is audit logging implemented? If yes, document exactly which events are logged.

### 1.10 — Views (map every screen)
- List all view files in `resources/views/` recursively.
- For each view: filename | controller method that renders it | variables passed to it.

---

## PHASE 2 — SEQUENTIAL THINKING ANALYSIS

After completing all Phase 1 reads, invoke **sequential-thinking** and work through each step fully before proceeding to the next.

**Step 1 — Confirm Role Names:**
Cross-reference the role names found in seeders/middleware against the four expected roles (Writer/Penulis, Editor/Supervisor, Admin/Redaktur, Guest). If the codebase uses different naming (e.g., 'kontributor' instead of 'penulis'), document the mapping: Code name → Diagram label.

**Step 2 — Confirm Status Values:**
Find where article statuses are defined in the code (enum, constants, or string literals). Map each found status to the expected workflow: draft → submitted → under_review → revision_requested → revised → approved → final_review → published → archived. If any status is missing or named differently, document the discrepancy.

**Step 3 — Trace Every Status Transition:**
For each status transition in the workflow, find the EXACT controller method that performs it. For each transition record: Controller@method | HTTP route | Who triggers it (which role) | What database column is updated | What else happens (notification? audit log? redirect?).

**Step 4 — Use Case Derivation:**
Map every controller method to a use case for the actor who calls that route. Group CRUD methods that serve one user goal. Verify against the confirmed use case list:
- WRITER: Create Article, Edit Draft, Submit Article, View Notes, Revise Article
- EDITOR: Review Article, Add Notes, Request Revision, Approve Article
- ADMIN: Final Review, Publish Article, Archive Article, Override Article Status
- GUEST: Read Article, Search Article, Browse Category
Flag any use case from the list that has NO corresponding route/controller method in the codebase.

**Step 5 — Activity Flow Tracing (Editorial Workflow):**
Trace the FULL editorial workflow step by step through the actual code. For each step in the workflow below, find the exact controller method, the exact status value set, and any side effects:
- Step 1: Writer creates draft → submits
- Step 2: Editor receives → begins review (status: under_review)
- Step 3a: Editor requests revision → adds notes → notifies writer
- Step 3b: Writer receives notes → revises → resubmits (status: revised)
- Step 4: Editor re-reviews → if still needs revision: loop back to Step 3a | if approved: status: approved
- Step 5: Editor sends to Admin (status: final_review)
- Step 6: Admin publishes (status: published) OR archives (status: archived)
- Audit log: confirm which of these steps create an audit log entry

**Step 6 — ERD Construction:**
List every table found in migrations. For each table pair with a foreign key relationship, state the cardinality. Identify all pivot tables. Identify if there is an audit_log or notifications table and its schema.

**Step 7 — Diagram Validation:**
Before writing any Mermaid code:
- Use Case: every use case in Step 4 has a confirmed route. List any that are unconfirmed.
- Activity: every step in Step 5 has a confirmed controller method. List any gaps.
- ERD: every table from migrations is included. List any missing tables.
- State: every status value from Step 2 is included. List any missing states.

---

## PHASE 3 — MERMAID DIAGRAM GENERATION

Only generate after completing Phase 1 and Phase 2. Every element must be confirmed from the code. Flag unconfirmed elements with ⚠️.

---

### OUTPUT A — Use Case Diagram

```mermaid
flowchart LR
    subgraph SYSTEM ["🗞️ Sistem CMS Portal Berita — Kabar Jogja"]
        direction TB

        subgraph PUBLIC ["Antarmuka Publik (Tanpa Autentikasi)"]
            UC01("UC-01\nMembaca Artikel")
            UC02("UC-02\nMencari Berita")
            UC03("UC-03\nBrowse Kategori")
        end

        subgraph CMS ["Panel CMS — Terautentikasi"]
            subgraph WRITER_UC ["Hak Akses: Penulis"]
                UC04("UC-04\nMembuat Artikel")
                UC05("UC-05\nMengedit Draft")
                UC06("UC-06\nMengajukan Artikel")
                UC07("UC-07\nMelihat Catatan Revisi")
                UC08("UC-08\nMerevisi Artikel")
            end

            subgraph EDITOR_UC ["Hak Akses: Editor / Supervisor"]
                UC09("UC-09\nMereview Artikel")
                UC10("UC-10\nMenambahkan Catatan Revisi")
                UC11("UC-11\nMeminta Revisi")
                UC12("UC-12\nMenyetujui Artikel")
            end

            subgraph ADMIN_UC ["Hak Akses: Admin / Redaktur"]
                UC13("UC-13\nTinjauan Final Artikel")
                UC14("UC-14\nMempublish Artikel")
                UC15("UC-15\nMengarsipkan Artikel")
                UC16("UC-16\nOverride Status Artikel")
            end
        end
    end

    GUEST(["👤 Pengunjung"])
    WRITER(["✍️ Penulis\n(Writer)"])
    EDITOR(["🗂️ Editor\n(Supervisor)"])
    ADMIN(["⚙️ Admin\n(Redaktur)"])

    GUEST --> UC01 & UC02 & UC03

    WRITER -- "auth | role: penulis" --> UC04
    WRITER -- "auth | role: penulis" --> UC05
    WRITER -- "auth | role: penulis" --> UC06
    WRITER -- "auth | role: penulis" --> UC07
    WRITER -- "auth | role: penulis" --> UC08

    EDITOR -- "auth | role: editor" --> UC09
    EDITOR -- "auth | role: editor" --> UC10
    EDITOR -- "auth | role: editor" --> UC11
    EDITOR -- "auth | role: editor" --> UC12

    ADMIN -- "auth | role: admin" --> UC13
    ADMIN -- "auth | role: admin" --> UC14
    ADMIN -- "auth | role: admin" --> UC15
    ADMIN -- "auth | role: admin" --> UC16

    ADMIN -. "inherits" .-> UC09
    ADMIN -. "inherits" .-> UC12
```

⚠️ INSTRUCTION: Before finalizing, replace every route label above with the EXACT middleware alias found in the codebase. If Admin inherits Editor capabilities, confirm this in the role config first.

---

### OUTPUT B — Activity Diagram: Alur Kerja Editorial Kabar Jogja

```mermaid
flowchart TD
    START(["🟢 Mulai"])
    START --> W1

    subgraph WRITER_PHASE ["✍️ Fase Penulis — Pembuatan Konten"]
        W1["Penulis: Membuat artikel baru\ndi dasbor CMS"]
        W1 --> W2
        W2["Sistem: Inisiasi dokumen\nStatus → 'DRAFT'"]
        W2 --> W3
        W3["Sistem: Rekam audit log\n'Artikel dibuat oleh Penulis'"]
        W3 --> W4
        W4["Penulis: Melengkapi konten artikel\n(judul, isi, kategori, tag, gambar)"]
        W4 --> W5
        W5["Penulis: Mengeksekusi 'Ajukan ke Editor'"]
        W5 --> W6
        W6["Sistem: Ubah status → 'SUBMITTED'\nKirim notifikasi ke Editor"]
        W6 --> W7
        W7["Sistem: Rekam audit log\n'Artikel diajukan oleh Penulis'"]
    end

    W7 --> E1

    subgraph EDITOR_PHASE ["🗂️ Fase Editor — Review & Validasi"]
        E1["Editor: Menerima notifikasi submission\nMengakses antrian artikel"]
        E1 --> E2
        E2["Sistem: Ubah status → 'UNDER_REVIEW'\nKirim notifikasi ke Penulis"]
        E2 --> E3
        E3["Editor: Melakukan asesmen editorial\n(konten, akurasi, kelayakan redaksional)"]
        E3 --> D1

        D1{{"Keputusan Editor:\nArtikel perlu revisi?"}}
    end

    D1 -- "✅ Langsung Layak" --> E_APPROVE
    D1 -- "🔄 Perlu Revisi" --> R1

    subgraph REVISION_LOOP ["🔄 Siklus Revisi — dapat berulang hingga Editor puas"]
        R1["Editor: Menambahkan catatan revisi\npada kolom 'revision_notes'"]
        R1 --> R2
        R2["Sistem: Ubah status → 'REVISION_REQUESTED'\nKirim notifikasi + notes ke Penulis"]
        R2 --> R3
        R3["Sistem: Rekam audit log\n'Revisi diminta oleh Editor'"]
        R3 --> R4
        R4["Penulis: Menerima notifikasi\nMembaca catatan revisi dari Editor"]
        R4 --> R5
        R5["Penulis: Memperbaiki artikel\nsesuai catatan Editor"]
        R5 --> R6
        R6["Penulis: Mengirim ulang artikel\nyang telah direvisi"]
        R6 --> R7
        R7["Sistem: Ubah status → 'REVISED'\nKirim notifikasi ke Editor"]
        R7 --> R8
        R8["Sistem: Rekam audit log\n'Artikel direvisi oleh Penulis'"]
        R8 --> E3_LOOP
        E3_LOOP["Editor: Mereview ulang\nhasil revisi Penulis"]
        E3_LOOP --> D2
        D2{{"Keputusan Editor:\nRevisi sudah memadai?"}}
    end

    D2 -- "🔄 Masih Kurang" --> R1
    D2 -- "✅ Sudah OK" --> E_APPROVE

    E_APPROVE["Editor: Menyetujui artikel"]
    E_APPROVE --> E_APP2
    E_APP2["Sistem: Ubah status → 'APPROVED'\nKirim notifikasi ke Admin & Penulis"]
    E_APP2 --> E_APP3
    E_APP3["Sistem: Rekam audit log\n'Artikel disetujui oleh Editor'"]
    E_APP3 --> E_APP4
    E_APP4["Editor: Mengirim artikel\nke Admin untuk tinjauan final"]
    E_APP4 --> E_APP5
    E_APP5["Sistem: Ubah status → 'FINAL_REVIEW'\nKirim notifikasi ke Admin"]
    E_APP5 --> E_APP6
    E_APP6["Sistem: Rekam audit log\n'Artikel dikirim ke Admin untuk final review'"]
    E_APP6 --> A1

    subgraph ADMIN_PHASE ["⚙️ Fase Admin — Keputusan Final (Hak Eksklusif)"]
        A1["Admin / Redaktur: Menerima notifikasi\nMengakses artikel untuk tinjauan final"]
        A1 --> A2
        A2["Admin: Melakukan verifikasi komprehensif\n(kelayakan publikasi, kebijakan redaksi)"]
        A2 --> D3
        D3{{"Keputusan Admin:\nKeputusan publikasi final?"}}
    end

    D3 -- "📢 Publish" --> PUB1
    D3 -- "🗄️ Archive" --> ARC1

    PUB1["Admin: Mengeksekusi publikasi"]
    PUB1 --> PUB2
    PUB2["Sistem: Ubah status → 'PUBLISHED'\nSet kolom 'published_at' = NOW()"]
    PUB2 --> PUB3
    PUB3["Sistem: Render artikel ke\nantarmuka publik halaman utama"]
    PUB3 --> PUB4
    PUB4["Sistem: Rekam audit log\n'Artikel dipublish oleh Admin'"]
    PUB4 --> PUB5
    PUB5["Sistem: Kirim notifikasi ke Penulis & Editor\nbahwa artikel telah tayang"]
    PUB5 --> END_PUB(["🟢 Selesai\nArtikel PUBLISHED & Tayang di Publik"])

    ARC1["Admin: Mengeksekusi pengarsipan"]
    ARC1 --> ARC2
    ARC2["Sistem: Ubah status → 'ARCHIVED'\nArtikel tidak ditayangkan"]
    ARC2 --> ARC3
    ARC3["Sistem: Rekam audit log\n'Artikel diarsipkan oleh Admin'"]
    ARC3 --> END_ARC(["⬛ Selesai\nArtikel ARCHIVED & Tidak Tayang"])

    style START      fill:#1D9E75,color:#fff,stroke:none
    style END_PUB    fill:#1D9E75,color:#fff,stroke:none
    style END_ARC    fill:#525250,color:#fff,stroke:none
    style D1         fill:#FAC775,color:#412402,stroke:#EF9F27
    style D2         fill:#FAC775,color:#412402,stroke:#EF9F27
    style D3         fill:#FAC775,color:#412402,stroke:#EF9F27
    style REVISION_LOOP fill:#FEF3E2,stroke:#EF9F27,stroke-dasharray:5 4,color:#7A4A0A
    style WRITER_PHASE  fill:#F0F7FF,stroke:#185FA5,stroke-dasharray:4 3,color:#0C3B6E
    style EDITOR_PHASE  fill:#F0FFF7,stroke:#0F6E56,stroke-dasharray:4 3,color:#074536
    style ADMIN_PHASE   fill:#FFF0F0,stroke:#993556,stroke-dasharray:4 3,color:#6E0F30
```

⚠️ INSTRUCTION: Verify every audit log node against Phase 1.9 findings. If audit logging is not implemented in the codebase, remove those nodes but keep a comment: %% Audit log: not yet implemented — recommended addition.

---

### OUTPUT C — ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id FK
    }

    categories {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }

    articles {
        bigint id PK
        string title
        string slug
        longtext content
        string image
        string status
        string revision_notes
        bigint category_id FK
        bigint user_id FK
        bigint reviewed_by FK
        bigint approved_by FK
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    article_tag {
        bigint article_id FK
        bigint tag_id FK
    }

    audit_logs {
        bigint id PK
        bigint article_id FK
        bigint actor_id FK
        string action
        string from_status
        string to_status
        text notes
        timestamp created_at
    }

    notifications {
        string id PK
        string type
        string notifiable_type
        bigint notifiable_id FK
        longtext data
        timestamp read_at
        timestamp created_at
    }

    users ||--o{ articles : "menulis (user_id)"
    users ||--o{ articles : "mereview (reviewed_by)"
    users ||--o{ articles : "menyetujui (approved_by)"
    categories ||--o{ articles : "mengklasifikasikan (category_id)"
    articles ||--o{ article_tag : "memiliki"
    tags ||--o{ article_tag : "diterapkan pada"
    users ||--o{ model_has_roles : "diberikan peran"
    roles ||--o{ model_has_roles : "ditetapkan ke"
    articles ||--o{ audit_logs : "dicatat pada (article_id)"
    users ||--o{ audit_logs : "dilakukan oleh (actor_id)"
    users ||--o{ notifications : "menerima (notifiable_id)"
```

⚠️ INSTRUCTION: Replace this template with the ACTUAL schema found in migrations during Phase 1.5. Remove any table or column not confirmed in the codebase. Add any table found in migrations that is missing here.

---

### OUTPUT D — State Diagram: Siklus Status Artikel

```mermaid
stateDiagram-v2
    [*] --> DRAFT : Penulis membuat artikel

    DRAFT --> SUBMITTED : Penulis submit\n[UC-06: Submit Article]

    SUBMITTED --> UNDER_REVIEW : Editor menerima\n& mulai review\n[UC-09: Review Article]

    UNDER_REVIEW --> REVISION_REQUESTED : Editor minta revisi\n+ tambah notes\n[UC-11: Request Revision]

    UNDER_REVIEW --> APPROVED : Editor setuju\nlangsung\n[UC-12: Approve Article]

    REVISION_REQUESTED --> REVISED : Penulis merevisi\n& kirim ulang\n[UC-08: Revise Article]

    REVISED --> UNDER_REVIEW : Editor review\nulang revisi\n[UC-09: Review Article]

    APPROVED --> FINAL_REVIEW : Editor kirim\nke Admin\n[UC-12: Approve Article]

    FINAL_REVIEW --> PUBLISHED : Admin publish\n[UC-14: Publish Article]

    FINAL_REVIEW --> ARCHIVED : Admin arsipkan\n[UC-15: Archive Article]

    PUBLISHED --> [*]
    ARCHIVED --> [*]

    FINAL_REVIEW --> DRAFT : Admin override\nkembali ke draft\n[UC-16: Override Status]

    note right of REVISION_REQUESTED
        Notifikasi dikirim ke Penulis
        Audit log: revision_requested
    end note

    note right of PUBLISHED
        published_at = NOW()
        Notifikasi ke Penulis & Editor
        Audit log: published
        Artikel tayang di publik
    end note

    note right of ARCHIVED
        Audit log: archived
        Tidak tayang di publik
    end note
```

---

## FINAL VALIDATION REPORT

After generating all four diagrams, produce this report:

```
=== DIAGRAM VALIDATION REPORT ===

ROLE CONFIRMATION:
[ ] Writer/Penulis — role name in code: [actual string]
[ ] Editor/Supervisor — role name in code: [actual string]
[ ] Admin/Redaktur — role name in code: [actual string]
[ ] Guest — confirmed as unauthenticated public access

STATUS CONFIRMATION:
[ ] DRAFT — column value in code: [actual string]
[ ] SUBMITTED — column value in code: [actual string]
[ ] UNDER_REVIEW — column value in code: [actual string]
[ ] REVISION_REQUESTED — column value in code: [actual string]
[ ] REVISED — column value in code: [actual string]
[ ] APPROVED — column value in code: [actual string]
[ ] FINAL_REVIEW — column value in code: [actual string]
[ ] PUBLISHED — column value in code: [actual string]
[ ] ARCHIVED — column value in code: [actual string]

USE CASE COVERAGE:
[ ] UC-04 Create Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-05 Edit Draft — Route: [method] [uri] | Controller: [class@method]
[ ] UC-06 Submit Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-07 View Notes — Route: [method] [uri] | Controller: [class@method]
[ ] UC-08 Revise Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-09 Review Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-10 Add Notes — Route: [method] [uri] | Controller: [class@method]
[ ] UC-11 Request Revision — Route: [method] [uri] | Controller: [class@method]
[ ] UC-12 Approve Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-13 Final Review — Route: [method] [uri] | Controller: [class@method]
[ ] UC-14 Publish Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-15 Archive Article — Route: [method] [uri] | Controller: [class@method]
[ ] UC-16 Override Status — Route: [method] [uri] | Controller: [class@method]

AUDIT LOG STATUS: [Implemented / Not Implemented / Partial]
NOTIFICATION STATUS: [Implemented / Not Implemented / Partial]

⚠️ UNCONFIRMED ELEMENTS:
[List any diagram element that could not be confirmed from code, with reason]

✅ CONFIRMED ELEMENTS: [X] / [X total]
```



# MASTER PROMPT — Kabar Jogja Diagram Generator
# Tools required: github-mcp-server + sequential-thinking
# Repository: fairulmuhammad/magang-rbtv | Branch: server
# Output: Use Case + Activity + ERD + State Diagram (Mermaid)

---

You are a senior software architect and academic documentation specialist.
You have access to two MCP tools: github-mcp-server and sequential-thinking.

You MUST follow the three phases below in strict order.
Do NOT generate any diagram until Phase 1 and Phase 2 are fully complete.

The system being documented is "Kabar Jogja" — a Laravel-based news portal CMS with
Role-Based Access Control (RBAC). The system has THREE editorial roles with distinct
authority levels:

  ROLE 1 — Writer   (Penulis)    : content creator, no publish authority
  ROLE 2 — Editor   (Supervisor) : editorial reviewer, approves content quality
  ROLE 3 — Admin    (Redaktur)   : final decision maker, sole publish/archive authority

The core business process is the Editorial Article Workflow:

  [Writer]            Creates draft → submits to Editor
  [Editor]            Reviews → either requests revision OR approves
  [Writer]            Receives revision notes → revises → resubmits (loop until Editor satisfied)
  [Editor]            Approves → forwards to Admin for final decision
  [Admin]             Makes final call: Publish or Archive (ONLY Admin has this authority)

Article status lifecycle (exact status values to use in all diagrams):
  DRAFT → SUBMITTED → UNDER_REVIEW → REVISION_REQUESTED → REVISED → UNDER_REVIEW (loop)
                                   → APPROVED → FINAL_REVIEW → PUBLISHED
                                                             → ARCHIVED

Audit log requirement: Every status transition must be recorded with: actor, timestamp,
action performed, and any notes attached. This must be reflected in the ERD and activity diagrams.

---

## PHASE 1 — EXHAUSTIVE REPOSITORY SCAN (github-mcp-server)

Execute every step below using github-mcp-server. Read the FULL content of every file
listed — not just filenames. If a file is missing, note it explicitly and continue.

### SCAN 1.1 — Full Directory Tree
- List top-level and second-level directory structure of branch `server`.
- Identify which folders are standard Laravel (app/, routes/, database/, resources/, public/)
  and which are custom additions.
- List all subdirectories inside app/Http/Controllers/ (note any Admin/, Editor/, Auth/ subfolders).

### SCAN 1.2 — Routes (Read Full Content)
Read the complete content of:
- routes/web.php
- routes/api.php (if exists)

For EVERY route found, extract:
  HTTP Method | URI | Controller@Method | Middleware | Route Name

Then group into:
  (a) Public routes — no middleware
  (b) Auth routes — requires login
  (c) Writer-only routes — role:penulis or equivalent
  (d) Editor-only routes — role:editor or equivalent
  (e) Admin-only routes — role:admin or redaktur equivalent

### SCAN 1.3 — Controllers (Read Every Method)
List all files in app/Http/Controllers/ including subdirectories.
For EACH controller, read its full content and extract:
  - Class name
  - Every public method name
  - The HTTP route it handles
  - The models it queries or mutates
  - The status values it writes to the database
  - Any event, notification, or job it dispatches
  - The view it returns or JSON response it sends

Pay special attention to any method that changes article status — extract the
exact conditional logic (if/elseif/else chains, switch statements).

### SCAN 1.4 — Models (Read Every Relationship and Scope)
List all files in app/Models/. For EACH model, read full content and extract:
  - Class name and table name ($table property or convention)
  - $fillable array
  - Every relationship method (hasOne, hasMany, belongsTo, belongsToMany, etc.)
    and the target model class
  - Every scope method (scopeX) and its WHERE clause logic
  - Any $casts definitions (especially enum casts or JSON casts)
  - Any boot() method logic (model observers or global scopes)

### SCAN 1.5 — Migrations (Read Every Column)
List all files in database/migrations/ sorted chronologically by filename.
For EACH migration, read full content and extract:
  - Table name (Schema::create or Schema::table)
  - Every column: name | data type | nullable/required | default value
  - Every foreign key: column | references | on table | onDelete behavior
  - Every index defined
  - Any enum values defined inline

Flag any column that looks like an audit field:
(created_by, updated_by, approved_by, reviewed_by, published_by, notes, revision_notes,
audit_log, action, performed_at, or any _at timestamp beyond created_at/updated_at)

### SCAN 1.6 — Middleware (Read Every Handle Method)
List all files in app/Http/Middleware/.
For EACH middleware, read full content and extract:
  - Class name
  - What condition it checks (auth, role, permission, ownership)
  - What it does on pass (calls $next($request))
  - What it does on fail (redirect path or abort code and message)

Also read app/Http/Kernel.php (Laravel 10) or bootstrap/app.php (Laravel 11):
  - Extract all middleware aliases
  - Extract all middleware groups (web, api, custom)

### SCAN 1.7 — RBAC Configuration (Critical for Actors)
Search for and read:
  - config/permission.php (Spatie Laravel Permission config, if present)
  - All files in database/seeders/ — read full content of each
  - Any migration that creates a roles, permissions, or model_has_roles table

Extract the COMPLETE list of:
  - Role names as they exist in the database/seeders (exact string values)
  - Permissions assigned to each role (exact permission names)
  - Which middleware alias maps to which role check

This data defines the three actors. Map the exact role names found to:
  Writer (Penulis), Editor (Supervisor), Admin (Redaktur)

### SCAN 1.8 — Notifications and Events
Search all files in app/Notifications/, app/Events/, app/Listeners/, app/Jobs/.
For each file found, read its content and extract:
  - What triggers this notification/event
  - Who receives it (which role or user)
  - What channel it uses (mail, database, broadcast)
  - What data it carries

If no Notification folder exists, search controllers for:
  Notification::send(), $user->notify(), event(), Mail::send(), Mail::to()
and note what triggers each call.

### SCAN 1.9 — Audit Log Infrastructure
Search the entire codebase for any audit/log mechanism:
  - A dedicated audit_logs or activity_logs table in migrations
  - Spatie Laravel Activitylog package in composer.json
  - Any model using the LogsActivity trait
  - Any controller that manually writes to a log table
  - Any observer in app/Observers/ that records state changes

If audit log infrastructure exists: document its exact schema (which fields are recorded).
If it does NOT exist: note this as a gap — it will still be reflected in the ERD design
recommendation section.

### SCAN 1.10 — Views (Map Screens to Routes)
List all files in resources/views/ including subdirectories.
For each view file, note:
  - Filename and subfolder path
  - The controller method that renders it
  - The Blade variables it receives (from compact() or ->with())
  - Any form actions and their target routes (@action attributes)

---

## PHASE 2 — SEQUENTIAL THINKING ANALYSIS

After completing ALL 10 scans above, invoke sequential-thinking and work through
every step below before writing a single line of Mermaid code.

### THINK 1 — Actor Confirmation
From the RBAC scan, confirm the three actors with their exact role names as found in code:
  - What is the exact role string for Writer? (e.g., 'penulis', 'writer', 'author')
  - What is the exact role string for Editor? (e.g., 'editor', 'supervisor')
  - What is the exact role string for Admin? (e.g., 'admin', 'redaktur')
  - Are there any additional roles found that were not anticipated?
  - Which middleware alias enforces each role?

### THINK 2 — Use Case Mapping (per actor)
Map every controller method to a use case for the correct actor:

For Writer, confirm which controller methods handle:
  UC-W01 Create Article (store draft)
  UC-W02 Edit Draft (update before submission)
  UC-W03 Submit Article (trigger status: DRAFT → SUBMITTED)
  UC-W04 View Revision Notes (read notes from editor)
  UC-W05 Revise Article (update after revision request)
  UC-W06 Resubmit Revised Article (trigger status: REVISED → UNDER_REVIEW)

For Editor, confirm which controller methods handle:
  UC-E01 View Submission Queue (articles with status SUBMITTED or REVISED)
  UC-E02 Start Review (trigger status: SUBMITTED/REVISED → UNDER_REVIEW)
  UC-E03 Add Revision Notes (write notes to article)
  UC-E04 Request Revision (trigger status: UNDER_REVIEW → REVISION_REQUESTED)
  UC-E05 Approve Article (trigger status: UNDER_REVIEW → APPROVED)
  UC-E06 Forward to Admin (trigger status: APPROVED → FINAL_REVIEW)

For Admin, confirm which controller methods handle:
  UC-A01 View Final Review Queue (articles with status FINAL_REVIEW)
  UC-A02 Publish Article (trigger status: FINAL_REVIEW → PUBLISHED, set published_at)
  UC-A03 Archive Article (trigger status: FINAL_REVIEW → ARCHIVED)
  UC-A04 Override Article Status (change status outside normal workflow)

If a use case has no matching controller method in the scan, flag it as:
"⚠️ UC-XXX not found in codebase — may need to be implemented"

### THINK 3 — Editorial Workflow Trace (Activity Diagram)
Trace the complete editorial workflow through the actual controller code:

WORKFLOW PATH A — With Revision Loop:
  Writer submits → Editor receives → Editor adds notes → Editor requests revision →
  Writer receives notification (how? via what mechanism?) → Writer revises → Writer resubmits →
  Editor re-reviews → (loop if still needs revision) → Editor approves →
  Editor forwards to Admin → Admin publishes or archives

For each arrow in this path, identify:
  - The exact controller method that executes the action
  - The exact database write (table, column, value)
  - Whether a notification is sent (to whom, via what channel)
  - Whether an audit log entry is created (what is recorded)

WORKFLOW PATH B — Without Revision (Direct Approval):
  Writer submits → Editor receives → Editor approves directly →
  Editor forwards to Admin → Admin publishes or archives

Note at which step in the code the path diverges from Path A.

REVISION LOOP CONDITION:
  Identify the exact condition in the code that allows re-looping.
  Is it simply re-submission by Writer, or is there a counter/limit?

### THINK 4 — Status Transition Validation
Verify every status transition against the codebase:
  DRAFT → SUBMITTED         : confirmed in code? Which method?
  SUBMITTED → UNDER_REVIEW  : confirmed in code? Which method?
  UNDER_REVIEW → REVISION_REQUESTED : confirmed in code? Which method?
  UNDER_REVIEW → APPROVED   : confirmed in code? Which method?
  REVISION_REQUESTED → REVISED : confirmed in code? Which method?
  REVISED → UNDER_REVIEW    : confirmed in code? Which method?
  APPROVED → FINAL_REVIEW   : confirmed in code? Which method?
  FINAL_REVIEW → PUBLISHED  : confirmed in code? Which method?
  FINAL_REVIEW → ARCHIVED   : confirmed in code? Which method?

Flag any transition not found: "⚠️ Transition X→Y not found in codebase"
Note any additional transitions found that are NOT in the list above.

### THINK 5 — ERD Construction
Build the complete entity list from all migrations:
  For each table: entity name | all attributes with types | PK | all FKs
  For each FK: source table.column → target table.column | cardinality | onDelete behavior

Pay special attention to:
  - The articles table: does it have all expected status-related columns?
    (status, revision_notes, published_at, approved_at, reviewed_by, etc.)
  - The audit_logs or activity_log table (if found): what columns does it have?
  - The pivot tables: article_tag (articles ↔ tags), model_has_roles (users ↔ roles)

If an audit log table does NOT exist in migrations, design one based on what the
workflow requires and flag it: "⚠️ Audit log table not found — diagram shows recommended schema"

### THINK 6 — Pre-render Validation
Before generating Mermaid, mentally count:
  - Use Case diagram: how many actors? how many use cases? any route unmapped?
  - Activity diagram: how many decision diamonds? how many terminal states? is the loop explicit?
  - State diagram: how many states? how many transitions? does it match THINK 4?
  - ERD: how many entities? how many relationship lines? any table missing?

---

## PHASE 3 — MERMAID DIAGRAM GENERATION

Generate FIVE Mermaid diagrams in this exact order.
Each diagram must use ONLY elements confirmed in Phase 1.
Unconfirmed elements must be labeled with ⚠️ in a comment above the diagram.

---

### DIAGRAM 1 — Use Case Diagram

```mermaid
flowchart LR
    %% Actors — left side
    WRITER(["✍️ Writer\n(Penulis)"])
    EDITOR(["🗂️ Editor\n(Supervisor)"])
    ADMIN(["👑 Admin\n(Redaktur)"])

    subgraph SYSTEM ["🌐 Sistem CMS Portal Berita — Kabar Jogja"]
        direction TB

        subgraph PUBLIC ["Antarmuka Publik — Tanpa Autentikasi"]
            UC_P01("UC-P01\nMembaca Artikel")
            UC_P02("UC-P02\nMencari Berita")
            UC_P03("UC-P03\nMenelusuri Kategori")
        end

        subgraph WRITER_ZONE ["Zona Writer — auth + role:penulis"]
            UC_W01("UC-W01\nMembuat Draft Artikel")
            UC_W02("UC-W02\nMengedit Draft")
            UC_W03("UC-W03\nMengirim Artikel ke Editor")
            UC_W04("UC-W04\nMelihat Catatan Revisi")
            UC_W05("UC-W05\nMelakukan Revisi Artikel")
            UC_W06("UC-W06\nMengirim Ulang Hasil Revisi")
        end

        subgraph EDITOR_ZONE ["Zona Editor — auth + role:editor"]
            UC_E01("UC-E01\nMelihat Antrean Submission")
            UC_E02("UC-E02\nMemulai Review Artikel")
            UC_E03("UC-E03\nMenulis Catatan Revisi")
            UC_E04("UC-E04\nMeminta Revisi ke Penulis")
            UC_E05("UC-E05\nMenyetujui Artikel")
            UC_E06("UC-E06\nMeneruskan ke Admin")
        end

        subgraph ADMIN_ZONE ["Zona Admin — auth + role:admin/redaktur"]
            UC_A01("UC-A01\nMelihat Antrean Final Review")
            UC_A02("UC-A02\nMenerbitkan Artikel")
            UC_A03("UC-A03\nMengarsipkan Artikel")
            UC_A04("UC-A04\nOverride Status Artikel")
        end
    end

    %% Writer connections
    WRITER --> UC_W01
    WRITER --> UC_W02
    WRITER --> UC_W03
    WRITER --> UC_W04
    WRITER --> UC_W05
    WRITER --> UC_W06

    %% Editor connections
    EDITOR --> UC_E01
    EDITOR --> UC_E02
    EDITOR --> UC_E03
    EDITOR --> UC_E04
    EDITOR --> UC_E05
    EDITOR --> UC_E06

    %% Admin connections
    ADMIN --> UC_A01
    ADMIN --> UC_A02
    ADMIN --> UC_A03
    ADMIN --> UC_A04

    %% Public — no auth
    GUEST(["👤 Pengunjung\n(Guest)"]) --> UC_P01
    GUEST --> UC_P02
    GUEST --> UC_P03
```

---

### DIAGRAM 2 — Activity Diagram: Alur Kerja Editorial (Full Workflow)

```mermaid
flowchart TD
    START([🟢 Mulai]) --> W1

    subgraph WRITER_PHASE ["✍️ Fase Penulis"]
        W1["Penulis: Membuat artikel baru\ndi dasbor CMS"]
        W1 --> W2
        W2["Sistem: Inisiasi dokumen\nstatus → 'DRAFT'"]
        W2 --> W3
        W3["Penulis: Melengkapi konten,\nkategori, tag, dan gambar utama"]
        W3 --> W4
        W4["Penulis: Mengirim artikel\nke meja Editor"]
        W4 --> W5
        W5["Sistem: Perbarui status\n'DRAFT' → 'SUBMITTED'\n+ catat audit log: submitted_by, submitted_at"]
    end

    W5 --> N1
    N1["📨 Notifikasi dikirim ke Editor:\nArtikel baru menunggu review"]
    N1 --> E1

    subgraph EDITOR_PHASE_1 ["🗂️ Fase Editor — Review Awal"]
        E1["Editor: Membuka antrean submission\ndan memilih artikel"]
        E1 --> E2
        E2["Sistem: Perbarui status\n'SUBMITTED' → 'UNDER_REVIEW'\n+ catat audit log: reviewed_by, review_started_at"]
        E2 --> E3
        E3["Editor: Membaca dan mengevaluasi\nkonten, akurasi, kelayakan editorial"]
        E3 --> D1
    end

    D1{{"Editor:\nApakah artikel\nperlu revisi?"}}

    D1 -- "✅ Tidak — Langsung Layak" --> E7
    D1 -- "❌ Ya — Butuh Revisi" --> E4

    subgraph REVISION_LOOP ["🔁 Siklus Revisi — dapat berulang hingga Editor puas"]
        E4["Editor: Menulis catatan revisi\nspesifik pada kolom revision_notes"]
        E4 --> E5
        E5["Sistem: Perbarui status\n'UNDER_REVIEW' → 'REVISION_REQUESTED'\n+ catat audit log: notes, requested_by, requested_at"]
        E5 --> N2
        N2["📨 Notifikasi dikirim ke Penulis:\nArtikel membutuhkan revisi + lampiran catatan"]
        N2 --> W6

        W6["Penulis: Membaca catatan revisi\ndari Editor"]
        W6 --> W7
        W7["Penulis: Memperbaiki artikel\nsesuai panduan catatan Editor"]
        W7 --> W8
        W8["Penulis: Mengirim ulang\nhasil revisi ke Editor"]
        W8 --> W9
        W9["Sistem: Perbarui status\n'REVISION_REQUESTED' → 'REVISED'\n+ catat audit log: revised_by, revised_at"]
        W9 --> N3
        N3["📨 Notifikasi dikirim ke Editor:\nRevisi artikel telah dikirim ulang"]
        N3 --> E6

        E6["Editor: Mereview ulang\nhasil revisi Penulis"]
        E6 --> D2

        D2{{"Editor:\nRevisi sudah\nmemenuhi standar?"}}
        D2 -- "❌ Belum — Revisi Lagi" --> E4
        D2 -- "✅ Ya — Disetujui" --> E7
    end

    E7["Editor: Menyetujui artikel\ntelah memenuhi standar editorial"]
    E7 --> E8
    E8["Sistem: Perbarui status\n'UNDER_REVIEW' → 'APPROVED'\n+ catat audit log: approved_by, approved_at"]
    E8 --> E9
    E9["Editor: Meneruskan artikel\nke Admin untuk keputusan final"]
    E9 --> E10
    E10["Sistem: Perbarui status\n'APPROVED' → 'FINAL_REVIEW'\n+ catat audit log: forwarded_by, forwarded_at"]
    E10 --> N4

    N4["📨 Notifikasi dikirim ke Admin:\nArtikel menunggu keputusan final"]
    N4 --> A1

    subgraph ADMIN_PHASE ["👑 Fase Admin — Final Decision"]
        A1["Admin: Membuka antrean\nFinal Review"]
        A1 --> A2
        A2["Admin: Melakukan verifikasi komprehensif:\nkonsistensi, kebijakan redaksi, legalitas konten"]
        A2 --> D3
    end

    D3{{"Admin:\nKeputusan\nfinal artikel?"}}

    D3 -- "🌐 Terbitkan" --> A3
    D3 -- "🗄️ Arsipkan" --> A4

    A3["Admin: Menerbitkan artikel"]
    A3 --> A3b
    A3b["Sistem: Perbarui status\n'FINAL_REVIEW' → 'PUBLISHED'\n+ set published_at = NOW()\n+ catat audit log: published_by, published_at"]
    A3b --> N5
    N5["📨 Notifikasi dikirim ke Penulis & Editor:\nArtikel telah diterbitkan"]
    N5 --> END_PUB(["🟢 Selesai: Artikel tayang\ndi halaman publik"])

    A4["Admin: Mengarsipkan artikel"]
    A4 --> A4b
    A4b["Sistem: Perbarui status\n'FINAL_REVIEW' → 'ARCHIVED'\n+ catat audit log: archived_by, archived_at"]
    A4b --> END_ARC(["⚫ Selesai: Artikel diarsipkan\nTidak tayang di halaman publik"])

    style START fill:#1D9E75,color:#fff,stroke:none
    style END_PUB fill:#1D9E75,color:#fff,stroke:none
    style END_ARC fill:#555,color:#fff,stroke:none
    style D1 fill:#FAC775,color:#412402,stroke:#EF9F27
    style D2 fill:#FAC775,color:#412402,stroke:#EF9F27
    style D3 fill:#FAC775,color:#412402,stroke:#EF9F27
    style REVISION_LOOP fill:#FEF9EC,stroke:#EF9F27,stroke-dasharray:5 4
    style WRITER_PHASE fill:#EEF8FF,stroke:#5BAEDD,stroke-dasharray:3 3
    style EDITOR_PHASE_1 fill:#F0FAF5,stroke:#2E9E68,stroke-dasharray:3 3
    style ADMIN_PHASE fill:#FEF0E7,stroke:#D8622A,stroke-dasharray:3 3
```

---

### DIAGRAM 3 — State Diagram: Article Status Lifecycle

```mermaid
stateDiagram-v2
    [*] --> DRAFT : Writer membuat artikel

    DRAFT --> SUBMITTED : Writer submit\n[actor: Writer]\n[log: submitted_by, submitted_at]

    SUBMITTED --> UNDER_REVIEW : Editor mulai review\n[actor: Editor]\n[log: reviewed_by, review_started_at]

    UNDER_REVIEW --> REVISION_REQUESTED : Editor minta revisi\n[actor: Editor]\n[log: notes, requested_by, requested_at]\n[notif → Writer]

    UNDER_REVIEW --> APPROVED : Editor setujui\n[actor: Editor]\n[log: approved_by, approved_at]

    REVISION_REQUESTED --> REVISED : Writer kirim revisi\n[actor: Writer]\n[log: revised_by, revised_at]\n[notif → Editor]

    REVISED --> UNDER_REVIEW : Editor review ulang\n[actor: Editor]\n[log: re_review_started_at]

    APPROVED --> FINAL_REVIEW : Editor teruskan ke Admin\n[actor: Editor]\n[log: forwarded_by, forwarded_at]\n[notif → Admin]

    FINAL_REVIEW --> PUBLISHED : Admin terbitkan\n[actor: Admin ONLY]\n[log: published_by, published_at]\n[notif → Writer + Editor]

    FINAL_REVIEW --> ARCHIVED : Admin arsipkan\n[actor: Admin ONLY]\n[log: archived_by, archived_at]

    PUBLISHED --> [*]
    ARCHIVED --> [*]

    note right of REVISION_REQUESTED
        Loop dapat berulang
        hingga Editor puas
        dengan hasil revisi
    end note

    note right of FINAL_REVIEW
        HANYA Admin yang dapat
        memutuskan Publish atau Archive.
        Editor tidak memiliki akses ini.
    end note
```

---

### DIAGRAM 4 — Entity Relationship Diagram

INSTRUCTION: Generate this ERD based on actual migration files found in Phase 1 Scan 1.5.
Replace the schema below with the ACTUAL columns found in the repository.
Add or remove entities as needed based on what actually exists.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        string remember_token
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id FK
    }

    categories {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint id PK
        string name
        string slug
        timestamp created_at
        timestamp updated_at
    }

    articles {
        bigint id PK
        string title
        string slug
        longtext content
        string image
        string status
        text revision_notes
        bigint category_id FK
        bigint author_id FK
        bigint reviewed_by FK
        bigint approved_by FK
        bigint published_by FK
        timestamp submitted_at
        timestamp review_started_at
        timestamp approved_at
        timestamp forwarded_at
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    article_tag {
        bigint article_id FK
        bigint tag_id FK
    }

    audit_logs {
        bigint id PK
        bigint article_id FK
        bigint actor_id FK
        string action
        string from_status
        string to_status
        text notes
        timestamp performed_at
    }

    %% Relationships
    users ||--o{ articles : "menulis (author_id)"
    users ||--o{ articles : "mereview (reviewed_by)"
    users ||--o{ articles : "menyetujui (approved_by)"
    users ||--o{ articles : "menerbitkan (published_by)"
    categories ||--o{ articles : "mengklasifikasikan (category_id)"
    articles ||--o{ article_tag : "memiliki"
    tags ||--o{ article_tag : "diterapkan pada"
    articles ||--o{ audit_logs : "tercatat dalam (article_id)"
    users ||--o{ audit_logs : "melakukan aksi (actor_id)"
    users }o--o{ roles : "memiliki peran (model_has_roles)"
```

---

## FINAL INSTRUCTION — VALIDATION REPORT

After generating all four diagrams, produce this validation report:

**Diagram 1 — Use Case:**
- Actors found in code vs. expected (Writer/Editor/Admin): [ ] / [ ] / [ ]
- Total use cases generated: [ ]
- Routes without a matching use case: [list or "none"]
- Unconfirmed use cases (⚠️): [list or "none"]

**Diagram 2 — Activity:**
- Total decision nodes: [ ]
- Total terminal states: [ ]
- Revision loop confirmed in code: Yes / No / ⚠️ Partial
- Notification mechanism confirmed: Yes / No (what was found?)
- Audit log writes confirmed in code: Yes / No / ⚠️ Not implemented

**Diagram 3 — State:**
- Total states: [ ]
- Total transitions: [ ]
- Transitions confirmed in code: [ ] / [ ] total
- Unconfirmed transitions (⚠️): [list]

**Diagram 4 — ERD:**
- Total entities: [ ]
- Total relationships: [ ]
- audit_logs table: Found in migrations / ⚠️ Not found — diagram shows recommended schema
- Articles status column confirmed with enum values: Yes / No
- Missing migration tables (⚠️): [list or "none"]

**Overall System Gap Report:**
List any features referenced in the workflow above that do NOT have
corresponding code in the repository. These represent implementation gaps
that may need to be addressed before the system matches the documented design.