## Task
Analyze the Laravel project in the current workspace and generate a comprehensive **Class Diagram** in PlantUML format. Focus on application-specific classes, not Laravel framework internals.

## Context
This is a Laravel project. I need a class diagram that visualizes the architecture, relationships, and dependencies of the custom application code.

## Instructions

### 1. Discovery Phase
Scan the following directories and identify all relevant PHP classes:
- `app/Models/` or `app/` (Models)
- `app/Http/Controllers/` (Controllers)
- `app/Http/Requests/` (Form Requests)
- `app/Services/` (Services)
- `app/Repositories/` (Repositories)
- `app/Traits/` (Traits)
- `app/Interfaces/` or `app/Contracts/` (Interfaces)
- `app/Observers/` (Observers)
- `app/Policies/` (Policies)
- `app/Jobs/` / `app/Events/` / `app/Listeners/` (if exists)
- `app/Mail/` / `app/Notifications/` (if exists)
- `database/factories/` / `database/seeders/` (optional, mention if relevant)
- `app/Http/Resources/` (if exists)
- `app/Actions/` (if exists)
- `app/DataTransferObjects/` (if exists)
- `app/Rules/` (if exists)

### 2. Extraction Rules
For each class, extract:
- **Class Name** (with namespace)
- **Type**: Abstract Class, Concrete Class, Interface, Trait, Enum
- **Properties**: Visibility, type hints, default values (especially for Models: $fillable, $casts, $table, $primaryKey, $timestamps)
- **Methods**: Visibility, return types, key parameters (focus on public methods, especially in Controllers and Services)
- **Relationships**:
  - `extends` (inheritance)
  - `implements` (interface realization)
  - `uses` (trait composition)
  - **Eloquent Relationships**: `hasOne`, `hasMany`, `belongsTo`, `belongsToMany`, `hasManyThrough`, `morphTo`, `morphMany`, `morphToMany` (draw as associations with multiplicity)
  - **Dependency Injection**: Constructor-injected classes (draw as dependency arrows)
  - **Static/Facade usage**: Note if a class uses facades like `Auth::`, `Storage::`, `Cache::`, `Log::`

### 3. Laravel-Specific Patterns to Capture
- **Eloquent Models**: Show inheritance from `Illuminate\Database\Eloquent\Model`. Show relationships between models.
- **Controllers**: Show inheritance from `App\Http\Controllers\Controller` (or base controller). Show injected Services/Repositories/Requests.
- **Form Requests**: Show inheritance from `Illuminate\Foundation\Http\FormRequest`. Show which Controllers use which Requests.
- **Middleware**: Show if custom middleware exists and where it's applied (if detectable from routes or controller constructors).
- **Policies**: Show which Model a Policy governs (if naming convention follows `ModelNamePolicy`).
- **Traits**: Show which classes use which Traits.
- **Observers**: Show which Model an Observer watches.
- **Service Providers**: Note any custom providers binding interfaces to implementations.

### 4. Filtering Rules
- **EXCLUDE** framework-internal classes unless they are the direct parent of an application class (e.g., show `extends Model` but don't expand `Model`'s internals).
- **EXCLUDE** vendor packages unless they are central to the domain logic.
- **EXCLUDE** generic utility classes unless they are heavily used across the system.
- **INCLUDE** all custom application classes.

### 5. Diagram Structure & Grouping
Organize the PlantUML diagram using packages/namespaces:
- `Models` package
- `Controllers` package  
- `Services` package
- `Repositories` package (if applicable)
- `Requests` package
- `Traits` package
- `Interfaces` package
- `Observers/Policies` package

### 6. PlantUML Syntax Requirements
Use standard PlantUML class diagram syntax:
- `class`, `abstract class`, `interface`, `enum`, `trait`
- `--|&gt;` for inheritance (extends)
- `..|&gt;` for interface realization (implements)
- `--&gt;` for dependency/association
- `*--` or `o--` for composition/aggregation where appropriate
- Add multiplicity notation for relationships: `1`, `0..1`, `1..*`, `*`
- Use `{static}` and `{abstract}` stereotypes where applicable
- Group related classes with `together` or `package`

### 7. Annotation & Documentation
- Add a note explaining the Laravel version if detectable (from `composer.json`).
- Add notes for complex relationship patterns (e.g., polymorphic relations).
- If a class has many methods, show only the **public API methods** (5-7 most important ones) and use `...` to indicate more.

### 8. Output Format
Provide:
1. A brief **summary** of the project architecture (2-3 paragraphs).
2. The **complete PlantUML code block** wrapped in ` ```plantuml ` fences.
3. A **legend** explaining the symbols and color coding used.
4. **Mermaid fallback**: If PlantUML is not available, also provide the equivalent Mermaid classDiagram syntax.

## Example of Expected Output Quality
The diagram should look professional enough to be used in technical documentation or a thesis (BAB III / BAB IV). It should clearly show:
- Which Models relate to which other Models
rururunSubagent
Explore

Scan the Laravel project workspace for all PHP classes in: app/Models, app/Http/Controllers, app/Http/Requests, app/Services, app/Repositories, app/Traits, app/Interfaces, app/Contracts, app/Observers, app/Policies, app/Jobs, app/Events, app/Listeners, app/Mail, app/Notifications, app/Http/Resources, app/Actions, app/DataTransferObjects, app/Rules. List filenames, class names, namespaces, inheritance/implementation chains, and key public methods. Thoroughness: thorough.