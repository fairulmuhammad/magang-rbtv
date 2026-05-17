# Diagram UML RBAC dan Workflow CMS

## 1. Use Case Diagram - Panel Filament CMS

```mermaid
flowchart LR
    %% Aktor
    penulis["Penulis / Writer"]
    supervisor["Supervisor / Editor"]
    redaktur["Redaktur / Admin"]
    pembaca["Pembaca"]

    %% Batas sistem CMS
    subgraph cms["Panel Filament CMS"]
        direction LR

        uc_buat((Membuat draf artikel))
        uc_simpan((Menyimpan draf artikel))
        uc_edit((Memperbarui artikel milik sendiri))
        uc_submit((Mengirim artikel ke supervisor))
        uc_review((Memulai peninjauan artikel))
        uc_revisi((Meminta revisi kepada penulis))
        uc_setuju((Menyetujui artikel untuk redaktur))
        uc_kirim((Meneruskan artikel ke redaktur))
        uc_publish((Mempublikasikan artikel))
        uc_archive((Mengarsipkan artikel))
        uc_pengguna((Mengelola pengguna))
        uc_peran((Menetapkan peran pengguna))
        uc_kategori((Mengelola kategori))
        uc_tag((Mengelola tag))
        uc_iklan((Mengelola iklan))
        uc_audit((Melihat audit log))
        uc_alur((Mengelola alur kerja))
    end

    %% Batas sistem publik
    subgraph publik["Portal Publik"]
        direction LR

        pub_lihat((Membaca artikel terbit))
        pub_cari((Mencari dan menelusuri artikel))
    end

    %% Penulis
    penulis --> uc_buat
    penulis --> uc_simpan
    penulis --> uc_edit
    penulis --> uc_submit

    %% Supervisor
    supervisor --> uc_review
    supervisor --> uc_revisi
    supervisor --> uc_setuju
    supervisor --> uc_kirim
    supervisor --> uc_kategori
    supervisor --> uc_tag
    supervisor --> uc_iklan
    supervisor --> uc_audit
    supervisor --> uc_alur

    %% Redaktur
    redaktur --> uc_publish
    redaktur --> uc_archive
    redaktur --> uc_pengguna
    redaktur --> uc_peran
    redaktur --> uc_kategori
    redaktur --> uc_tag
    redaktur --> uc_iklan
    redaktur --> uc_audit
    redaktur --> uc_alur

    %% Portal publik
    pembaca --> pub_lihat
    pembaca --> pub_cari

    %% Hubungan utama dalam CMS
    uc_buat --> uc_simpan
    uc_submit --> uc_review
    uc_review --> uc_revisi
    uc_review --> uc_setuju
    uc_setuju --> uc_kirim
    uc_kirim --> uc_publish
    uc_publish --> uc_archive
```

## 2. Activity Diagram - Workflow Artikel

