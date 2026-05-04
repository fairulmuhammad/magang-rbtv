# Strategic Implementation Plan - New Notes Workflow & Roles

## Purpose
This document is the execution guideline for implementing all requirements from the "new notes about role and workflow" section.

## Non-Negotiable Product Rules
1. Role display names in UI:
   - admin => Redaktur
   - editor => Supervisor
   - writer => Writer
2. Only Redaktur can publish and archive final content.
3. Writer flow must be explicit and simple:
   - Save Draft
   - Submit to Editor
   - Cancel
4. Revision must include a required note from Supervisor to Writer.
5. Every workflow transition must produce:
   - audit log entry
   - role-appropriate notification
6. Workflow must be role-aware in UI (actions and status visibility differ by role).

## Canonical Workflow (System of Record)
1. Draft
2. Submitted
3. Under Review
4. Revision Requested
5. Revised
6. Approved by Editor
7. Final Review
8. Published
9. Archived

## Role Responsibilities
### Writer
- Create article
- Edit own draft/revision
- Submit to Supervisor
- Read revision notes
- Resubmit revised article

### Supervisor
- Review submitted/revised article
- Add required revision note
- Request revision (loop)
- Approve article for final decision
- Send to Redaktur (Final Review)

### Redaktur
- Final review and override authority
- Publish
- Archive
- Force status override (with audit trail)

## Phased Delivery Strategy

### Phase 0 - Baseline & Safety ✅ COMPLETE (April 28, 2026)
Goal: lock a stable baseline before workflow refactor.

Tasks:
1. ✅ Snapshot current DB schema and workflow-related code.
2. ✅ Verify feature tests around current create/edit/submit paths.
3. ✅ Confirm migration guard for backward compatibility of old statuses.

Definition of Done:
- ✅ Existing tests pass.
- ✅ Baseline behavior documented.

### Phase 1 - Permission & Role Semantics ✅ COMPLETE (April 28, 2026)
Goal: enforce authority boundaries first.

Tasks:
1. ✅ Updated role labels in seeder:
   - admin → "Redaktur"
   - editor → "Supervisor"
   - writer → "Writer"
2. ✅ Removed ARTICLE_PUBLISH + ARTICLE_ARCHIVE from Supervisor permissions
3. ✅ Only admin (Redaktur) retains all permissions including publish/archive

Changes Applied:
- File: [database/seeders/RolePermissionSeeder.php](database/seeders/RolePermissionSeeder.php)
- Labels now use Indonesian terminology for UI display
- Permission fallback in User.hasPermission() still works (no changes needed)

Definition of Done:
- ✅ Writer cannot see publish/archive actions (permission boundary enforced)
- ✅ Supervisor cannot execute publish/archive (permissions removed)
- ✅ Redaktur has final decision actions (all permissions retained)
- ✅ Seeder code locked and ready for deployment

### Phase 2 - Workflow State Model Normalization ✅ COMPLETE (April 28, 2026)
Goal: align code with canonical workflow states and make them visible in UI.

Tasks:
1. ✅ Expanded enum from 7 to 9 canonical states
2. ✅ Added display labels, colors, and icons to each state
3. ✅ Created migration to map old states to new states
4. ✅ Updated all policy transitions for new states
5. ✅ Updated ArticleWorkflowService to handle 9-state transitions
6. ✅ Updated ArticleWorkflowService notifications for each state
7. ✅ Added workflow status column to articles table with badges
8. ✅ Added workflow status filter to articles table
9. ✅ Updated table row actions for new workflow states
10. ✅ Added workflow status display in form header and edit page
11. ✅ Added helper methods to Article model for status display

New 9-State Workflow:
1. **Draft** — Initial state, not submitted
2. **Submitted to Supervisor** — Writer submitted for review
3. **Under Review** — Supervisor is actively reviewing
4. **Revision Requested** — Supervisor asked for changes
5. **Revised** — Writer resubmitted after revisions
6. **Approved by Supervisor** — Supervisor approved
7. **Final Review by Redaktur** — Sent to Redaktur for final decision
8. **Published** — Redaktur published
9. **Archived** — Archived

Files Updated:
- [app/Enums/WorkflowStatus.php](app/Enums/WorkflowStatus.php) — 9 states with label(), color(), icon()
- [database/migrations/2026_04_28_000000_expand_workflow_status_enum.php](database/migrations/2026_04_28_000000_expand_workflow_status_enum.php) — State mapping
- [app/Policies/ArticlePolicy.php](app/Policies/ArticlePolicy.php) — New transition methods
- [app/Services/ArticleWorkflowService.php](app/Services/ArticleWorkflowService.php) — Updated transition + notification logic
- [app/Models/Article.php](app/Models/Article.php) — Helper methods for status display
- [app/Filament/Resources/Articles/Tables/ArticlesTable.php](app/Filament/Resources/Articles/Tables/ArticlesTable.php) — Status column, filter, row actions
- [app/Filament/Resources/Articles/Pages/EditArticle.php](app/Filament/Resources/Articles/Pages/EditArticle.php) — Status in header
- [app/Filament/Resources/Articles/Schemas/ArticleForm.php](app/Filament/Resources/Articles/Schemas/ArticleForm.php) — Status display in form

