# Kabar Jogja CMS - System Visualization & Analysis Report

Based on an exhaustive scan of the `server` branch repository, including controllers, models, migrations, Filament UI actions, and notification services, the following system behavior has been mapped.

## 1. System Analysis & Workflow Gaps

The actual implementation heavily utilizes Laravel Filament for the CMS and a custom `ArticleWorkflowService` to manage state transitions.

> [!WARNING]
> **IDENTIFIED WORKFLOW GAPS (What's missing in the UI vs Backend):**
> 1. **Missing Archive UI Action:** The backend `ArticleWorkflowService` has full support and notifications for transitioning an article to `WorkflowStatus::Archived`. However, `EditArticle.php` and `ArticlesTable.php` **do not have** an `Archive` action button. Admins cannot archive articles without manual DB intervention.
> 2. **Revised to Under Review Bypass:** The theoretical workflow expects an Editor to explicitly "Start Review" again after a writer resubmits a revised article. In the code, the Editor can directly click "Approve" or "Request Revisions" from the `REVISED` state without transitioning back to `UNDER_REVIEW`.
> 3. **No Explicit Return-to-Draft:** If an article is completely rejected, there is no action to demote it explicitly from `FinalReview` or `UnderReview` back to `Draft` status (only "Request Revisions" which goes to `RevisionRequested`).
> [!INFO]
> **WORKFLOW GAP STATUS (updated):**
> 1. **Archive UI Action — implemented:** The Filament UI now exposes an `Archive` action so admins can archive articles via the UI instead of manual DB changes. See [app/Filament/Resources/Articles/Pages/EditArticle.php](app/Filament/Resources/Articles/Pages/EditArticle.php) and [app/Filament/Resources/Articles/Tables/ArticlesTable.php](app/Filament/Resources/Articles/Tables/ArticlesTable.php).
> 2. **Revised → Under Review (clarified):** Previously editors could act directly from `Revised`, bypassing an explicit review step. We updated the workflow so `Start Review` is the canonical review entry; `Start Review` is available from both `Submitted` and `Revised` to resume the cycle, while `approve`/`requestRevisions` remain gated to `UnderReview` to keep decisions auditable. See [app/Policies/ArticlePolicy.php](app/Policies/ArticlePolicy.php) and the Filament UI files above. Tests were added: [tests/Feature/WorkflowTransitionsTest.php](tests/Feature/WorkflowTransitionsTest.php).
> 3. **Return-to-Draft — implemented:** A `Return to Draft` action was added (Edit + Table), with policy checks, required reason input, persistence of the reason into `revision_notes`, and a database notification to the author. See [app/Services/ArticleWorkflowService.php](app/Services/ArticleWorkflowService.php) and [app/Policies/ArticlePolicy.php](app/Policies/ArticlePolicy.php).

---

## 2. Use Case Diagram

This diagram maps the three core user roles (Writer, Editor/Supervisor, Admin/Redaktur) to their exact permitted actions within the Filament CMS and the Public interface.

```mermaid
usecaseDiagram
    actor PublicUser as "Public Reader"
    actor Writer as "Penulis (Writer)"
    actor Editor as "Supervisor (Editor)"
    actor Admin as "Redaktur (Admin)"

    package "Kabar Jogja Public Portal" {
        usecase "View Homepage" as UC_Home
        usecase "View Articles" as UC_ViewArt
        usecase "View Category/Tags" as UC_Cat
        usecase "Search Articles" as UC_Search
    }

    package "Filament CMS Panel" {
        usecase "Login to CMS" as UC_Login
        
        usecase "Create Draft" as UC_Draft
        usecase "Edit Own Draft" as UC_EditSelf
        usecase "Submit to Editor" as UC_Submit
        usecase "Resubmit Revised" as UC_Resubmit
        
        usecase "View Writer Queue" as UC_QueueWriter
        usecase "View Supervisor Queue" as UC_QueueSuper
        usecase "View Redaktur Queue" as UC_QueueRedaktur

        usecase "Start Review" as UC_StartReview
        usecase "Request Revisions" as UC_RequestRev
        usecase "Approve & Send to Admin" as UC_Approve

        usecase "Publish Article" as UC_Publish
        usecase "Manage Categories" as UC_ManageCat
        usecase "Manage Tags" as UC_ManageTags
        usecase "Manage Users & Roles" as UC_ManageUsers
        usecase "Manage Ads" as UC_ManageAds
    }

    PublicUser --> UC_Home
    PublicUser --> UC_ViewArt
    PublicUser --> UC_Cat
    PublicUser --> UC_Search

    Writer --> UC_Login
    Editor --> UC_Login
    Admin --> UC_Login

    Writer --> UC_Draft
    Writer --> UC_EditSelf
    Writer --> UC_Submit
    Writer --> UC_Resubmit
    Writer --> UC_QueueWriter

    Editor --> UC_QueueSuper
    Editor --> UC_StartReview
    Editor --> UC_RequestRev
    Editor --> UC_Approve
    
    %% Editors can also view and edit articles
    Editor --> UC_EditSelf 

    Admin --> UC_QueueRedaktur
    Admin --> UC_Publish
    Admin --> UC_ManageCat
    Admin --> UC_ManageTags
    Admin --> UC_ManageUsers
    Admin --> UC_ManageAds
```
flowchart TD
    PublicUser["Public Reader"]
    Writer["Penulis (Writer)"]
    Editor["Supervisor (Editor)"]
    Admin["Redaktur (Admin)"]

    subgraph KabarJogja["Kabar Jogja Public Portal"]
        UC_Home["View Homepage"]
        UC_ViewArt["View Articles"]
        UC_Cat["View Category/Tags"]
        UC_Search["Search Articles"]
    end

    subgraph FilamentCMS["Filament CMS Panel"]
        UC_Login["Login to CMS"]
        
        UC_Draft["Create Draft"]
        UC_EditSelf["Edit Own Draft"]
        UC_Submit["Submit to Editor"]
        UC_Resubmit["Resubmit Revised"]
        
        UC_QueueWriter["View Writer Queue"]
        UC_QueueSuper["View Supervisor Queue"]
        UC_QueueRedaktur["View Redaktur Queue"]

        UC_StartReview["Start Review"]
        UC_RequestRev["Request Revisions"]
        UC_Approve["Approve & Send to Admin"]

        UC_Publish["Publish Article"]
        UC_ManageCat["Manage Categories"]
        UC_ManageTags["Manage Tags"]
        UC_ManageUsers["Manage Users & Roles"]
        UC_ManageAds["Manage Ads"]
    end

    PublicUser --> UC_Home
    PublicUser --> UC_ViewArt
    PublicUser --> UC_Cat
    PublicUser --> UC_Search

    Writer --> UC_Login
    Editor --> UC_Login
    Admin --> UC_Login

    Writer --> UC_Draft
    Writer --> UC_EditSelf
    Writer --> UC_Submit
    Writer --> UC_Resubmit
    Writer --> UC_QueueWriter

    Editor --> UC_QueueSuper
    Editor --> UC_StartReview
    Editor --> UC_RequestRev
    Editor --> UC_Approve
    
    %% Editors can also view and edit articles
    Editor --> UC_EditSelf

    Admin --> UC_QueueRedaktur
    Admin --> UC_Publish
    Admin --> UC_ManageCat
    Admin --> UC_ManageTags
    Admin --> UC_ManageUsers
    Admin --> UC_ManageAds
---

## 3. Activity Diagram (Article Lifecycle Loop)

This diagram focuses strictly on the complex `Draft -> Publish` workflow, mapping exactly the Actions configured in `app/Filament/Resources/Articles/Pages/EditArticle.php` and `ArticleWorkflowService.php`.

```mermaid
flowchart TD
    %% Actors
    subgraph Writer[Penulis / Writer]
        W1([Create Article])
        W2[Save as Draft]
        W3[Submit to Editor]
        W4[Read Revision Notes]
        W5[Revise Article]
        W6[Submit Revised]
    end

    subgraph Editor[Supervisor / Editor]
        E1[Receive Notification]
        E2[Start Review]
        E3{Decide Outcome?}
        E4[Request Revisions]
        E5[Approve & Send to Redaktur]
    end

    subgraph Admin[Redaktur / Admin]
        A1[Receive Notification]
        A2[Final Review]
        A3[Publish Article]
        A4[Archive Article *No UI]
    end

    subgraph System[System & DB]
        S_Draft[(Status: Draft)]
        S_Sub[(Status: Submitted)]
        S_RevReq[(Status: RevisionRequested)]
        S_Rev[(Status: Revised)]
        S_App[(Status: ApprovedByEditor)]
        S_Final[(Status: FinalReview)]
        S_Pub[(Status: Published)]
        
        Log[AuditLogService \n Records Action]
    end

    W1 --> W2 --> S_Draft
    W2 --> W3
    W3 --> S_Sub
    S_Sub -- Notification --> E1
    E1 --> E2
    E2 --> E3
    E3 -- Needs Work --> E4
    E4 --> S_RevReq
    S_RevReq -- Notification --> W4
    W4 --> W5
    W5 --> W6
    W6 --> S_Rev
    S_Rev -- Notification --> E1
    E3 -- Approved --> E5
    E5 --> S_App
    S_App --> S_Final
    S_Final -- Notification --> A1
    A1 --> A2
    A2 --> A3
    A3 --> S_Pub
    
    A2 -- *Gap* --> A4
    
    %% Connect all status changes to Audit Log
    S_Sub -.-> Log
    S_RevReq -.-> Log
    S_Rev -.-> Log
    S_App -.-> Log
    S_Final -.-> Log
    S_Pub -.-> Log
```

---

## 4. State Machine Diagram

This formally models the exact values stored in the `workflow_status` column and mapped by the `WorkflowStatus` enum.

```mermaid
stateDiagram-v2
    [*] --> Draft : Create Article
    
    Draft --> Submitted : submitToEditor()
    
    Submitted --> UnderReview : startReview()
    
    UnderReview --> RevisionRequested : requestRevisions(notes)
    UnderReview --> ApprovedByEditor : approveByEditor()
    
    RevisionRequested --> Revised : submitToEditor() [Submit Revised]
    
    Revised --> RevisionRequested : requestRevisions(notes)
    Revised --> ApprovedByEditor : approveByEditor()
    
    ApprovedByEditor --> FinalReview : sendToRedaktur()
    
    FinalReview --> Published : publish()
    FinalReview --> Archived : archive() [System Level]
    
    Published --> [*]
    Archived --> [*]
```

---

## 5. Entity Relationship Diagram (ERD)

This normalized database structure reflects the exact Laravel migrations up to `2026_05_02_000000_create_audit_logs_table.php`.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        string role "writer|editor|admin"
        timestamp email_verified_at
    }

    articles {
        bigint id PK
        bigint user_id FK "Writer"
        bigint category_id FK
        bigint reviewed_by FK "Editor"
        bigint approved_by FK "Admin"
        string title
        string slug
        string excerpt
        text content
        string featured_image_url
        string status "draft|published|archived"
        string workflow_status "draft|submitted|under_review|..."
        text revision_notes
        timestamp revision_notes_updated_at
        timestamp submitted_at
        timestamp reviewed_at
        timestamp approved_at
        timestamp published_at
        boolean is_featured
        boolean is_popular
        integer display_priority
        integer views_count
    }

    categories {
        bigint id PK
        string name
        string slug
        string description
        string color
    }

    tags {
        bigint id PK
        string name
        string slug
    }

    article_tag {
        bigint article_id FK
        bigint tag_id FK
    }

    ads {
        bigint id PK
        string title
        string position
        string image_url
        string target_url
        integer clicks
        boolean is_active
        timestamp starts_at
        timestamp ends_at
    }

    audit_logs {
        bigint id PK
        bigint actor_id FK "users.id"
        string target_type "Model Class"
        bigint target_id "Model ID"
        string action "e.g. article.workflow.transition"
        string from_status
        string to_status
        text reason "Stores revision notes"
        json old_values
        json new_values
        string ip_address
    }

    analytics {
        bigint id PK
        string trackable_type
        bigint trackable_id
        string session_id
        string ip_address
        string user_agent
    }

    %% Relationships
    users ||--o{ articles : "writes (user_id)"
    users ||--o{ articles : "reviews (reviewed_by)"
    users ||--o{ articles : "approves (approved_by)"
    users ||--o{ audit_logs : "performs (actor_id)"
    
    categories ||--o{ articles : "contains"
    
    articles ||--o{ article_tag : "has"
    tags ||--o{ article_tag : "has"
    
    articles ||--o{ audit_logs : "tracked in (target_id)"
    articles ||--o{ analytics : "tracked in (trackable_id)"
    ads ||--o{ analytics : "tracked in (trackable_id)"
```
