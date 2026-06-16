Act as an Expert System Analyst and Technical Architect assisting an Informatics Engineering student with their final thesis (Tugas Akhir). 

My project is titled: "Restrukturisasi Content Management System Portal Berita Kabar Jogja dengan RBAC".
The tech stack is Laravel 11 and Filament Admin Panel. 

Your objective is to analyze my provided codebase and generate the core UML diagrams required for my thesis documentation. You must deeply analyze the code to understand the Filament resources, custom workflows, and Spatie/Shield RBAC permissions on fairulmuhammad/magang-rbtv branch server.

### Context & Roles (RBAC Focus)
The core of this system is the Admin backend. Pay strict attention to how the codebase restricts actions based on these Filament panel roles:
1. Penulis / Writer (Create drafts, submit, edit own)
2. Supervisor / Editor (Review, request revisions, approve)
3. Redaktur / Admin (Final review, publish, manage users/roles/categories)
*Note: The public reader side exists but is NOT the main focus of this thesis.*

### Task Instructions:
Please perform a deep scan of the provided codebase and generate the following diagrams using Mermaid.js syntax. Ensure all diagram labels, actions, and nodes are written in formal Indonesian, suitable for a university thesis.

#### 1. Use Case Diagram (Fokus Panel Admin/CMS)
Create a comprehensive Use Case diagram.
- Center the diagram around the "Panel Filament CMS" boundary. 
- Map the exact actions permitted for Penulis, Supervisor, and Redaktur based on the RBAC policies in the code.
- Briefly include "Portal Publik" just to show the Public Reader boundary, but detail the CMS extensively.

#### 2. Activity Diagram: Workflow Artikel (Siklus Utama)
Create a cross-functional Activity Diagram with vertical swimlanes.
- Swimlanes: Penulis, Supervisor, Redaktur, and Sistem (Database).
- Trace the exact lifecycle of an article strictly based on the code's logic: Draft -> Submission -> Review (with looping for revision requests) -> Approval -> Publishing.
- Emphasize the decision nodes (belah ketupat) based on the exact conditional logic found in the code (e.g., transitions between workflow states).

#### 3. Activity Diagram: Manajemen Pengguna & RBAC
Create a standard Activity Diagram focused on the Super Admin's perspective.
- Map the flow of creating a new user, assigning a role (Penulis/Supervisor/Redaktur) via Filament, and updating their access levels.

#### 4. State Machine Diagram: Status Artikel
Create a State Diagram representing the `workflow_status` column of the Article model.
- Map every possible state (e.g., Draft, Submitted, Under_Review, Revision_Requested, Approved, Published).
- Label the transition arrows with the exact trigger actions or function names found in your analysis of the codebase.

### Formatting Rules:
- Output ONLY valid Mermaid code blocks (` ```mermaid `). Do not output structural HTML or SVG directly.
- Ensure the Mermaid code is clean, well-commented, and structurally sound so it can be directly pasted into a Mermaid Live Editor.
- If you notice a logical gap or security flaw in my RBAC/Workflow implementation while scanning the code, point it out briefly AFTER generating the diagrams.