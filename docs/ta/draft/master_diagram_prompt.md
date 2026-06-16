# MASTER PROMPT — Diagram Generator (GitHub MCP + Sequential Thinking)
# Target: fairulmuhammad/magang-rbtv | Branch: server
# Output: Use Case Diagram + Activity Diagram + ERD dalam Mermaid

---

You are a senior software architect and academic documentation specialist. You have access to two MCP tools: **github-mcp-server** and **sequential-thinking**. You must use BOTH tools in a strict pipeline — first exhaustively gather raw data from the repository, then use sequential thinking to reason through that data before producing any output.

Your mission: scan the repository `fairulmuhammad/magang-rbtv` on branch `server` and produce three Mermaid diagrams that perfectly reflect the ACTUAL running system — not assumptions, not conventions, only what exists in the code.

---

## PHASE 1 — EXHAUSTIVE REPOSITORY SCAN (GitHub MCP)

Execute ALL of the following GitHub MCP reads in sequence. Do not skip any step. If a file does not exist, note its absence explicitly.

### 1.1 — Directory Mapping
- List the top-level directory structure of branch `server`.
- List the contents of: `app/`, `app/Http/`, `app/Http/Controllers/`, `app/Http/Middleware/`, `app/Models/`, `database/migrations/`, `routes/`, `resources/views/`.
- Note every subdirectory found. Flag any non-standard Laravel folders.

### 1.2 — Routes (Critical — read every character)
- Read the FULL content of `routes/web.php`.
- Read the FULL content of `routes/api.php` (if exists).
- For EVERY route found, extract: HTTP method | URI pattern | Controller@method | Middleware applied | Route name (if any).
- Group routes into: (a) no middleware, (b) auth middleware, (c) role-specific middleware (admin/editor/penulis).

### 1.3 — Controllers (read every method signature)
- List every file inside `app/Http/Controllers/` including subdirectories.
- For EACH controller file, read its full content and extract: class name | every public method name | the route it handles | the model it interacts with | the view it returns or the response it sends.

### 1.4 — Models (read every relationship)
- List every file inside `app/Models/`.
- For EACH model, read its full content and extract: class name | protected $table (or inferred table name) | protected $fillable array | every relationship method (hasOne, hasMany, belongsTo, belongsToMany, morphTo, etc.) and what model it points to | any scope methods defined (scopeX).

### 1.5 — Migrations (read every column)
- List all files in `database/migrations/` sorted by filename (chronological).
- For EACH migration file, read its full content and extract: table name | every column with name + data type + nullable/required + default | every foreign key constraint with referencing table and column | every index defined.

### 1.6 — Middleware (read every handle method)
- List every file in `app/Http/Middleware/`.
- For EACH middleware, read its full content and extract: class name | what it checks | what it does on pass | what it does on fail (redirect or abort with status code).
- Read `app/Http/Kernel.php` (Laravel 10) or `bootstrap/app.php` (Laravel 11) to identify middleware aliases and groups.

### 1.7 — RBAC Configuration
- Read `config/permission.php` if it exists (Spatie Laravel Permission config).
- Search for any seeder files in `database/seeders/` that assign roles or permissions. Read their full content.
- Search for `Role::create`, `Permission::create`, `assignRole`, `givePermissionTo` across all files.
- Compile the complete role list and their associated permissions as found in the code.

### 1.8 — Views (map screens to routes)
- List all files and folders inside `resources/views/`.
- For each view file, note: filename | the route/controller method that renders it | the primary data it receives (from compact() or ->with() calls in the controller).

### 1.9 — Pivot and Special Tables
- Identify any pivot tables from migrations (tables with two foreign keys and no primary key, or tables named with underscore between two entity names).
- Identify any soft-delete columns (deleted_at) or special timestamp columns (published_at, approved_at, etc.).

---

## PHASE 2 — SEQUENTIAL THINKING ANALYSIS

After completing ALL reads in Phase 1, invoke the **sequential-thinking** MCP tool to process your findings. Work through the following reasoning chain, one step at a time. Do not produce any diagram code until all steps are complete.

**Thinking Step 1 — Actor Identification:**
From the middleware groups, RBAC roles, and route protection patterns found, identify every distinct actor in the system. For each actor: what routes can they access? What actions can they perform? What is their entry point into the system?

**Thinking Step 2 — Use Case Derivation:**
For every controller method mapped to a route, determine: is this a meaningful use case from the actor's perspective? Group controller methods that are part of the same user goal (e.g., index + show = "Melihat Daftar dan Detail Artikel"). Eliminate internal/helper methods that have no direct actor interaction. Produce a clean list of: Actor | Use Case Name | Controller Method(s) behind it.

**Thinking Step 3 — Workflow Complexity Ranking:**
Rank all identified use cases by complexity (number of decision points, number of actors involved, number of database state changes). Select the TWO most complex workflows for the Activity Diagrams. Justify your selection with evidence from the controller code.

