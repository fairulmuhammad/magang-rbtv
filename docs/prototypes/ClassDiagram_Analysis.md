# Analisis Domain & Class Diagram Kabar Jogja CMS
## Thesis-Quality Architecture Documentation

---

## A. ANALISIS DOMAIN SISTEM

### Konteks Bisnis
Sistem ini adalah **Portal Berita CMS berbasis RBAC** dengan alur workflow editorial yang ketat. Bisnis proses utama:

1. **Penulis (Writer)** membuat dan mengirim artikel dalam status Draft
2. **Pengawas (Supervisor/Editor)** menerima, me-review, dan approve artikel
3. **Redaktur (Chief Editor)** melakukan final review dan publikasi
4. **Pembaca** melihat artikel yang telah dipublikasikan

### Entitas Bisnis Utama (Domain Objects)

| Entitas | Peran Bisnis | Prioritas |
|---------|--------------|-----------|
| **Article** | Objek inti: konten berita dengan workflow multi-tahap | 🔴 KRITIS |
| **User** | Aktor dalam sistem dengan roles yang berbeda | 🔴 KRITIS |
| **Role** | Mendefinisikan kemampuan dan tanggung jawab pengguna | 🟠 TINGGI |
| **Permission** | Granular access control untuk fitur-fitur | 🟠 TINGGI |
| **Category** | Pengorganisasian artikel | 🟡 SEDANG |
| **Tag** | Klasifikasi tambahan artikel | 🟡 SEDANG |
| **ArticleWorkflow (State Machine)** | Mekanisme transisi status artikel | 🔴 KRITIS |

### Entitas Sekunder (Excluded dari core diagram)
- **Analytics**: Tracking view count, bukan core domain
- **AuditLog**: Secondary concern, operational logging
- **Controller/Resource/Middleware**: Technical implementation, bukan domain

---

## B. DAFTAR CLASS PENTING

### Diagram 1: RBAC & Article Workflow (Core Business)

```
✓ User
  Alasan: Aktor utama dalam sistem, pemegang roles dan permissions
  Attributes (Core): id, name, email, role
  Methods (Core): hasRole(), hasPermission(), isEditor(), isWriter()

✓ Article
  Alasan: Objek bisnis inti dengan lifecycle workflow
  Attributes (Core): id, title, content, status (enum), workflow_status, 
                     user_id (author), category_id, published_at
  Methods (Core): changeStatus(), requestRevision(), publish(), archive()

✓ Role
  Alasan: Mendefinisikan set permissions untuk setiap tipe pengguna
  Attributes (Core): id, name (admin, editor, writer, user), description
  Methods (Core): assignPermission(), getPermissions()

✓ Permission
  Alasan: Granular access control untuk fitur (view, create, edit, approve, publish)
  Attributes (Core): id, name (article.create, article.publish, dll)
  Methods (Core): assignToRole()

✓ Category
  Alasan: Organisasi artikel dalam kategori bisnis
  Attributes (Core): id, name, slug
  Methods (Core): getArticles()

✓ WorkflowState (Enum)
  Alasan: Menrepresentasikan state machine artikel
  Values: Draft, Submitted, UnderReview, RevisionRequested, Approved, Published, Archived
```

### Diagram 2: Article Detail (Optional - untuk pendalaman)
Jika diperlukan saat presentasi untuk menjelaskan kompleksitas artikel:

```
✓ Article (detail)
  Dengan relasi ke: User (writer, reviewer, approver), Category, Tag
  
✓ ArticleRevision
  Konseptual: Untuk tracking revisi dan revision notes
```

---

## C. RELASI ANTAR CLASS

### Relationship Map (Domain-level)

```
User (1) -----> (M) Article
     └─ User punya banyak artikel yang ditulis

User (M) -----> (M) Role
     └─ Multi-role support (satu user bisa punya multiple roles)

Role (M) -----> (M) Permission
     └─ Role mendefinisikan set permissions

Article (M) -----> (1) Category
     └─ Banyak artikel dalam satu kategori

Article (M) -----> (M) Tag
     └─ Artikel bisa punya multiple tags

Article (1) -----> (1) User [reviewer]
     └─ Artikel di-review oleh satu reviewer (editor)

Article (1) -----> (1) User [approver]
     └─ Artikel di-approve oleh satu approver (chief editor)

WorkflowState <---- Article
     └─ Article memiliki workflow_status dari enum WorkflowState
```