```mermaid
flowchart TB
    start((Mulai))
    akhir((Selesai))

    subgraph penulis["Penulis"]
        direction TB
        p1["Menyusun atau memperbarui draf artikel"]
        p2{"Hanya menyimpan draf?"}
        p3["Menjalankan Save Draft"]
        p4{"Status saat pengiriman?"}
        p5["Menjalankan submit()"]
        p6["Menjalankan submitRevised()"]
        p7["Merevisi artikel sesuai catatan revisi"]
    end

    subgraph sistem["Sistem (Database)"]
        direction TB
        s1["Menyimpan artikel sebagai draf tanpa mengubah workflow_status"]
        s2["ArticleWorkflowService::transition(..., Submitted)"]
        s3["ArticleWorkflowService::transition(..., Revised)"]
        s4["ArticleWorkflowService::transition(..., UnderReview)"]
        s5["ArticleWorkflowService::transition(..., RevisionRequested, revisionNotes)"]
        s6["ArticleWorkflowService::transition(..., ApprovedByEditor)"]
        s7["ArticleWorkflowService::transition(..., FinalReview)"]
        s8["ArticleWorkflowService::transition(..., Published)"]
        s9["Mengisi submitted_at, reviewed_at, approved_at, published_at, dan audit log"]
        s10["Mengirim notifikasi workflow ke peran terkait"]
    end

    subgraph supervisor["Supervisor"]
        direction TB
        sp1["Menerima artikel pada antrian peninjauan"]
        sp2{"Apakah status = submitted atau revised?"}
        sp3["startReview()"]
        sp4{"Hasil peninjauan?"}
        sp5{"Catatan revisi minimal 10 karakter?"}
        sp6["requestRevisions()"]
        sp7["approveByEditor()"]
        sp8["sendToRedaktur()"]
    end

    subgraph redaktur["Redaktur"]
        direction TB
        r1["Menerima artikel pada peninjauan akhir"]
        r2{"Apakah status = final_review?"}
        r3["publish()"]
    end

    start --> p1 --> p2
    p2 -- Ya --> p3 --> s1 --> p1
    p2 -- Tidak --> p4
    p4 -- Draft --> p5 --> s2 --> s9 --> s10 --> sp1
    p4 -- Revision Requested --> p6 --> s3 --> s9 --> s10 --> sp1
    p7 --> p6

    sp1 --> sp2
    sp2 -- Ya --> sp3 --> s4 --> s9 --> s10 --> sp4
    sp2 -- Tidak --> sp1

    sp4 -- Perlu revisi --> sp5
    sp5 -- Tidak --> sp4
    sp5 -- Ya --> sp6 --> s5 --> s9 --> s10 --> p7

    sp4 -- Layak terbit --> sp7 --> s6 --> s9 --> s10 --> sp8
    sp8 --> s7 --> s9 --> s10 --> r1

    r1 --> r2
    r2 -- Ya --> r3 --> s8 --> s9 --> s10 --> akhir
    r2 -- Tidak --> r1
```

## 3. Activity Diagram - Manajemen Pengguna dan RBAC

```mermaid
flowchart TB
    mulai((Mulai))
    selesai((Selesai))

    subgraph redaktur["Redaktur / Super Admin"]
        direction TB
        a1["Membuka menu Manajemen Pengguna di Panel Filament"]
        a2["Mengisi nama, email, dan kata sandi"]
        a3["Memilih peran: Penulis, Supervisor, atau Redaktur"]
        a4{"Data dan peran valid?"}
        a5["Menyimpan pengguna baru"]
        a6["Membuka detail pengguna untuk pembaruan akses"]
        a7["Mengubah peran atau akses pengguna"]
    end

    subgraph sistem["Sistem (Database)"]
        direction TB
        b1["UserResource::canCreate() dan UserPolicy::create()"]
        b2["Menyimpan data pengguna ke tabel users"]
        b3["Menyinkronkan relasi role dan permission"]
        b4["Memperbarui akses login dan akses panel Filament"]
    end

    mulai --> a1 --> b1 --> a2 --> a3 --> a4
    a4 -- Ya --> a5 --> b2 --> b3 --> b4 --> a6 --> a7 --> selesai
    a4 -- Tidak --> a2
```

## 4. State Machine Diagram - Status Artikel