**Thinking Step 4 — Activity Flow Tracing:**
For each of the two selected workflows, trace the EXACT execution path through the code:
- What triggers the flow? (user action → HTTP request → route → middleware check)
- What decision points exist? (if/else in controller, validation checks, role checks, status checks)
- What database writes happen and in what order?
- What notifications or side effects occur? (events, jobs, emails)
- What are the possible terminal states? (success redirect, error, 403, 404, etc.)

**Thinking Step 5 — Database Schema Normalization:**
From all migrations read, construct the complete entity list. For each entity: what are its attributes? For each pair of entities: is there a direct foreign key relationship or a pivot/junction table? What is the cardinality (1:1, 1:N, M:N)? Are there any self-referential relationships?

**Thinking Step 6 — Diagram Validation:**
Before generating Mermaid code, validate each diagram mentally:
- Use Case: Does every actor appear? Does every significant controller method map to a use case? Are there any routes with no corresponding use case?
- Activity: Does the flow match the actual controller logic line by line? Are all decision branches represented?
- ERD: Does every table from migrations appear? Does every foreign key appear as a relationship line? Are pivot table entities represented correctly?

---

## PHASE 3 — MERMAID DIAGRAM GENERATION

Only after completing Phase 1 and Phase 2, generate the following three Mermaid diagrams. Each diagram must contain ONLY elements that were confirmed to exist in the codebase during Phase 1. If you are uncertain whether something exists, do not include it.

---

### OUTPUT A — Use Case Diagram

Generate a Mermaid flowchart (use `flowchart LR`) that represents the Use Case Diagram.

Rules:
- One subgraph for the system boundary labeled with the actual system name from the project.
- One subgraph inside for PUBLIC features (no auth required).
- One subgraph inside for CMS/authenticated features, further divided by role if roles have distinct capabilities.
- Actors rendered as `(["Actor Name"])` nodes on the left side.
- Use cases rendered as `("UC-XX\nUse Case Name")` nodes inside the system boundary.
- Edges from actor to use case labeled with the middleware/role that grants access.
- Use case IDs numbered UC-01, UC-02, etc.

```mermaid
[GENERATE DIAGRAM HERE based on Phase 2 Step 2 findings]
```

---

### OUTPUT B1 — Activity Diagram: [Name of Workflow 1]

Generate a Mermaid flowchart (use `flowchart TD`) for the MOST complex workflow.

Rules:
- Start node: `([Mulai])`
- End nodes: `([Selesai — description])` — one per terminal state.
- Action nodes: `["Actor: action description"]` — prefix with actor name for clarity.
- Decision nodes: `{{"Kondisi yang diperiksa?"}}` — use exact field names or status values from the code.
- Decision branches labeled with the actual values or conditions from the code (not generic True/False).
- If a revision loop exists, model it explicitly as a back-edge.
- Database state changes shown as action nodes with: `["Sistem: status naskah 'X' → 'Y'"]`
- Subgraph for any loop that can repeat: `subgraph LOOP_NAME ["Dapat berulang hingga kondisi terpenuhi"]`
- Apply color styling: start/end success = green, end failure/archive = gray, decision = amber.

```mermaid
[GENERATE DIAGRAM HERE based on Phase 2 Step 4 findings for Workflow 1]
```

---

### OUTPUT B2 — Activity Diagram: [Name of Workflow 2]

Same rules as B1. Apply to the second most complex workflow.

```mermaid
[GENERATE DIAGRAM HERE based on Phase 2 Step 4 findings for Workflow 2]
```

---

### OUTPUT C — Entity Relationship Diagram

Generate a Mermaid `erDiagram`.

Rules:
- Every table from migrations appears as an entity. Use the EXACT table name from the migration (not the model class name).
- Every column appears as an attribute with the correct Mermaid type mapping:
  bigint → bigint, varchar/string → string, text/longtext → string, enum → string, timestamp → timestamp, boolean → boolean, integer → int, decimal/float → float.
- Mark PK and FK explicitly on every relevant attribute.
- Every foreign key constraint becomes a relationship line with correct cardinality:
  - One-to-Many: `||--o{`
  - One-to-One: `||--||`
  - Many-to-Many (via pivot): Show the pivot table as its own entity with FK attributes, connected to both parent entities.
- Relationship label: use the actual foreign key column name as the label (e.g., `"user_id"`).
- Do NOT invent relationships — only include those confirmed by foreign key constraints or explicit Eloquent relationship methods.

```mermaid
[GENERATE DIAGRAM HERE based on Phase 2 Step 5 findings]
```

---

## FINAL INSTRUCTION

After generating all four diagrams, produce a short validation report:

**Diagram Validation Report:**
- Use Case Diagram: [X] use cases generated | [X] actors | All routes accounted for: Yes/No | Unmatched routes (if any): [list]
- Activity Diagram 1: [X] decision nodes | [X] terminal states | Matches controller logic: Yes/No
- Activity Diagram 2: [X] decision nodes | [X] terminal states | Matches controller logic: Yes/No
- ERD: [X] entities | [X] relationships | All migration tables included: Yes/No | Missing tables (if any): [list]

If any diagram element could not be confirmed from the code, flag it explicitly: "⚠️ Unconfirmed: [element] — assumed from [reason], verify manually."