# Mermaid Class Diagram - Thesis Version

## ClassDiagram_ThesisVersion_Mermaid

```mermaid
classDiagram
    direction LR

    class WorkflowStatus {
        <<enumeration>>
        Draft
        Submitted
        UnderReview
        RevisionRequested
        Revised
        ApprovedByEditor
        FinalReview
        Published
        Archived
    }

    class User {
        -int id
        -string name
        -string email
        -string password
        +hasRole(role: string) bool
        +hasPermission(permission: string) bool
        +isEditor() bool
        +isWriter() bool
    }

    class Article {
        -int id
        -string title
        -text content
        -string slug
        -WorkflowStatus workflow_status
        -int user_id
        -int reviewer_id
        -int approver_id
        -int category_id
        -timestamp published_at
        +changeStatus(status: WorkflowStatus) void
        +requestRevision(notes: string) void
        +approveByEditor() void
        +publish() void
        +archive() void
    }

    class Role {
        -int id
        -string name
        -string description
        +assignPermission(permission: Permission) void
        +removePermission(permission: Permission) void
        +getPermissions() Collection
    }

    class Permission {
        -int id
        -string name
        -string description
        +assignToRole(role: Role) void
    }

    class Category {
        -int id
        -string name
        -string slug
        +getArticles() Collection
    }

    class Tag {
        -int id
        -string name
        -string slug
        +getArticles() Collection
    }

    %% Relationships
    User "1" -- "M" Article : writes
    User "1" -- "0..1" Article : reviews
    User "1" -- "0..1" Article : approves
    User "M" -- "M" Role : has
    Role "M" -- "M" Permission : grants
    Article "M" -- "1" Category : categorized_in
    Article "M" -- "M" Tag : tagged_with
    Article --> WorkflowStatus : manages_state

```

---

## Penjelasan Diagram

### Entitas Utama (6 classes + 1 enum)

#### **User** (Aktor dalam sistem)
- **Attributes:**
  - `id`: Unique identifier
  - `name`: Nama lengkap pengguna
  - `email`: Email untuk login
  - `password`: Kredensial (hashed)
- **Key Methods:**
  - `hasRole(role)`: Cek apakah user memiliki role tertentu
  - `hasPermission(permission)`: Cek granular permission
  - `isEditor()`: Convenience method untuk cek role editor
  - `isWriter()`: Convenience method untuk cek role writer

#### **Article** (Objek bisnis inti)
- **Attributes:**
  - `id`, `title`, `content`: Data dasar artikel
  - `slug`: URL-friendly identifier
  - `workflow_status`: Current state (enum)
  - `user_id`: Author/penulis artikel
  - `reviewer_id`: Editor yang me-review
  - `approver_id`: Chief editor yang approve final
  - `category_id`: Foreign key ke Category
  - `published_at`: Timestamp publikasi (nullable)
- **Key Methods:**
  - `changeStatus()`: Transisi status workflow
  - `requestRevision()`: Minta revisi dengan catatan
  - `approveByEditor()`: Approve step
  - `publish()`: Publikasikan artikel
  - `archive()`: Archive artikel lama

#### **Role** (Mendefinisikan apa yang user bisa lakukan)
- **Attributes:**
  - `id`, `name`, `description`
  - Contoh: "admin", "editor", "writer", "user"
- **Key Methods:**
  - `assignPermission()`: Tambah permission ke role
  - `removePermission()`: Hapus permission
  - `getPermissions()`: List semua permissions

#### **Permission** (Granular access control)
- **Attributes:**
  - `id`, `name`, `description`
  - Contoh: "article.create", "article.publish", "user.edit"
- **Key Methods:**
  - `assignToRole()`: Assign ke multiple roles

#### **Category** (Organisasi artikel)
- **Attributes:**
  - `id`, `name`, `slug`: Category metadata
- **Key Methods:**
  - `getArticles()`: Retrieve semua artikel dalam kategori

#### **Tag** (Klasifikasi tambahan)
- **Attributes:**
  - `id`, `name`, `slug`
- **Key Methods:**
  - `getArticles()`: Retrieve artikel dengan tag ini

#### **WorkflowStatus** (State machine enum)
- **Values:**
  - `Draft`: Artikel baru, belum dikirim
  - `Submitted`: Dikirim ke supervisor
  - `UnderReview`: Sedang di-review
  - `RevisionRequested`: Diminta revisi
  - `Revised`: Sudah direvisi, menunggu re-review
  - `ApprovedByEditor`: Disetujui editor
  - `FinalReview`: Final check oleh chief editor
  - `Published`: Live di website
  - `Archived`: Arsip (tidak lagi aktif)

### Cardinality & Relationships

| Relasi | Type | Penjelasan |
|--------|------|-----------|
| User writes Article | 1:M | Satu pengguna bisa menulis banyak artikel |
| User reviews Article | 1:0..1 | Satu artikel di-review oleh satu reviewer (opsional) |
| User approves Article | 1:0..1 | Satu artikel di-approve oleh satu approver (opsional) |
| User has Role | M:M | Satu user bisa punya multiple roles |
| Role grants Permission | M:M | Satu role punya banyak permissions, satu permission di-share banyak roles |
| Article in Category | M:1 | Banyak artikel dalam satu kategori |
| Article with Tag | M:M | Artikel bisa punya multiple tags |
| Article manages WorkflowStatus | - | Composition: workflow_status adalah state article saat ini |

---

## Mengapa Diagram Ini Cocok untuk Tugas Akhir

✅ **Fokus Domain**: Hanya business entities, no framework details  
✅ **Simplifikasi**: 6 classes + 1 enum = mudah dipahami dalam 1 halaman  
✅ **Clarity**: Setiap relasi meaningful dan ditemui di real code  
✅ **Presentability**: Cocok untuk BAB III Analisis Sistem  
✅ **Completeness**: Mencover RBAC, workflow, dan data management  
✅ **Readability**: Tidak crowded, jelas cardinality setiap relasi  

---

## Catatan untuk Presentasi

1. **Slide Penjelasan**: Jelaskan workflow state transitions article
2. **RBAC Deep-Dive**: Optional slide terpisah untuk User-Role-Permission hierarchy
3. **Database Mapping**: Tunjukkan bagaimana diagram ini di-map ke tabel di database
4. **Implementation**: Sebut framework (Laravel/Eloquent) hanya saat menjelaskan technical mapping, bukan di diagram