```mermaid
stateDiagram-v2
    %% Status aktif mengikuti kolom workflow_status pada model Article
    [*] --> Draft : default helper / saveDraft()
    Draft --> Draft : saveDraft()

    Draft --> Submitted : submit() / createAndSubmit() / ArticleWorkflowService::transition(..., Submitted)
    RevisionRequested --> Revised : submitRevised() / ArticleWorkflowService::transition(..., Revised)

    Submitted --> UnderReview : startReview() / ArticleWorkflowService::transition(..., UnderReview)
    UnderReview --> RevisionRequested : requestRevisions() / ArticleWorkflowService::transition(..., RevisionRequested)
    Revised --> RevisionRequested : requestRevisions() / ArticleWorkflowService::transition(..., RevisionRequested)

    UnderReview --> ApprovedByEditor : approveByEditor() / ArticleWorkflowService::transition(..., ApprovedByEditor)
    Revised --> ApprovedByEditor : approveByEditor() / ArticleWorkflowService::transition(..., ApprovedByEditor)

    ApprovedByEditor --> FinalReview : sendToRedaktur() / ArticleWorkflowService::transition(..., FinalReview)
    FinalReview --> Published : publish() / ArticleWorkflowService::transition(..., Published)

    Draft --> Archived : archive()
    Submitted --> Archived : archive()
    UnderReview --> Archived : archive()
    RevisionRequested --> Archived : archive()
    Revised --> Archived : archive()
    ApprovedByEditor --> Archived : archive()
    FinalReview --> Archived : archive()
    Published --> Archived : archive()
```

## Catatan Temuan

- `ArticleWorkflowService` masih memiliki fallback ke `WorkflowStatus::Reviewed`, `WorkflowStatus::Revisions`, dan `WorkflowStatus::Approved` yang tidak selaras dengan enum aktif. Ini terlihat sebagai sisa refactor dan perlu dibersihkan agar diagram dan implementasi tetap konsisten.

## 5. Use Case Diagram - Login dan Akses Panel

```mermaid
flowchart LR
    admin["Admin / Redaktur"]
    editor["Editor / Supervisor"]
    writer["Writer / Penulis"]
    reader["Reader / Pembaca"]

    subgraph autentikasi["Sistem Autentikasi dan Panel Filament"]
        direction TB
        l1((Masuk ke halaman login))
        l2((Memasukkan kredensial))
        l3((Validasi sesi dan autentikasi))
        l4((Memeriksa canAccessPanel()))
        l5((Masuk ke dashboard panel))
        l6((Menolak akses ke panel))
    end

    admin --> l1
    editor --> l1
    writer --> l1
    reader --> l1

    l1 --> l2 --> l3 --> l4
    l4 -- Ya --> l5
    l4 -- Tidak --> l6

    admin --> l5
    editor --> l5
    writer --> l5
    reader --> l6
```

## 6. Use Case Diagram - Manajemen Artikel Berdasarkan Peran

```mermaid
flowchart LR
    admin["Admin / Redaktur"]
    editor["Editor / Supervisor"]
    writer["Writer / Penulis"]
    reader["Reader / Pembaca"]

    subgraph artikel["Panel Filament CMS - Modul Artikel"]
        direction TB
        a1((Membuat draf artikel))
        a2((Menyunting artikel milik sendiri))
        a3((Mengirim artikel ke supervisor))
        a4((Memulai peninjauan))
        a5((Meminta revisi))
        a6((Menyetujui artikel))
        a7((Meneruskan ke redaktur))
        a8((Mempublikasikan artikel))
        a9((Mengarsipkan artikel))
        a10((Melihat artikel publik))
    end

    writer --> a1
    writer --> a2
    writer --> a3

    editor --> a4
    editor --> a5
    editor --> a6
    editor --> a7

    admin --> a8
    admin --> a9
    admin --> a4
    admin --> a5
    admin --> a6
    admin --> a7

    reader --> a10

    a1 --> a3
    a3 --> a4
    a4 --> a5
    a4 --> a6
    a6 --> a7
    a7 --> a8
    a8 --> a9
```

## 7. Use Case Diagram - Manajemen Advertisements

```mermaid
flowchart LR
    admin["Admin / Redaktur"]
    editor["Editor / Supervisor"]
    writer["Writer / Penulis"]
    reader["Reader / Pembaca"]

    subgraph ads["Panel Filament CMS - Modul Advertisements"]
        direction TB
        d1((Melihat daftar iklan))
        d2((Membuat iklan))
        d3((Mengubah iklan))
        d4((Menghapus iklan))
        d5((Menampilkan iklan aktif pada portal publik))
    end

    admin --> d1
    admin --> d2
    admin --> d3
    admin --> d4

    editor --> d1
    editor --> d2
    editor --> d3

    reader --> d5

    d2 --> d5
    d3 --> d5
    d4 --> d5
```

