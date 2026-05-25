# Kabar Jogja CMS - Class Diagram & Architecture Overview

## Project Summary

**Kabar Jogja CMS** is a sophisticated Laravel 12-based content management system featuring a multi-stage editorial workflow, role-based access control (RBAC), and a modern Filament v4.8 admin panel. The application manages article publication through a structured pipeline: Writers draft and submit content → Supervisors (Editors) review and approve → Redaktur (Chief Editor) publishes or archives.

### Key Architectural Characteristics

1. **Multi-Role RBAC System**: Supports overlapping roles (admin, editor, writer, user) with granular permission-based authorization through Laravel Policies and the custom `Permissions` support class.

2. **Complex Article Workflow**: Implements an 8-stage workflow state machine (Draft → Submitted → Under Review → Revision Requested → Revised → Approved by Editor → Final Review → Published/Archived) with audit logging, revision notes, and role-based transitions.

3. **Filament Admin Panel**: Fully integrated Filament v4.8 admin UI with role-aware dashboards, custom widgets for each role's workflow queue, and automated form/table generation from Eloquent relationships.

4. **Observer Pattern for Automation**: ArticleObserver handles auto-slug generation, image optimization (WebP conversion, scaling), category count maintenance, and cache invalidation.

5. **Analytics & Audit Trail**: Polymorphic audit logging captures all state transitions with actor, timestamp, old/new values, IP, and user agent. Analytics model tracks article views.

---

## Architecture & Layering

### 1. **Domain Models (App\Models)**
Core business entities implementing Eloquent relationships:

| Model | Purpose | Key Relationships |
|-------|---------|------------------|
| **Article** | Main content entity with workflow status | Has: Category, User, Tags, Analytics, AuditLogs; Belongs to: User (writer, reviewer, approver) |
| **User** | Authentication & authorization | Has: Articles, Roles; Can check permissions |
| **Category** | Article categorization | Has: Many Articles |
| **Tag** | Article tagging | Belongs to: Many Articles |
| **Role** | Authorization roles | Belongs to: Many Users, Permissions |
| **Permission** | Fine-grained access control | Belongs to: Many Roles |
| **Analytics** | Article view tracking | Belongs to: Article |
| **AuditLog** | State change audit trail (polymorphic) | Belongs to: User (actor) |
| **Ad** | Advertisement management | Standalone; Scoped queries for positioning |

**Key Model Features:**
- Eloquent factories & seeders for testing
- Timestamps and soft deletes (if configured)
- Boot lifecycle hooks for auto-slug generation
- Mutators and scopes for filtering (e.g., `scopeActive`, `scopePosition`)

---

### 2. **Authorization Layer (App\Policies)**

Implements Laravel's authorization gates tied to `Permissions` constants:

| Policy | Methods | Authorization Logic |
|--------|---------|-------------------|
| **ArticlePolicy** | `viewAny`, `view`, `create`, `update`, `delete`, `submit`, `startReview`, `requestRevisions`, `approveByEditor`, `submitRevised`, `sendToRedaktur`, `publish`, `archive` | Permission-based checks; workflow transition validation; user-owned resource checks |
| **UserPolicy** | `viewAny`, `view`, `create`, `update`, `delete` | Admin/editor-only operations |
| **CategoryPolicy** | Standard CRUD | Managers only |
| **TagPolicy** | Standard CRUD | Managers only |
| **AdPolicy** | Standard CRUD | Managers only |

**Policy-Service Integration**: `ArticlePolicy` delegates complex workflow transition validation to `ArticleWorkflowService`.

---

### 3. **Services (App\Services)**

Business logic encapsulation:

#### **ArticleWorkflowService**
- **Constructor Injection**: `AuditLogService` for audit trail recording
- **Main Methods**:
  - `transition(Article, WorkflowStatus, User, ?string): Article` — Orchestrates state transitions, validates permissions, updates article fields, sends notifications, logs changes
  - `sendWorkflowNotification(...)` — Filament notifications for status updates