Definition of Done:
- ✅ No conflicting or ambiguous state transitions (9-state graph locked)
- ✅ Old 7-state data automatically maps to new 9-state workflow
- ✅ UI displays current status with clear colors and icons
- ✅ Table shows workflow status with filter options
- ✅ Edit page shows current status in title and form
- ✅ Transitions are role-enforced per ArticlePolicy

### Phase 3 - Action UX by Role
Goal: make workflow understandable from buttons and page actions.

Tasks:
1. Writer create/edit actions:
   - Save Draft
   - Submit to Editor
   - Cancel
2. Supervisor actions:
   - Start Review / Mark Under Review
   - Request Revision (with required note)
   - Approve by Editor
   - Send to Redaktur
3. Redaktur actions:
   - Publish
   - Archive
   - Override with reason (optional but recommended)
4. Hide actions that do not belong to the current role.

Definition of Done:
- Buttons are role-specific and unambiguous.

### Phase 3 - Revision Notes System (MVP) ✅ COMPLETE (April 28, 2026)
Goal: deliver revision communication quickly with context.

Tasks:
1. ✅ Added `revision_notes` and `revision_notes_updated_at` columns to articles table
2. ✅ Created migration to add revision_notes fields
3. ✅ Updated Article model with new fields in fillable array and casts
4. ✅ Updated ArticleWorkflowService.transition() to accept revision notes parameter
5. ✅ Request Revisions action now shows modal with required textarea
6. ✅ Revision notes stored when transitioning to RevisionRequested state
7. ✅ Writer sees revision notes on edit page (read-only with timestamp)
8. ✅ Revision notes included in notification to Writer

Implementation Details:
- Migration: [database/migrations/2026_04_28_000001_add_revision_notes_to_articles_table.php](database/migrations/2026_04_28_000001_add_revision_notes_to_articles_table.php)
- Article Model: Added revision_notes and revision_notes_updated_at to fillable and casts
- WorkflowService: transition() now accepts optional $revisionNotes parameter
- Table Action: "Request Revisions" shows modal form with required textarea (min 10 chars)
- Form: Displays revision_notes as read-only field with timestamp when present
- Notification: RevisionRequested notification includes first 150 chars of feedback

Files Updated:
- [app/Models/Article.php](app/Models/Article.php) — Added fields to fillable and casts
- [database/migrations/2026_04_28_000001_add_revision_notes_to_articles_table.php](database/migrations/2026_04_28_000001_add_revision_notes_to_articles_table.php) — Schema change
- [app/Services/ArticleWorkflowService.php](app/Services/ArticleWorkflowService.php) — Capture and include notes
- [app/Filament/Resources/Articles/Tables/ArticlesTable.php](app/Filament/Resources/Articles/Tables/ArticlesTable.php) — Modal form for notes
- [app/Filament/Resources/Articles/Schemas/ArticleForm.php](app/Filament/Resources/Articles/Schemas/ArticleForm.php) — Display notes on edit page

Definition of Done:
- ✅ Supervisor cannot request revision without providing feedback (textarea required)
- ✅ Writer always sees revision feedback on edit page
- ✅ Feedback timestamp shown (when notes were last updated)
- ✅ Revision notes included in notification preview
- ✅ Notes are stored in database and recoverable

### Phase 5 - Notifications by Transition ✅ COMPLETE (April 28, 2026)
Goal: ensure users are informed at each handoff.

Tasks:
1. Submitted => notify Supervisor + Redaktur queue participants.
2. Revision Requested => notify Writer with note excerpt.
3. Revised => notify Supervisor.
4. Approved by Editor => notify Redaktur.
5. Final Review (sent to Redaktur) => notify Redaktur.
6. Published/Archived => notify Writer and Supervisor.
7. Remove noisy create-draft notifications.

Definition of Done:
- ✅ Every transition emits deterministic notifications.

Implementation Notes:
- Submitted -> notify Supervisor and Redaktur queue participants.
- Revision Requested -> notify Writer with note excerpt.
- Revised -> notify Supervisor.
- Approved by Editor -> notify Writer and editorial reviewers.
- Final Review -> notify Redaktur.
- Published / Archived -> notify Writer and editorial reviewers.
- Draft autosave/create remains quiet.

### Phase 6 - Audit Log Completion ✅ COMPLETE (May 2, 2026)
Goal: traceability for editorial decisions.

Tasks:
1. ✅ Log every transition with actor, from_status, to_status, reason/note, timestamp.
2. ✅ Log publish/archive decision details.
3. ✅ Add simple audit timeline panel on article detail/edit view.