## 8. Use Case Diagram - Manajemen Categories

```mermaid
flowchart LR
    admin["Admin / Redaktur"]
    editor["Editor / Supervisor"]
    writer["Writer / Penulis"]
    reader["Reader / Pembaca"]

    subgraph kategori["Panel Filament CMS - Modul Categories"]
        direction TB
        k1((Melihat kategori))
        k2((Membuat kategori))
        k3((Mengubah kategori))
        k4((Menghapus kategori))
        k5((Memilih kategori saat membuat artikel))
    end

    admin --> k1
    admin --> k2
    admin --> k3
    admin --> k4

    editor --> k1
    editor --> k2
    editor --> k3

    writer --> k5
    reader --> k1

    k2 --> k5
    k3 --> k5
```

## 9. Use Case Diagram - Manajemen Pengguna dan Peran

```mermaid
flowchart LR
    admin["Admin / Redaktur"]
    editor["Editor / Supervisor"]
    writer["Writer / Penulis"]
    reader["Reader / Pembaca"]

    subgraph pengguna["Panel Filament CMS - Modul Users dan RBAC"]
        direction TB
        u1((Melihat daftar pengguna))
        u2((Membuat pengguna baru))
        u3((Mengubah data pengguna))
        u4((Menetapkan peran pengguna))
        u5((Menghapus pengguna))
        u6((Mengelola hak akses panel))
    end

    admin --> u1
    admin --> u2
    admin --> u3
    admin --> u4
    admin --> u5
    admin --> u6

    editor --> u6
    writer --> u6
    reader --> u6

    u2 --> u4
    u3 --> u4
    u4 --> u6
```

## 10. Activity Diagram - Alur Kerja Admin / Redaktur

```mermaid
flowchart TB
    mulai((Mulai))
    selesai((Selesai))

    subgraph admin["Admin / Redaktur"]
        direction TB
        a1["Membuka panel Filament"]
        a2["Meninjau artikel pada Final Review"]
        a3{"Artikel layak terbit?"}
        a4["Mempublikasikan artikel"]
        a5["Mengarsipkan artikel"]
        a6["Membuka modul pengguna"]
        a7["Membuat atau memperbarui pengguna"]
        a8["Menetapkan peran pengguna"]
        a9["Membuka modul kategori, tag, dan iklan"]
        a10["Mengelola kategori, tag, dan iklan"]
    end

    subgraph sistem["Sistem"]
        direction TB
        s1["Memvalidasi hak publish dan archive"]
        s2["ArticleWorkflowService::transition(..., Published)"]
        s3["ArticleWorkflowService::transition(..., Archived)"]
        s4["Menyimpan perubahan pengguna dan relasi role"]
        s5["Menyimpan perubahan kategori, tag, dan iklan"]
    end

    mulai --> a1 --> a2 --> a3
    a3 -- Ya --> a4 --> s1 --> s2 --> a6
    a3 -- Tidak --> a5 --> s1 --> s3 --> a6
    a6 --> a7 --> a8 --> s4 --> a9 --> a10 --> s5 --> selesai
```

## 11. Activity Diagram - Alur Kerja Editor / Supervisor

