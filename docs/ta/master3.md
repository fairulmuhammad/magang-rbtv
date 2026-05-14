# MASTER PROMPT — Kabar Jogja System Visualizer
# Tools: github-mcp-server + sequential-thinking
# Repository: fairulmuhammad/magang-rbtv | Branch: server
# Goal: Create clear diagrams showing WHO does WHAT in the news portal admin system

---

You are helping document a news portal CMS called "Kabar Jogja" built with Laravel.
You have two special tools: github-mcp-server (reads code) and sequential-thinking (helps you think step-by-step).

**The Big Picture:**
This is a news portal where THREE types of people work together to publish articles:

1. **Writer** (Penulis) — Creates articles but cannot publish them
2. **Editor** (Supervisor) — Reviews articles, requests improvements, and approves quality
3. **Admin** (Redaktur) — Makes the final decision: publish to website or archive

**How the workflow goes:**
Writer creates article → submits to Editor → Editor reviews → Editor either:
  - Asks Writer to fix something → Writer fixes → sends back to Editor (this can repeat)
  - OR approves it directly → sends to Admin
Admin decides: Publish on website OR Archive (not published)

**Important rule:** ONLY Admin can publish articles to the website. Writers and Editors cannot.

Your job: Scan the actual code in the repository and create diagrams that show:
- WHO can do WHAT in the system
- HOW an article moves through the review process
- WHAT status changes happen to an article
- HOW the database stores all this information

Follow the 3 phases below. Do NOT skip Phase 1 or Phase 2.

---

## PHASE 1 — READ EVERYTHING IN THE CODE (github-mcp-server)

You need to READ the full content of these files. Don't just list filenames — actually open and read each file completely. If a file doesn't exist, write that down and keep going.

### SCAN 1 — Folder Structure
Look at the repository structure. List all folders and note:
- Which folders are standard Laravel (app/, routes/, database/, resources/, public/)
- Which folders are custom (anything unusual or added specifically for this project)
- List what's inside app/Http/Controllers/ — are there Admin/, Editor/, or Writer/ folders?

### SCAN 2 — All Routes (WHO can access WHAT)
Read the COMPLETE content of:
- routes/web.php
- routes/api.php (if it exists)

For EVERY route you find, write down:
- What URL does it respond to? (like /articles, /admin/dashboard)
- What does it do? (show list, create new article, update status, etc.)
- WHO can access it? (public, logged in users, writer only, editor only, admin only)

Then organize routes into groups:
- Public routes (anyone can see)
- Writer-only routes (requires writer login)
- Editor-only routes (requires editor login)
- Admin-only routes (requires admin login)

### SCAN 3 — All Controllers (WHAT actions exist)
List all files in app/Http/Controllers/ including any subfolders.

For EACH controller file, read the whole thing and write down:
- What is this controller for? (articles? users? categories?)
- What actions can it do? (create, update, delete, change status, send notification, etc.)
- When it changes an article status, what does it change FROM and TO?
- Does it send any emails or notifications? To whom?
- Does it save a log/record of who did what?

### SCAN 4 — All Models (HOW things connect)
List all files in app/Models/.

For EACH model, read the full content and note:
- What database table does this represent? (articles, users, categories, etc.)
- What fields can be filled in? (title, content, status, etc.)
- How is it connected to other things?
  Example: "An article BELONGS TO one writer" or "An article HAS MANY comments"
- Are there any special status values defined? (draft, submitted, approved, published, etc.)