### Cardinality Summary
- **User → Article** = 1 : M (one writer creates many articles)
- **User → Role** = M : M (multi-role)
- **Role → Permission** = M : M (role-based permission assignment)
- **Category → Article** = 1 : M
- **Tag → Article** = M : M
- **Article → User** = M : 1 (untuk reviewer & approver - separate relationships)

---

## D. CLASS DIAGRAM VERSI SEDERHANA (Thesis-Quality)

Lihat file `ClassDiagram_ThesisVersion.plantuml` dan `ClassDiagram_ThesisVersion_Mermaid.md`

**Prinsip desain:**
- Max 6 entities ✓
- Only core attributes ✓
- Only business methods (no technical methods) ✓
- Clear workflow representation ✓
- Suitable for academic/thesis presentation ✓

---

## E. SARAN PENYEDERHANAAN TAMBAHAN

### Yang Dihapus dari Diagram & Alasan:

| Item | Alasan Dihapus |
|------|----------------|
| **Analytics class** | Secondary concern; tidak core domain logic |
| **AuditLog class** | Operational detail; bukan business entity |
| **ArticlePolicy** | Technical authorization; bukan domain model |
| **ArticleWorkflowService** | Behavioral class; dalam diagram hanya representasikan state enum |
| **Controllers/Resources** | HTTP/UI layer; outside of domain model |
| **Method technical**: boot(), casts(), scope(), eloquent accessors | Framework internals; bukan business logic |

### Entitas yang Dikonsolidasikan:

**Sebelum:** Article punya fields terpisah: status, workflow_status, submitted_at, reviewed_at, approved_at, published_at, reviewed_by, approved_by

**Sesudah:** 
```
Article {
  - workflow_status : WorkflowState (enum)
  - author: User
  - reviewer: User
  - approver: User
  [Tanggal-tanggal dikelola oleh system otomatis, tidak perlu di diagram]
}
```

**Alasan:** Simplifikasi tanpa menghilangkan informasi esensial.

---

## F. STRUKTUR DIAGRAM YANG IDEAL UNTUK TUGAS AKHIR

### Rekomendasi Presentasi Multi-Diagram:

#### **Diagram 1: Domain Model Overview** (Halaman utama)
- Entities: User, Article, Role, Permission, Category, Tag
- Fokus: Relationship dan cardinality
- Audience: Semua reviewer/pengajar
- Lokasi: BAB III - Analisis Sistem

#### **Diagram 2: RBAC Subsystem** (Detail - jika perlu)
- Entities: User, Role, Permission
- Fokus: Multi-role support
- Audience: Technical detail dalam penjelasan keamanan
- Lokasi: BAB III - Subsistem RBAC (optional)

#### **Diagram 3: Article Workflow State** (Detail - jika perlu)
- State machine: WorkflowState enum dengan transisi
- Entities: Article, WorkflowState
- Fokus: Editorial workflow
- Audience: Business logic explanation
- Lokasi: BAB III - Workflow Editorial

### Format Rekomendasi:
✓ **PlantUML** untuk BAB III formal documentation
✓ **Mermaid** untuk README/quick reference (GitHub readable)
✓ Sertakan **penjelasan teks** di bawah setiap diagram

### Ukuran & Layout:
- Width: ~800-1000px (readable di printed document)
- Direction: Left-to-right atau top-to-bottom (jangan circular)
- Color: Minimal (black & white lebih profesional untuk thesis)
- Font: Standard PlantUML/Mermaid default

---

## SUMMARY: KUALITAS THESIS

### Checklist Kesiapan:
- ✅ Fokus pada business domain, bukan framework
- ✅ Jumlah entities terbatas (6 kelas = mudah dipahami)
- ✅ Relasi jelas dan meaningful
- ✅ Tidak ada technical debt dalam diagram
- ✅ Sesuai standar UML untuk academic presentation
- ✅ Dapat dijelaskan dalam 5-10 menit presentasi
- ✅ Suitable untuk BAB III Analisis Sistem