```mermaid
flowchart TB
    mulai((Mulai))
    selesai((Selesai))

    subgraph editor["Editor / Supervisor"]
        direction TB
        e1["Membuka daftar antrian artikel"]
        e2["Memeriksa artikel berstatus Submitted atau Revised"]
        e3{"Hasil peninjauan?"}
        e4["Memulai peninjauan"]
        e5["Meminta revisi dengan catatan"]
        e6["Menyetujui artikel"]
        e7["Meneruskan artikel ke redaktur"]
        e8["Mengelola kategori, tag, dan iklan"]
        e9["Melihat audit log"]
    end

    subgraph sistem["Sistem"]
        direction TB
        s1["ArticleWorkflowService::transition(..., UnderReview)"]
        s2["ArticleWorkflowService::transition(..., RevisionRequested)"]
        s3["ArticleWorkflowService::transition(..., ApprovedByEditor)"]
        s4["ArticleWorkflowService::transition(..., FinalReview)"]
        s5["Mencatat submitted_at, reviewed_at, approved_at, dan audit log"]
    end

    mulai --> e1 --> e2 --> e3
    e3 -- Perlu revisi --> e5 --> s2 --> s5 --> e1
    e3 -- Layak disetujui --> e4 --> s1 --> e6 --> s3 --> s5 --> e7 --> s4 --> e8 --> e9 --> selesai
```

## 12. Activity Diagram - Alur Kerja Writer / Penulis

```mermaid
flowchart TB
    mulai((Mulai))
    selesai((Selesai))

    subgraph writer["Writer / Penulis"]
        direction TB
        w1["Membuka halaman artikel milik sendiri"]
        w2["Membuat draf artikel"]
        w3["Menyunting artikel milik sendiri"]
        w4{"Artikel siap dikirim?"}
        w5["Mengirim artikel ke supervisor"]
        w6["Menerima catatan revisi"]
        w7["Memperbaiki artikel"]
        w8["Mengirim ulang hasil revisi"]
    end

    subgraph sistem["Sistem"]
        direction TB
        s1["ArticleWorkflowService::transition(..., Submitted)"]
        s2["ArticleWorkflowService::transition(..., Revised)"]
        s3["ArticleWorkflowService::transition(..., RevisionRequested)"]
        s4["Validasi kepemilikan artikel"]
        s5["Menyimpan artikel sebagai Draft ketika belum dikirim"]
    end

    mulai --> w1 --> w2 --> s5 --> w3 --> w4
    w4 -- Ya --> w5 --> s1 --> s4 --> selesai
    w4 -- Tidak --> w3
    s3 --> w6
    w6 --> w7 --> w8 --> s2 --> s4 --> selesai
```

## 13. Activity Diagram - Alur Kerja Reader / Pembaca

```mermaid
flowchart TB
    mulai((Mulai))
    selesai((Selesai))

    subgraph reader["Reader / Pembaca"]
        direction TB
        r1["Membuka portal publik"]
        r2["Menelusuri artikel terbit"]
        r3["Mencari artikel berdasarkan kategori atau kata kunci"]
        r4["Membuka halaman detail artikel"]
        r5["Membaca konten artikel"]
    end

    subgraph sistem["Sistem"]
        direction TB
        s1["Menampilkan hanya artikel dengan status published"]
        s2["Memeriksa published_at dan waktu terbit"]
        s3["Menyajikan daftar kategori dan hasil pencarian publik"]
        s4["Mencatat statistik kunjungan dan keterbacaan"]
    end

    mulai --> r1 --> s1 --> r2 --> s2 --> r3 --> s3 --> r4 --> r5 --> s4 --> selesai

## 14. Sequence Diagram - Submit Article (Writer -> Workflow)

```mermaid
sequenceDiagram
    participant Writer
    participant FilamentUI as Filament UI
    participant Controller as ArticleController
    participant Policy as ArticlePolicy
    participant Service as ArticleWorkflowService
    participant DB
    participant Notification
    participant Supervisor

    Writer->>FilamentUI: Click "Submit"
    FilamentUI->>Controller: POST /articles/{id}/submit
    Controller->>Policy: authorize('submit', article)
    Policy-->>Controller: allowed
    Controller->>Service: transition(article, Submitted, actor)
    Service->>DB: update workflow_status, submitted_at
    Service->>DB: insert audit_log
    Service->>Notification: dispatch workflow notification (async)
    Notification-->>Supervisor: deliver in-app / email
    Service-->>Controller: success
    Controller-->>FilamentUI: 200 OK / flash
    FilamentUI-->>Writer: show success