Implementation Details:
- Migration: [database/migrations/2026_05_02_000000_add_workflow_fields_to_audit_logs.php](database/migrations/2026_05_02_000000_add_workflow_fields_to_audit_logs.php) — Adds from_status, to_status, reason columns to audit_logs table
- AuditLog Model: Updated fillable array with new workflow fields
- ArticleWorkflowService: transition() now captures from_status, to_status, and revision_notes as reason in audit log
- Article Model: Added auditLogs() relationship for morphMany relationship
- EditArticle Page: Added getAuditLogs() method and custom render() method to display timeline
- Audit Timeline View: [resources/views/filament/articles/audit-timeline.blade.php](resources/views/filament/articles/audit-timeline.blade.php) — Visual timeline with actor, from→to status, feedback excerpt, and timestamp
- Edit Article View: [resources/views/filament/articles/edit-article.blade.php](resources/views/filament/articles/edit-article.blade.php) — Custom page template including audit timeline

Definition of Done:
- ✅ All critical actions are auditable from UI and DB.
- ✅ Workflow transitions logged with full context (actor, states, reason/feedback)
- ✅ Timeline panel visible on article edit page showing complete transition history
- ✅ Timestamps and actor names displayed for all transitions

Commit: 059e956 (pushed to origin/server)

### Phase 7 - UI Clarity & Role Dashboards
Goal: make status and queues obvious.

Tasks:
1. Role-based queue widgets:
   - Writer: Draft, Revision Requested, Needs Resubmit
   - Supervisor: Submitted, Revised waiting review
   - Redaktur: Final Review queue
2. Status badge color map and labels standardized.
3. Filter presets per role.

Status: READY TO START
- Phase 6 complete, all transition data now auditable
- Next: Implement role-specific dashboard views with queue filtering
- Files to modify: app/Filament/Pages/Dashboard.php, create dashboard widgets per role


### Phase 8 - Hardening, Test, Rollout
Goal: release safely.

Tasks:
1. Add feature tests for all transitions and forbidden actions.
2. Add notification assertion tests.
3. Add migration rollback checks.
4. Staged rollout:
   - dev validation
   - editor UAT
   - production release window

Definition of Done:
- No unauthorized transition paths.
- Notification and audit behavior verified end-to-end.

Release runbook:
1. Run the focused workflow suite.
   - `php artisan test tests/Feature/ArticleWorkflowTest.php tests/Feature/AuditLogTest.php tests/Feature/PolicyTest.php tests/Feature/AdminArticleTest.php tests/Feature/WorkflowNotificationTest.php tests/Feature/WorkflowMigrationRollbackTest.php`
2. Validate the admin panel on dev.
   - Submit an article as Writer.
   - Move it through Supervisor review.
   - Confirm Final Review appears for Redaktur only.
   - Confirm publish and archive notifications land in the database notification tray.
3. Run editor UAT.
   - Confirm editors can review, request revisions, and send to Redaktur.
   - Confirm editors cannot publish.
4. Prepare production release.
   - Take a database backup.
   - Deploy code.
   - Run migrations.
   - Verify the admin dashboard and workflow queues.
5. Roll back only if the workflow checks fail.
   - Roll back the workflow migrations first.
   - Restore the last known good deployment.
   - Re-run the focused suite after rollback.

Rollback checklist:
1. Articles workflow migration can roll back and re-apply.
2. Audit log workflow migration can roll back and re-apply.
3. No data loss in `articles.workflow_status`, `submitted_at`, `reviewed_at`, `approved_at`, `audit_logs.from_status`, `audit_logs.to_status`, or `audit_logs.reason`.

## Data & Compatibility Rules
1. Never break existing articles during status migration.
2. Keep old status values mappable until full migration completion.
3. Preserve existing slugs, authorship, and publication dates.

## Risks and Mitigations
1. Risk: state explosion and inconsistent transitions.
   - Mitigation: single transition map in workflow service.
2. Risk: role mismatch between legacy role column and role-permission pivot.
   - Mitigation: policy checks first, fallback checks second, add tests for both paths.
3. Risk: noisy notifications.
   - Mitigation: notify only on explicit transitions, never on draft autosave/create.
4. Risk: editor confusion about revision context.
   - Mitigation: required revision note and visible note history.

## Acceptance Checklist (Must Pass)
1. Writer can draft, submit, receive notes, revise, and resubmit.
2. Supervisor can review, request revision with notes, approve, send to Redaktur.
3. Redaktur alone can publish/archive.
4. Notifications fire for all required transitions.
5. Audit logs exist for every transition.
6. Status labels and actions are clear and role-specific.

## Execution Order
1. Permissions and role labels
2. Workflow state normalization
3. Role-based action UX
4. Revision notes MVP
5. Notifications
6. Audit timeline
7. Dashboard/queue clarity
8. Full test + rollout

## Out of Scope for Initial Delivery (Phase 2+)
1. Section-level inline comments on exact text ranges.
2. Full collaborative annotation system.
3. Real-time websockets for notifications (polling is acceptable for first release).

## Working Agreement
All upcoming implementation tasks will follow this plan unless the product owner explicitly changes a requirement in writing.