- **Workflow State Mapping**: Maps target `WorkflowStatus` enum to policy abilities (e.g., `Submitted` → `submit`)

#### **AuditLogService**
- **Purpose**: Centralized audit log creation
- **Method**: `log(actorId, action, target, oldValues, newValues): AuditLog` — Records all changes with context (IP, user agent, timestamp)

---

### 4. **Observers (App\Observers)**

Automatic model lifecycle actions:

#### **ArticleObserver**
- **Hooks**:
  - `saving()` — Image optimization (WebP conversion, width scaling to 1200px) using Intervention/Image
  - `created()` — Increments category count, flushes caches
  - `updated()` — Tracks category changes, maintains count accuracy
  - `deleted()` — Decrements category count
- **Benefits**: Decouples business logic from model class; reusable lifecycle management

---

### 5. **Support Classes (App\Support)**

#### **Permissions** (Constants-based authorization)
Centralized permission definitions grouped by resource:
- `ARTICLE_*` (view_any, view_own, create, update_any, update_own, submit, review, approve, publish, archive)
- `CATEGORY_*`, `TAG_*`, `AD_*`, `USER_*`, `ROLE_*`, `AUDIT_*`, `WORKFLOW_*`

---

### 6. **Enums (App\Enums)**

#### **WorkflowStatus** (Backed Enum)
- **Cases**: Draft, Submitted, UnderReview, RevisionRequested, Revised, ApprovedByEditor, FinalReview, Published, Archived
- **Methods**:
  - `label()` — Human-readable UI text
  - `color()` — Filament badge colors (gray, info, warning, danger, success)
  - `icon()` — Heroicon name for UI display
  - `options()` — Key-value pairs for select fields

---

### 7. **Filament Admin Panel (App\Filament)**

#### **Resources**
- **ArticleResource** — Full CRUD with custom form & table schemas; role-based visibility gates
- **UserResource**, **CategoryResource**, **TagResource**, **AdResource** — Similar patterns with resource-specific authorization

#### **Pages**
- **Dashboard** — Inherits from Filament\Pages\Dashboard; displays role-aware widgets
- **CRUD Pages** — ListArticles, CreateArticle, EditArticle (auto-generated from resources)

#### **Widgets** (Dashboard Components)
- **WriterWorkflowWidget** — Visible only to writers; shows their article queue
- **SupervisorWorkflowWidget** — Visible only to editors; shows articles pending review
- **RedakturWorkflowWidget** — Visible only to redaktur; shows articles pending final review
- **StatsOverviewWidget** — System-wide statistics (articles count, users, etc.)
- **ArticlesChartWidget** — Publication trend chart
- **LatestArticlesWidget** — Recent articles feed
- **WorkflowQueueWidget** — Unified workflow queue view

---

### 8. **Controllers (App\Http\Controllers)**

#### **ArticleController**
- **Purpose**: Public-facing article display
- **Methods**:
  - `show(Article)` — Display article detail; records analytics; loads related articles, categories, tags
  - `category(Category)` — Filter articles by category (paginated)
  - `tag(Tag)` — Filter articles by tag

#### **HomeController**
- **index()** — Homepage: featured articles, breaking news, popular articles, top categories
- **Caching**: Aggressive caching (300-600s) for homepage sections

#### **AdClickController**
- **click(Request)** — Track ad clicks; update counters

---

## Data Flow & Key Workflows

### Article Workflow Lifecycle
```
Writer (Draft) 
  ↓ [submit()]
Supervisor (Submitted → Under Review)
  ├─ [approveByEditor()] → Published (via Redaktur)
  └─ [requestRevisions()] → Revision Requested
        ↓ [submitRevised()]
        → Revised
            ↓ [startReview()]
            → Under Review (repeat cycle)

Redaktur (FinalReview)
  ├─ [publish()] → Published ✓
  └─ [archive()] → Archived 🗑️
```