### SCAN 5 — All Database Tables (WHAT data gets stored)
List all migration files in database/migrations/ (they're dated, read them in order).

For EACH migration file, read it fully and extract:
- What table is being created?
- What columns/fields does it have? For each field write:
  - Field name (like: title, status, published_at)
  - Data type (text, number, date, true/false)
  - Can it be empty or must it have a value?
- Are there any connections to other tables? (foreign keys)
- Are there special tracking fields? (created_by, approved_by, published_at, etc.)

Look for any fields that track WHO did WHAT and WHEN:
- submitted_by, submitted_at
- reviewed_by, review_started_at
- approved_by, approved_at
- published_by, published_at
- notes, revision_notes
- Any "audit" or "log" or "activity" fields

### SCAN 6 — Access Control (WHO is allowed WHERE)
Read all files in app/Http/Middleware/.

For each middleware file, understand:
- What permission does it check? (is user logged in? is user an admin?)
- If check passes: user continues to their destination
- If check fails: what happens? (redirect to login? show error?)

Also read app/Http/Kernel.php or bootstrap/app.php to see:
- What are the named permission groups? (admin, editor, writer)
- Which routes use which permission groups?

### SCAN 7 — User Roles Setup (WHO has WHAT permissions)
Search for and read:
- config/permission.php (if it exists)
- All files in database/seeders/
- Any migration that creates roles, permissions, or model_has_roles tables

Extract:
- What are the EXACT role names in the database? (writer? penulis? author?)
- What permissions does each role have?
- Which role names map to: Writer, Editor, Admin

This tells us the THREE types of users in the system.

### SCAN 8 — Notifications (WHO gets notified WHEN)
Look in these folders: app/Notifications/, app/Events/, app/Listeners/, app/Jobs/

For each file found, read it and note:
- What triggers this notification? (article submitted? revision requested?)
- Who receives it? (writer? editor? admin?)
- How is it sent? (email? in-app message? browser notification?)

If those folders don't exist, search controllers for:
- Notification::send()
- $user->notify()
- Mail::send()
And note what triggers each notification.

### SCAN 9 — Activity Tracking (IS there a log of WHO did WHAT?)
Search the codebase for any logging/tracking system:
- Is there an audit_logs or activity_logs table in migrations?
- Is "Spatie Laravel Activitylog" package installed? (check composer.json)
- Are there any Observer files in app/Observers/?
- Do controllers manually write to a log table?

If you find a logging system:
- What information does it record? (who did it, what changed, when, any notes)

If you DON'T find one:
- Note that as a gap: "⚠️ No activity tracking found in code"

### SCAN 10 — Admin Screens (WHAT pages exist)
List all files in resources/views/ including subfolders.

For each view file:
- What page is this? (dashboard, article list, review queue, user management)
- Which controller shows this page?
- What data does it display? (list of articles, article details, user info)
- Are there forms? What do they submit to?

---

## PHASE 2 — THINK THROUGH WHAT YOU FOUND (sequential-thinking)

After you've read EVERYTHING in Phase 1, use the sequential-thinking tool to process it.
Work through these thinking steps ONE AT A TIME. Don't write any diagrams until you finish thinking.

### THINKING STEP 1 — Confirm the Three User Types
From all the role/permission files you read, figure out:
- What is the exact role name for Writer in the code? (penulis? writer? author?)
- What is the exact role name for Editor in the code? (editor? supervisor? reviewer?)
- What is the exact role name for Admin in the code? (admin? redaktur? publisher?)
- Did you find any OTHER roles that weren't expected?
- Which middleware protects each role's routes?

### THINKING STEP 2 — Map What Each User Type Can Do
Based on all the controllers and routes you read, list what each user type can actually do:

**Writer can:**
- Create new article (save as draft)
- Edit their own draft
- Submit article to editor for review
- See notes from editor about what to fix
- Revise article based on notes
- Resubmit revised article to editor

**Editor can:**
- See list of articles waiting for review
- Open and read an article to review it
- Write notes about what needs to be fixed
- Send article back to writer with notes
- Approve article as ready
- Send approved article to admin

**Admin can:**
- See list of articles in final review
- Publish article to the website
- Archive article (don't publish it)
- Change any article's status directly (override)

For EACH action above, confirm:
- Did you find the controller method that does this? Which one?
- If you DIDN'T find it in the code, mark it: "⚠️ Not found in code yet"

### THINKING STEP 3 — Trace the Article Journey (for the main diagram)
Follow the complete path of how an article goes from creation to publication:

**PATH WITH REVISIONS (the longer route):**
1. Writer creates article → saved with status "DRAFT"
2. Writer submits → status changes to "SUBMITTED"
3. Editor picks it up → status changes to "UNDER_REVIEW"
4. Editor sees problems → writes notes → status changes to "REVISION_REQUESTED"
5. Writer gets notification → sees notes → fixes article
6. Writer resubmits → status changes to "REVISED"
7. Editor reviews again → status back to "UNDER_REVIEW"
   (If still not good, loop back to step 4. Can repeat until Editor is happy.)
8. Editor approves → status changes to "APPROVED"
9. Editor forwards to Admin → status changes to "FINAL_REVIEW"
10. Admin makes decision → status changes to "PUBLISHED" or "ARCHIVED"

For EACH arrow above, identify from the code:
- Which controller method makes this happen?
- What line of code changes the status?
- Is a notification sent? To whom?
- Is a log entry created? What gets logged?

**PATH WITHOUT REVISIONS (direct approval):**
Same as above but Editor skips steps 4-7 and goes straight to approval.

### THINKING STEP 4 — Check All Status Changes
From all the controller code you read, verify each status transition exists:

- DRAFT → SUBMITTED (Writer submits) — found in code? which method?
- SUBMITTED → UNDER_REVIEW (Editor starts review) — found? which method?
- UNDER_REVIEW → REVISION_REQUESTED (Editor asks for fixes) — found? which method?
- REVISION_REQUESTED → REVISED (Writer resubmits) — found? which method?
- REVISED → UNDER_REVIEW (Editor reviews again) — found? which method?
- UNDER_REVIEW → APPROVED (Editor approves) — found? which method?
- APPROVED → FINAL_REVIEW (Editor sends to Admin) — found? which method?
- FINAL_REVIEW → PUBLISHED (Admin publishes) — found? which method?
- FINAL_REVIEW → ARCHIVED (Admin archives) — found? which method?

If any status change is NOT in the code, mark it: "⚠️ Status X→Y not found"

### THINKING STEP 5 — Build Database Picture
From all the migrations you read, create a complete picture:

For each table:
- Table name
- All fields with their types
- Which field is the unique ID (primary key)
- Which fields connect to other tables (foreign keys)

Pay special attention to the articles table:
- Does it have: status, revision_notes, published_at, approved_at, reviewed_by, published_by?
- If any are missing, note them

Is there an audit_logs or activity_log table?
- If YES: what fields does it have?
- If NO: note "⚠️ No audit log table found"

### THINKING STEP 6 — Quality Check Before Drawing
Before creating any diagrams, count up:
- How many user types (should be 3: writer, editor, admin)
- How many actions each can do
- How many status changes can happen to an article
- How many database tables exist
- Are there any routes that don't match up with actions?
- Are there any gaps where the workflow needs something but the code doesn't have it?

---

## PHASE 3 — CREATE THE DIAGRAMS

Now that you've thoroughly read the code and thought through it, create FOUR clear diagrams.
Use ONLY what you confirmed exists in Phase 1. If something is missing, mark it with ⚠️.

---

### DIAGRAM 1 — Who Can Do What (Use Case Diagram)

This shows the three types of users and what actions each can perform.

```mermaid
flowchart LR
    %% The three types of users (left side)
    WRITER(["✍️ Writer<br/>(Penulis)"])
    EDITOR(["🗂️ Editor<br/>(Supervisor)"])
    ADMIN(["👑 Admin<br/>(Redaktur)"])

    subgraph SYSTEM ["🌐 Kabar Jogja Admin System"]
        direction TB

        subgraph WRITER_ZONE ["Writer Actions"]
            W01("Buat Artikel Baru")
            W02("Edit Draft Sendiri")
            W03("Kirim ke Editor")
            W04("Lihat Catatan Revisi")
            W05("Perbaiki Artikel")
            W06("Kirim Ulang Revisi")
        end

        subgraph EDITOR_ZONE ["Editor Actions"]
            E01("Lihat Antrian Review")
            E02("Mulai Review Artikel")
            E03("Tulis Catatan Revisi")
            E04("Minta Penulis Revisi")
            E05("Setujui Artikel")
            E06("Teruskan ke Admin")
        end

        subgraph ADMIN_ZONE ["Admin Actions — Final Authority"]
            A01("Lihat Antrian Final")
            A02("Terbitkan Artikel")
            A03("Arsipkan Artikel")
            A04("Ubah Status Manual")
        end
    end

    %% Connect users to their actions
    WRITER --> W01
    WRITER --> W02
    WRITER --> W03
    WRITER --> W04
    WRITER --> W05
    WRITER --> W06

    EDITOR --> E01
    EDITOR --> E02
    EDITOR --> E03
    EDITOR --> E04
    EDITOR --> E05
    EDITOR --> E06

    ADMIN --> A01
    ADMIN --> A02
    ADMIN --> A03
    ADMIN --> A04

    style ADMIN_ZONE fill:#FFF4E6,stroke:#D97706,stroke-width:2px
```

---

### DIAGRAM 2 — Complete Article Journey (Activity Flow)

This shows every step an article goes through from creation to publication, including who does what and when notifications are sent.

```mermaid
flowchart TD
    START([🟢 Start]) --> W1

    subgraph WRITER_CREATES ["✍️ Writer Creates Article"]
        W1["Writer membuka halaman<br/>buat artikel baru"]
        W1 --> W2
        W2["Sistem menyimpan artikel<br/>dengan status DRAFT"]
        W2 --> W3
        W3["Writer mengisi konten,<br/>kategori, gambar"]
        W3 --> W4
        W4["Writer klik tombol<br/>'Kirim ke Editor'"]
        W4 --> W5
        W5["Sistem ubah status:<br/>DRAFT → SUBMITTED<br/>📝 Catat: siapa submit, kapan"]
    end

    W5 --> N1
    N1["📧 Email notifikasi<br/>dikirim ke Editor"]
    N1 --> E1

    subgraph EDITOR_REVIEWS ["🗂️ Editor Reviews Article"]
        E1["Editor buka daftar artikel<br/>yang perlu direview"]
        E1 --> E2
        E2["Editor klik artikel<br/>untuk baca konten"]
        E2 --> E3
        E3["Sistem ubah status:<br/>SUBMITTED → UNDER_REVIEW<br/>📝 Catat: siapa review, kapan mulai"]
        E3 --> E4
        E4["Editor membaca dan<br/>mengevaluasi artikel"]
        E4 --> D1
    end

    D1{{"Apakah artikel<br/>sudah bagus?"}}

    D1 -- "✅ Ya — Langsung OK" --> E7
    D1 -- "❌ Tidak — Perlu Diperbaiki" --> E5

    subgraph REVISION_LOOP ["🔁 Siklus Revisi — Bisa Berulang"]
        E5["Editor tulis catatan:<br/>apa yang harus diperbaiki"]
        E5 --> E6
        E6["Sistem ubah status:<br/>UNDER_REVIEW → REVISION_REQUESTED<br/>📝 Catat: catatan revisi, siapa minta, kapan"]
        E6 --> N2
        N2["📧 Email notifikasi<br/>dikirim ke Writer<br/>(dengan catatan revisi)"]
        N2 --> W6

        W6["Writer buka artikel<br/>dan baca catatan"]
        W6 --> W7
        W7["Writer perbaiki artikel<br/>sesuai catatan"]
        W7 --> W8
        W8["Writer klik<br/>'Kirim Ulang'"]
        W8 --> W9
        W9["Sistem ubah status:<br/>REVISION_REQUESTED → REVISED<br/>📝 Catat: siapa revisi, kapan"]
        W9 --> N3
        N3["📧 Email notifikasi<br/>dikirim ke Editor"]
        N3 --> E10

        E10["Editor baca hasil<br/>revisi dari Writer"]
        E10 --> D2

        D2{{"Apakah revisi<br/>sudah cukup?"}}
        D2 -- "❌ Belum — Revisi Lagi" --> E5
        D2 -- "✅ Sudah — Disetujui" --> E7
    end

    E7["Editor klik tombol<br/>'Setujui Artikel'"]
    E7 --> E8
    E8["Sistem ubah status:<br/>UNDER_REVIEW → APPROVED<br/>📝 Catat: siapa setujui, kapan"]
    E8 --> E9
    E9["Editor klik<br/>'Teruskan ke Admin'"]
    E9 --> E11
    E11["Sistem ubah status:<br/>APPROVED → FINAL_REVIEW<br/>📝 Catat: siapa teruskan, kapan"]
    E11 --> N4

    N4["📧 Email notifikasi<br/>dikirim ke Admin"]
    N4 --> A1

    subgraph ADMIN_DECIDES ["👑 Admin Makes Final Decision"]
        A1["Admin buka daftar artikel<br/>final review"]
        A1 --> A2
        A2["Admin membaca artikel<br/>untuk keputusan terakhir"]
        A2 --> D3
    end

    D3{{"Keputusan Admin:<br/>Terbitkan atau<br/>Arsipkan?"}}

    D3 -- "🌐 Terbitkan ke Website" --> A3
    D3 -- "🗄️ Arsipkan — Tidak Terbit" --> A5

    A3["Admin klik<br/>'Terbitkan Artikel'"]
    A3 --> A4
    A4["Sistem ubah status:<br/>FINAL_REVIEW → PUBLISHED<br/>+ Set tanggal terbit<br/>📝 Catat: siapa terbitkan, kapan"]
    A4 --> N5
    N5["📧 Email notifikasi<br/>dikirim ke Writer & Editor:<br/>'Artikel sudah tayang'"]
    N5 --> END_PUB(["🟢 Selesai<br/>Artikel tayang di website"])

    A5["Admin klik<br/>'Arsipkan Artikel'"]
    A5 --> A6
    A6["Sistem ubah status:<br/>FINAL_REVIEW → ARCHIVED<br/>📝 Catat: siapa arsipkan, kapan"]
    A6 --> END_ARC(["⚫ Selesai<br/>Artikel diarsipkan<br/>tidak tayang"])

    style START fill:#10B981,color:#fff,stroke:none
    style END_PUB fill:#10B981,color:#fff,stroke:none
    style END_ARC fill:#6B7280,color:#fff,stroke:none
    style D1 fill:#FBBF24,color:#000,stroke:#F59E0B,stroke-width:2px
    style D2 fill:#FBBF24,color:#000,stroke:#F59E0B,stroke-width:2px
    style D3 fill:#FBBF24,color:#000,stroke:#F59E0B,stroke-width:2px
    style REVISION_LOOP fill:#FEF3C7,stroke:#F59E0B,stroke-dasharray:5 4
```

---

### DIAGRAM 3 — Article Status Changes (State Diagram)

This shows all possible statuses an article can have and how it moves between them.

```mermaid
stateDiagram-v2
    [*] --> DRAFT : Writer buat artikel

    DRAFT --> SUBMITTED : Writer submit<br/>[📝 Catat: submitted_by, submitted_at]<br/>[📧 Notif → Editor]

    SUBMITTED --> UNDER_REVIEW : Editor mulai review<br/>[📝 Catat: reviewed_by, review_started_at]

    UNDER_REVIEW --> REVISION_REQUESTED : Editor minta revisi<br/>[📝 Catat: notes, requested_by, requested_at]<br/>[📧 Notif → Writer]

    UNDER_REVIEW --> APPROVED : Editor setujui<br/>[📝 Catat: approved_by, approved_at]

    REVISION_REQUESTED --> REVISED : Writer kirim revisi<br/>[📝 Catat: revised_by, revised_at]<br/>[📧 Notif → Editor]

    REVISED --> UNDER_REVIEW : Editor review ulang

    APPROVED --> FINAL_REVIEW : Editor teruskan<br/>[📝 Catat: forwarded_by, forwarded_at]<br/>[📧 Notif → Admin]

    FINAL_REVIEW --> PUBLISHED : Admin terbitkan<br/>[📝 Catat: published_by, published_at]<br/>[📧 Notif → Writer + Editor]<br/>[⚠️ HANYA Admin yang bisa]

    FINAL_REVIEW --> ARCHIVED : Admin arsipkan<br/>[📝 Catat: archived_by, archived_at]<br/>[⚠️ HANYA Admin yang bisa]

    PUBLISHED --> [*]
    ARCHIVED --> [*]

    note right of REVISION_REQUESTED
        Bisa bolak-balik
        REVISION_REQUESTED ↔ REVISED
        sampai Editor puas
    end note

    note right of FINAL_REVIEW
        Hanya Admin yang punya
        tombol Terbitkan dan Arsipkan.
        Writer & Editor tidak bisa.
    end note
```

---

### DIAGRAM 4 — Database Structure (ERD)

This shows all database tables and how they connect to each other.

IMPORTANT: Replace this template with the ACTUAL tables found in the migrations from Phase 1 Scan 5.
Add or remove tables as needed based on what actually exists in the code.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name "writer, editor, admin"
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
        text content
        string image
        string status "DRAFT, SUBMITTED, UNDER_REVIEW, etc"
        text revision_notes "catatan dari editor"
        bigint category_id FK
        bigint author_id FK "siapa penulis artikel ini"
        bigint reviewed_by FK "editor yang review"
        bigint approved_by FK "editor yang setujui"
        bigint published_by FK "admin yang terbitkan"
        timestamp submitted_at
        timestamp review_started_at
        timestamp approved_at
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
        bigint article_id FK "artikel mana yang berubah"
        bigint actor_id FK "siapa yang ubah"
        string action "submitted, reviewed, approved, published"
        string from_status "status sebelumnya"
        string to_status "status sesudahnya"
        text notes "catatan jika ada"
        timestamp performed_at "kapan dilakukan"
    }

    %% Hubungan antar tabel
    users ||--o{ articles : "menulis (author_id)"
    users ||--o{ articles : "review (reviewed_by)"
    users ||--o{ articles : "setujui (approved_by)"
    users ||--o{ articles : "terbitkan (published_by)"
    categories ||--o{ articles : "kategori (category_id)"
    articles ||--o{ article_tag : "punya tag"
    tags ||--o{ article_tag : "diterapkan di artikel"
    articles ||--o{ audit_logs : "tercatat (article_id)"
    users ||--o{ audit_logs : "yang melakukan (actor_id)"
    users }o--o{ roles : "punya peran (model_has_roles)"
```

---

## FINAL REPORT — What Did We Find?

After creating all four diagrams, write a report answering these questions:

**About the User Types (Writer, Editor, Admin):**
- Did we find all three role types in the code? Yes / No
- What are the EXACT role names found? (e.g., "penulis" not "writer")
- Were there any unexpected roles we didn't expect?

**About What Each Can Do:**
- Total actions Writer can do: [ ]
- Total actions Editor can do: [ ]
- Total actions Admin can do: [ ]
- Any actions in the workflow that DON'T exist in code yet? List them with ⚠️

**About the Article Journey:**
- How many decision points exist? [ ]
- How many different statuses can an article have? [ ]
- Is the revision loop confirmed in the code? Yes / No / ⚠️ Partially
- Are notifications sent at each step? Yes / No / ⚠️ Some missing

**About Activity Tracking:**
- Is there an audit_logs table in the database? Yes / ⚠️ No — recommended to add
- Are status changes being logged? Yes / No / ⚠️ Not yet

**About the Database:**
- Total tables found: [ ]
- Does the articles table have all the status tracking fields? Yes / No — List any missing
- Any tables in the migrations that we didn't put in the diagram? List them

**Gaps Between Design and Code:**
List anything we expected to find but didn't:
(Example: "⚠️ No notification system found for sending revision notes to writers")

**Next Steps:**
Based on gaps found, what needs to be added to match the documented workflow?