```

## 15. Sequence Diagram - Review → Request Revision (Editor → Writer)

```mermaid
sequenceDiagram
    participant Editor
    participant UI
    participant Controller as ArticleController
    participant Policy as ArticlePolicy
    participant Service as ArticleWorkflowService
    participant DB
    participant Notification
    participant Writer

    Editor->>UI: Select "Request Revision" + notes
    UI->>Controller: POST /articles/{id}/request-revisions
    Controller->>Policy: authorize('requestRevisions', article)
    Policy-->>Controller: allowed
    Controller->>Service: transition(article, RevisionRequested, actor, notes)
    Service->>DB: update workflow_status, reviewed_at, revision_notes
    Service->>DB: insert audit_log
    Service->>Notification: dispatch revision notification
    Notification-->>Writer: deliver in-app / email with notes
    Controller-->>UI: 200 OK
```

## 16. Sequence Diagram - Approve → Publish (Editor/Redaktur → Public)

```mermaid
sequenceDiagram
    participant Editor
    participant Controller as ArticleController
    participant Policy as ArticlePolicy
    participant Service as ArticleWorkflowService
    participant DB
    participant Notification
    participant Redaktur
    participant PublicPortal

    Editor->>Controller: Approve for redaktur
    Controller->>Policy: authorize('approveByEditor', article)
    Policy-->>Controller: allowed
    Controller->>Service: transition(article, ApprovedByEditor, actor)
    Service->>DB: update workflow_status, approved_at
    Service->>Notification: notify Redaktur
    Notification-->>Redaktur: deliver

    Redaktur->>Controller: Publish article
    Controller->>Policy: authorize('publish', article)
    Policy-->>Controller: allowed
    Controller->>Service: transition(article, Published, actor)
    Service->>DB: update workflow_status, published_at
    Service->>DB: insert audit_log
    Service->>PublicPortal: clear cache / trigger reindex
    Service-->>Controller: success
    Controller-->>Redaktur: 200 OK
```

## 17. Sequence Diagram - Login and Panel Access (canAccessPanel)

```mermaid
sequenceDiagram
    participant User
    participant Auth as AuthController
    participant UserModel as User
    participant Gate as canAccessPanel
    participant Filament as Filament

    User->>Auth: POST /login {credentials}
    Auth->>UserModel: attemptLogin(credentials)
    UserModel-->>Auth: user (or fail)
    Auth->>Gate: canAccessPanel(user)
    Gate-->>Auth: true/false
    alt true
        Auth->>Filament: create session & redirect dashboard
        Filament-->>User: dashboard
    else false
        Auth-->>User: access denied / redirect
    end
```

## 18. Sequence Diagram - Notification Delivery (queued job)

```mermaid
sequenceDiagram
    participant Service as ArticleWorkflowService
    participant Queue as JobQueue
    participant Worker
    participant Notification
    participant User

    Service->>Queue: dispatch SendNotificationJob(payload)
    Queue-->>Worker: job dequeued
    Worker->>Notification: build notification
    Worker->>User: save in-app notification (DB)
    Worker->>Notification: send email (SMTP)
    Notification-->>User: email delivered
```

## 19. Sequence Diagram - Create User & Assign Role

```mermaid
sequenceDiagram
    participant Admin
    participant FilamentUI
    participant Controller as UserController
    participant Policy as UserPolicy
    participant DB
    participant RoleService

    Admin->>FilamentUI: Submit new user form with role
    FilamentUI->>Controller: POST /users
    Controller->>Policy: authorize('create', User)
    Policy-->>Controller: allowed
    Controller->>DB: create users row
    Controller->>RoleService: attach role and permissions
    RoleService->>DB: sync role_user and permission_user
    Controller->>DB: insert audit_log
    Controller-->>FilamentUI: 201 Created
```
```