### Authorization Check Flow
1. User initiates action (e.g., `Article::approve()`)
2. Filament or Policy checks: `$user->can('approve', $article)`
3. **ArticlePolicy** validates:
   - User has required permission (e.g., `ARTICLE_APPROVE`)
   - Article is in valid state for transition
   - Actor is authorized (e.g., reviewer must match role)
4. If valid: **ArticleWorkflowService** transitions state, updates timestamps, logs audit
5. If invalid: **AuthorizationException** thrown; Filament shows error toast

---

## Relationships & Multiplicities

### One-to-Many
- User → Many Articles (written)
- User → Many AuditLogs (as actor)
- Category → Many Articles
- Article → Many Analytics

### Many-to-Many
- User ↔ Role (with timestamps)
- Role ↔ Permission (with timestamps)
- Article ↔ Tag (pivot table)

### Polymorphic
- AuditLog → Any Model (via target_type/target_id)

---

## Key Design Patterns

| Pattern | Location | Purpose |
|---------|----------|---------|
| **Observer** | ArticleObserver | Decouple model lifecycle actions from core logic |
| **Policy** | ArticlePolicy, etc. | Centralize authorization rules |
| **Service Locator** | ArticleWorkflowService | Encapsulate complex business logic; enable testing |
| **Value Object** | WorkflowStatus enum | Type-safe state representation |
| **Repository** (implicit) | Eloquent models + scopes | Query abstraction |
| **Factory** | Database factories | Test data generation |
| **Facade** | Storage, Cache, Auth, Log | Streamlined global service access |

---

## Verification & Testing Checklist

- [ ] `php artisan test` — Run full test suite (if present)
- [ ] `php artisan filament:upgrade` — Ensure Filament compatibility
- [ ] Manual: Login as admin → Navigate to Admin Panel → Create/Edit/Delete Article
- [ ] Workflow transitions: Writer submits → Supervisor approves → Redaktur publishes
- [ ] Authorization: Writer attempts to approve article (should fail)
- [ ] Cache clearing: Modify category → Verify cache invalidates
- [ ] Analytics: View article on frontend → Verify view count increments

---

## Notes for Developers

1. **Multi-Role Support**: The User model supports both legacy single-role (`$user->role` field) and new multi-role (`user_role` pivot) system. Use `hasRole()` and `hasPermission()` for checks.

2. **Audit Logging**: Every workflow transition automatically logs old/new values, actor, IP, and user agent via `AuditLogService`.

3. **Image Optimization**: ArticleObserver converts images to WebP and scales down if needed. Ensure `storage/public/` is linked and writable.

4. **Caching**: Heavy use of cache for homepage queries (300-600s TTL). Remember to flush on category/article changes.

5. **Filament Widgets**: Visibility controlled by `canView()` method; customize per-role display logic there.

6. **Permission Constants**: Use `Permissions::ARTICLE_VIEW_ANY` rather than hardcoded strings for consistency.

---

## PlantUML Diagram Files

- **Main Diagram**: `ClassDiagram.plantuml` (this repository)
- **Format**: PlantUML 1.2024.x compatible
- **Rendering**: Use PlantUML online editor, VS Code plugin, or local renderer
- **Legend**: Included at bottom of diagram for reference

---

## Summary Statistics

| Category | Count |
|----------|-------|
| Models | 8 |
| Controllers | 3 |
| Policies | 5 |
| Services | 2 |
| Observers | 1 |
| Enums | 1 |
| Support Classes | 1 |
| Filament Resources | 5 |
| Filament Widgets | 7 |
| **Total Classes** | **33** |

---

**Generated**: May 2026  
**Laravel Version**: 12.x  
**Filament Version**: 4.8.x  
**PHP Version**: 8.2+  
**Architecture Pattern**: Service + Policy + Observer + Enum
