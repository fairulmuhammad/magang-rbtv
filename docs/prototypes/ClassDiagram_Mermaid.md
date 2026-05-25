# Class Diagram - Mermaid Fallback Version
# Alternative to PlantUML for browsers/tools that don't support PlantUML

```mermaid
classDiagram
    %% ============================================
    %% ENUMS
    %% ============================================
    class WorkflowStatus {
        <<enum>>
        Draft
        Submitted
        UnderReview
        RevisionRequested
        Revised
        ApprovedByEditor
        FinalReview
        Published
        Archived
        label()* string
        color()* string
        icon()* string
        options()* array
    }

    %% ============================================
    %% MODELS
    %% ============================================
    class User {
        <<model>>
        int id
        string name
        string email
        string password
        string role
        datetime email_verified_at
        articles() HasMany
        roles() BelongsToMany
        hasRole(role) bool
        hasPermission(permission) bool
        isAdmin() bool
        isEditor() bool
        isWriter() bool
        canAccessPanel(panel) bool
    }

    class Article {
        <<model>>
        int id
        int user_id
        int category_id
        string title
        string slug
        text content
        string excerpt
        string featured_image_url
        string status
        string workflow_status
        datetime submitted_at
        datetime reviewed_at
        datetime approved_at
        int reviewed_by
        int approved_by
        datetime published_at
        text revision_notes
        boolean is_featured
        boolean is_popular
        boolean is_trending
        int display_priority
        int views_count
        user() BelongsTo
        category() BelongsTo
        tags() BelongsToMany
        reviewer() BelongsTo
        approver() BelongsTo
        analytics() HasMany
        auditLogs() MorphMany
        getWorkflowStatusEnum() WorkflowStatus
        getWorkflowStatusLabel() string
        getWorkflowStatusColor() string
    }

    class Category {
        <<model>>
        int id
        string name
        string slug
        string description
        string color
        boolean is_active
        int articles_count
        articles() HasMany
        getRouteKeyName() string
    }

    class Tag {
        <<model>>
        int id
        string name
        string slug
        string description
        string color
        boolean is_active
        articles() BelongsToMany
        getRouteKeyName() string
    }

    class Ad {
        <<model>>
        int id
        string title
        string image_url
        string link_url
        string position
        string status
        int clicks
        int views
        datetime last_clicked_at
        scopeActive()* Builder
        scopePosition()* Builder
        getByPosition()* Collection
        getCachedByPosition()* Collection
    }

    class Analytics {
        <<model>>
        int id
        int article_id
        string ip_address
        string user_agent
        datetime viewed_at
        article() BelongsTo
        recordView()* Analytics
    }

    class Role {
        <<model>>
        int id
        string name
        string label
        string description
        permissions() BelongsToMany
        users() BelongsToMany
    }

    class Permission {
        <<model>>
        int id
        string name
        string label
        string group
        string description
        roles() BelongsToMany
    }

    class AuditLog {
        <<model>>
        int id
        int actor_id
        string action
        string from_status
        string to_status
        string reason
        string target_type
        int target_id
        array old_values
        array new_values
        string ip_address
        string user_agent
        datetime created_at
        actor() BelongsTo
    }

    %% ============================================
    %% SUPPORT & ENUMS
    %% ============================================
    class Permissions {
        <<static>>
        ARTICLE_VIEW_ANY$
        ARTICLE_VIEW_OWN$
        ARTICLE_CREATE$
        ARTICLE_UPDATE_ANY$
        ARTICLE_UPDATE_OWN$
        ARTICLE_SUBMIT$
        ARTICLE_REVIEW$
        ARTICLE_APPROVE$
        ARTICLE_PUBLISH$
        ARTICLE_ARCHIVE$
        CATEGORY_MANAGE$
        TAG_MANAGE$
        AD_MANAGE$
        USER_MANAGE$
        ROLE_MANAGE$
        AUDIT_VIEW$
        WORKFLOW_MANAGE$
        all()* array
    }

    %% ============================================
    %% SERVICES
    %% ============================================
    class ArticleWorkflowService {
        auditLogService AuditLogService
        __construct(auditLogService)
        transition(article, to, actor, revisionNotes) Article
        sendWorkflowNotification(article, to, actor) void
        createAuditLog(...) void
    }

    class AuditLogService {
        log(actorId, action, target, oldValues, newValues) AuditLog
    }

    %% ============================================
    %% POLICIES
    %% ============================================
    class ArticlePolicy {
        viewAny(user) bool
        view(user, article) bool
        create(user) bool
        update(user, article) bool
        delete(user, article) bool
        restore(user, article) bool
        forceDelete(user, article) bool
        submit(user, article) bool
        startReview(user, article) bool
        requestRevisions(user, article, notes) bool
        approveByEditor(user, article) bool
        submitRevised(user, article) bool
        sendToRedaktur(user, article) bool
        publish(user, article) bool
        archive(user, article) bool
    }

    class UserPolicy {
        viewAny(user) bool
        view(user, user) bool
        create(user) bool
        update(user, user) bool
        delete(user, user) bool
    }

    class CategoryPolicy {
        viewAny(user) bool
        view(user, category) bool
        create(user) bool
        update(user, category) bool
        delete(user, category) bool
    }

    class TagPolicy {
        viewAny(user) bool
        view(user, tag) bool
        create(user) bool
        update(user, tag) bool
        delete(user, tag) bool
    }

    class AdPolicy {
        viewAny(user) bool
        view(user, ad) bool
        create(user) bool
        update(user, ad) bool
        delete(user, ad) bool
    }

    %% ============================================
    %% OBSERVERS
    %% ============================================
    class ArticleObserver {
        saving(article) void
        created(article) void
        updated(article) void
        deleted(article) void
        incrementCategoryCount(id) void
        decrementCategoryCount(id) void
        flushCategoryCaches() void
    }

    %% ============================================
    %% CONTROLLERS
    %% ============================================
    class ArticleController {
        show(article) View
        category(category) View
        tag(tag) View
        search(request) View
    }

    class HomeController {
        index() View
    }

    class AdClickController {
        click(request) RedirectResponse
    }

    %% ============================================
    %% FILAMENT RESOURCES
    %% ============================================
    class ArticleResource {
        <<filament_resource>>
        canViewAny()$ bool
        canCreate()$ bool
        canEdit(record)$ bool
        canDelete(record)$ bool
        canDeleteAny()$ bool
        form(schema)$ Schema
        table(table)$ Table
        getPages()$ array
    }

    class UserResource {
        <<filament_resource>>
        form(schema)$ Schema
        table(table)$ Table
    }

    class CategoryResource {
        <<filament_resource>>
        form(schema)$ Schema
        table(table)$ Table
    }

    class TagResource {
        <<filament_resource>>
        form(schema)$ Schema
        table(table)$ Table
    }

    class AdResource {
        <<filament_resource>>
        form(schema)$ Schema
        table(table)$ Table
    }

    %% ============================================
    %% FILAMENT PAGES
    %% ============================================
    class Dashboard {
        <<filament_page>>
        getWidgets() array
        getColumns() int
        content(schema) Schema
    }

    class ListArticles {
        <<filament_page>>
    }

    class CreateArticle {
        <<filament_page>>
    }

    class EditArticle {
        <<filament_page>>
    }

    %% ============================================
    %% FILAMENT WIDGETS
    %% ============================================
    class WriterWorkflowWidget {
        <<filament_widget>>
        canView() bool
        getTitle() string
    }

    class SupervisorWorkflowWidget {
        <<filament_widget>>
        canView() bool
        getTitle() string
    }

    class RedakturWorkflowWidget {
        <<filament_widget>>
        canView() bool
        getTitle() string
    }

    class StatsOverviewWidget {
        <<filament_widget>>
        getColumns() int
    }

    class ArticlesChartWidget {
        <<filament_widget>>
    }

    class LatestArticlesWidget {
        <<filament_widget>>
    }

    class WorkflowQueueWidget {
        <<filament_widget>>
    }

    %% ============================================
    %% RELATIONSHIPS
    %% ============================================
    
    %% Article relationships
    Article "1" --> "1" User : written_by
    Article "1" --> "1" User : reviewed_by
    Article "1" --> "1" User : approved_by
    Article "1" --> "1" Category : belongs_to
    Article "*" --> "*" Tag : tagged_with
    Article "1" --> "*" Analytics : has
    Article "1" --> "*" AuditLog : target

    %% User relationships
    User "1" --> "*" Article : writes
    User "*" --> "*" Role : has_roles
    User "1" --> "*" AuditLog : logs_via_actor

    %% Category relationships
    Category "1" --> "*" Article : has

    %% Role & Permission relationships
    Role "*" --> "*" Permission : has_permissions
    Role "*" --> "*" User : assigned_to

    %% Service relationships
    ArticleWorkflowService --> AuditLogService : uses
    ArticleWorkflowService --> Article : transitions
    ArticleWorkflowService --> WorkflowStatus : uses
    AuditLogService --> AuditLog : creates

    %% Policy relationships
    ArticlePolicy --> Article : authorizes
    ArticlePolicy --> User : checks_permissions
    UserPolicy --> User : authorizes
    CategoryPolicy --> Category : authorizes
    TagPolicy --> Tag : authorizes
    AdPolicy --> Ad : authorizes

    %% Observer relationships
    ArticleObserver --> Article : observes
    ArticleObserver --> Category : updates_count

    %% Controller relationships
    ArticleController --> Article : displays
    ArticleController --> Analytics : records
    ArticleController --> Category : filters_by
    ArticleController --> Tag : filters_by
    HomeController --> Article : displays
    HomeController --> Category : displays
    AdClickController --> Ad : tracks

    %% Filament resource relationships
    ArticleResource --> Article : manages
    UserResource --> User : manages
    CategoryResource --> Category : manages
    TagResource --> Tag : manages
    AdResource --> Ad : manages

    %% Filament page relationships
    Dashboard --> Article : displays
    ListArticles --> Article : lists
    CreateArticle --> Article : creates
    EditArticle --> Article : edits

    %% Widget relationships
    WriterWorkflowWidget --> Article : displays
    SupervisorWorkflowWidget --> Article : displays
    RedakturWorkflowWidget --> Article : displays
    StatsOverviewWidget --> Article : displays
```

---

## Legend

| Symbol | Meaning |
|--------|---------|
| `<<enum>>` | Backed Enum |
| `<<model>>` | Eloquent Model |
| `<<filament_resource>>` | Filament Resource Class |
| `<<filament_page>>` | Filament Page/Component |
| `<<filament_widget>>` | Filament Dashboard Widget |
| `<<static>>` | Static Class / Constants |
| `*` | Required/Important Method |
| `$` | Static Property/Method |
| `1 --> *` | One-to-Many Relationship |
| `* --> *` | Many-to-Many Relationship |
| `-->` | Association/Dependency |

---

## Notes for PlantUML Rendering

- This Mermaid version captures the same relationships as the PlantUML diagram
- For full details (attribute visibility, return types, complete method signatures), refer to `ClassDiagram.plantuml`
- Some complex multiplicity notations are simplified in Mermaid; use PlantUML for precise cardinality markers
