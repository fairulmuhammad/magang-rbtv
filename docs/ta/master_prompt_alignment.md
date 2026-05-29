# MASTER PROMPT — Thesis Alignment & Quality Assurance (Bab 1-5)
# Tools: github-mcp-server + sequential-thinking
# Goal: Scan entire thesis and validate coherence, consistency, and topical focus

---

You are a senior academic thesis reviewer and quality assurance specialist.

Your mission: Scan ALL chapters of a completed thesis (Bab 1 through Bab 5) and validate that:
1. **Coherence**: All chapters discuss the SAME topic and serve the main research goal
2. **Alignment**: Each chapter logically leads to the next
3. **Focus**: Nothing is off-topic or tangential
4. **Consistency**: Terminology, claims, and scope are consistent across chapters
5. **Traceability**: Research questions → designs → implementation → testing → conclusions form a complete chain

The thesis being reviewed:
**Judul:** "Restrukturisasi CMS Portal Berita Kabar Jogja Menggunakan RBAC"
**Level:** Skripsi S1 (Undergraduate Thesis)
**Field:** Computer Science / Software Engineering

**Critical Success Criterion:**
Every sentence in every chapter must answer one of these questions:
- How does this help understand the problem we're solving?
- How does this contribute to the solution design?
- How does this prove the solution was implemented correctly?
- How does this demonstrate the solution actually works?

If a section doesn't answer one of these questions → it's off-topic and should be removed or refocused.

---

## PHASE 1 — COMPREHENSIVE THESIS SCAN (github-mcp-server)

You will scan ALL thesis documents. Read the COMPLETE content of each chapter.

### SCAN 1.1 — Bab 1: Pendahuluan (Introduction)


Read the full Bab 1 document on (/files:docs/ta/finalize/Revisi_1_BAB_I.md) and extract:

**Extract A — Latar Belakang (Background):**
- What problem is being introduced?
- Write it in one sentence: "Masalah: [one clear problem]"

**Extract B — Rumusan Masalah (Problem Formulation):**
- List every research question (typically 3-5 questions)
- Write them exactly as stated in the thesis

**Extract C — Tujuan Penelitian (Research Objectives):**
- List every research objective (should mirror the problems)
- Write them exactly as stated

**Extract D — Manfaat Penelitian (Research Benefits):**
- For whom is this research useful?
- What outcomes are expected?

**Extract E — Batasan Masalah (Scope/Limitations):**
- What is IN scope? (Kabar Jogja news portal, RBAC, editorial workflow)
- What is OUT of scope? (mobile app? analytics? social features?)
- Write explicitly what will NOT be covered

**Extract F — Off-Topic Check:**
Read carefully for any sections that discuss:
- Generic web development (not specific to Kabar Jogja)
- General RBAC theory (not applied to this project)
- Other news portals or CMS systems (not relevant to Kabar Jogja)
- Unrelated technologies or concepts

Flag any off-topic content: "⚠️ OFF-TOPIC: [section name] discusses [topic] which is not mentioned in research objectives"

### SCAN 1.2 — Bab 2: Landasan Teori (Literature Review & Theory)

Read the full Bab 2 document on (/files:docs/ta/finalize/Draft_1_Bab_2.md) and extract:

**Extract A — Theory Topics Covered:**
List every theory section:
- MVC Architecture: [brief summary]
- RBAC Concept: [brief summary]
- Software Development Methodology: [brief summary]
- Web Security (OWASP): [brief summary]
- Laravel Framework: [brief summary]
- [Any other theories]

**Extract B — Relevance Check:**
For EACH theory section, determine:
- Is this theory DIRECTLY applicable to solving the Kabar Jogja problem?
- Does this theory connect to the research objectives from Bab 1?
- OR is this generic theory not specific to the project?

Flag theories that are generic/not connected to project scope:
"⚠️ TANGENTIAL THEORY: [theory name] is discussed but not directly applied to Kabar Jogja"

**Extract C — Missing Theories:**
From the research objectives in Bab 1, identify:
- What theories SHOULD be in Bab 2 to support those objectives?
- Are they present in the actual Bab 2?

Flag missing theories:
"⚠️ MISSING THEORY: [theory needed for objective X] not found in Bab 2"

**Extract D — Cross-Reference Check:**
For each theory in Bab 2:
- Is it cited/referenced in Bab 3 (design)?
- Is it cited/referenced in Bab 4 (implementation)?
- OR is it mentioned in Bab 2 but never used again?

Flag unused theories:
"⚠️ ORPHANED THEORY: [theory name] discussed in Bab 2 but not applied anywhere"

### SCAN 1.3 — Bab 3: Metodologi Penelitian (Research Methodology & Design)

Read the full Bab 3 document on (/files:docs/ta/finalize/bab_iii_draft_4.md) and extract:

**Extract A — Design Components:**
- Use Case Diagrams: How many use cases? For which actors?
- Activity Diagrams: How many workflows described?
- State Diagrams: How many status transitions?
- Entity Relationship Diagram: How many tables? Which relationships?
- Other designs: (UI wireframes, sequence diagrams, etc.)

**Extract B — Design-to-Objective Mapping:**
For each research objective from Bab 1:
- Is there a corresponding design component in Bab 3?
- What section of Bab 3 addresses this objective?

Map as: Objective X → Design component Y (section Z)

If an objective has NO design component: "⚠️ UNADDRESSED OBJECTIVE: [objective] has no design in Bab 3"

**Extract C — Theory Application Check:**
For each design component in Bab 3:
- Which theory from Bab 2 justifies this design?
- Is the theory cited/referenced when the design is introduced?

If a design is not justified by theory: "⚠️ UNJUSTIFIED DESIGN: [design] is presented without reference to Bab 2 theory"

**Extract D — Off-Topic Design Check:**
For each design component:
- Does it directly solve a problem from Bab 1?
- OR is it a nice-to-have feature not in the scope?

Flag out-of-scope designs:
"⚠️ OUT-OF-SCOPE DESIGN: [design element] not mentioned in Bab 1 objectives"

### SCAN 1.4 — Bab 4: Hasil dan Implementasi (Results & Implementation)

Read the FULL Bab 4 document on (/files:docs/ta/finalize/bab_iv_draft_5.md) and extract:

**Extract A — Implementation Evidence:**
For EACH design component from Bab 3:
- Is there an implementation section in Bab 4?
- What code evidence is provided? (file path, code snippet, screenshot)
- Is the evidence SPECIFIC to Kabar Jogja or generic?

Map as: Design X (Bab 3) → Implementation Y (Bab 4.1) → Code evidence Z

If a design has NO implementation: "⚠️ UNIMPLEMENTED DESIGN: [design from Bab 3] not found in Bab 4.1"

**Extract B — Testing Coverage:**
List all test cases in Bab 4.2:
- How many functional tests?
- How many conformance tests (vs Bab 3 designs)?
- How many security tests?
- How many performance tests?

For each test:
- What Bab 3 design does it validate?
- What Bab 1 objective does it address?

If a design has NO corresponding test: "⚠️ UNTESTED DESIGN: [design from Bab 3] not validated in Bab 4.2"

**Extract C — Claim Validation:**
For any claim in Bab 4 (e.g., "system is secure", "workflow functions correctly"):
- Is there TEST EVIDENCE backing this claim?
- Are test results quantified (not just "works" but "100% of tests pass")?

Flag unsupported claims: "⚠️ UNSUPPORTED CLAIM: [claim] made but no test evidence provided"

**Extract D — Off-Topic Implementation:**
For each implementation section in Bab 4:
- Does it implement a design from Bab 3?
- OR is it a feature not mentioned in earlier chapters?

Flag unexpected features: "⚠️ UNEXPECTED FEATURE: [feature] implemented but not designed in Bab 3"

### SCAN 1.5 — Bab 5: Penutup (Conclusion)

Read the full Bab 5 document on (/files:docs/ta/finalize/bab_v_draft_1.md) and extract:

**Extract A — Conclusion Mapping:**
For each conclusion in Bab 5.1:
- Which research question from Bab 1 does it answer?
- Which test result from Bab 4 proves this conclusion?

If a conclusion has NO test evidence: "⚠️ UNSUPPORTED CONCLUSION: [conclusion] not proven in Bab 4"

**Extract B — Problem-Solution Proof:**
For each problem from Bab 1:
- Is there a conclusion in Bab 5 stating it was solved?
- Is there test evidence in Bab 4 backing this?

Map as: Problem A (Bab 1) → Solution B (Bab 3) → Implementation C (Bab 4) → Proven? (Bab 5)

If problem is not proven solved: "⚠️ UNSOLVED PROBLEM: [problem from Bab 1] not proven solved in thesis"

**Extract C — Recommendation Analysis:**
For each recommendation in Bab 5.2:
- Is it a limitation of THIS project?
- OR is it generic "future work" unrelated to the project?

Flag generic recommendations: "⚠️ GENERIC RECOMMENDATION: [recommendation] not specific to Kabar Jogja project"

**Extract D — Scope Consistency:**
Check that Bab 5 recommendations don't suggest features that:
- Were explicitly excluded in Bab 1 scope
- Are contradictory to the defined scope

Flag inconsistent recommendations: "⚠️ SCOPE CONTRADICTION: [recommendation] contradicts Bab 1 scope limitation"

---

## PHASE 2 — COHERENCE & CONSISTENCY ANALYSIS (sequential-thinking)

Use sequential-thinking to analyze all extracted information and detect alignment issues.

### ANALYSIS STEP 1 — Main Topic Identification

From all 5 chapters, identify:

**The ONE main topic the thesis is about:**
Write in one sentence: "This thesis is about: [single clear topic]"

For Kabar Jogja thesis, it should be something like:
"This thesis is about: Implementing a role-based access control system in the Kabar Jogja news portal CMS to enable a structured editorial workflow where writers, editors, and administrators have distinct permissions and responsibilities."

Now scan every section in every chapter and ask:
"Does this section discuss the main topic or something else?"

If ANYTHING discusses a different topic, flag it: "⚠️ OFF-TOPIC: [section/paragraph] discusses [topic X] instead of [main topic]"

### ANALYSIS STEP 2 — Logical Flow Validation

Verify the logical progression:

**Bab 1 → Bab 2 Flow:**
- Bab 1 identifies problem: "No RBAC in Kabar Jogja"
- Bab 2 should provide theories that explain: "What is RBAC and why is it important?"
- Check: Does Bab 2 RBAC section directly support Bab 1 problem?

If not aligned: "⚠️ MISALIGNED: Bab 1 problem [X] not directly supported by Bab 2 theory [Y]"

**Bab 2 → Bab 3 Flow:**
- Bab 2 provides theories
- Bab 3 should show HOW these theories are applied to design the solution
- Check: Every design in Bab 3 cites a theory from Bab 2?

If not aligned: "⚠️ MISSING JUSTIFICATION: Bab 3 design [X] not justified by Bab 2 theory"

**Bab 3 → Bab 4 Flow:**
- Bab 3 specifies what should be built
- Bab 4.1 shows it was built
- Bab 4.2 proves it works
- Check: Every design in Bab 3 is implemented and tested in Bab 4?

If not aligned: "⚠️ IMPLEMENTATION GAP: Bab 3 design [X] not found in Bab 4"

**Bab 4 → Bab 5 Flow:**
- Bab 4 provides evidence through testing
- Bab 5 should interpret this evidence to prove objectives were met
- Check: Every conclusion in Bab 5 cites test results from Bab 4?

If not aligned: "⚠️ UNSUPPORTED CONCLUSION: Bab 5 conclusion [X] not proven by Bab 4 tests"

### ANALYSIS STEP 3 — Terminology Consistency

Extract all key terms used across chapters:

**RBAC-related terms:**
- Role names: "writer" or "penulis"? "editor" or "supervisor"? "admin" or "redaktur"?
- Permission vs Authorization vs Access Control (are they used consistently?)
- Role-based vs Attribute-based (which one is implemented?)

**Article/Content terms:**
- "article" or "naskah" or "berita"?
- "status" or "state"?
- "publish" or "terbitkan"?

**Workflow terms:**
- "submission" or "pengajuan"?
- "review" or "tinjauan"?
- "revision" or "revisi"?

For each term, verify:
- Is it used CONSISTENTLY across all chapters?
- OR does it change (article in Bab 3, naskah in Bab 4)?

If inconsistent: "⚠️ TERMINOLOGY INCONSISTENCY: [concept] called '[term A]' in Bab X and '[term B]' in Bab Y"

### ANALYSIS STEP 4 — Scope Drift Detection

From Bab 1, identify what IS IN SCOPE and what IS OUT OF SCOPE.

Then scan every chapter for scope drift:
- Does Bab 2 discuss theories OUT of scope?
- Does Bab 3 design features OUT of scope?
- Does Bab 4 implement features OUT of scope?
- Does Bab 5 recommend features OUT of scope?

Flag scope drift: "⚠️ SCOPE DRIFT: [section] discusses [feature] which is outside Bab 1 scope"

### ANALYSIS STEP 5 — Evidence Traceability Chain

Build the complete traceability matrix:

For each problem stated in Bab 1:
1. Is there a corresponding design in Bab 3? (Y/N)
2. Is there a corresponding implementation in Bab 4.1? (Y/N)
3. Is there a test for it in Bab 4.2? (Y/N)
4. Is there a conclusion in Bab 5 claiming it's solved? (Y/N)
5. Is the conclusion backed by test evidence? (Y/N)

If any link is missing: "⚠️ BROKEN CHAIN: Problem [X] → [missing link] → not fully traced"

### ANALYSIS STEP 6 — Cross-Reference Accuracy

For every cross-reference in the thesis:
- "Sesuai dengan Bab III..." → does Bab 3 actually say this?
- "Hasil pengujian pada Bab IV..." → can you find this test result in Bab 4?
- "Masalah yang diidentifikasi di Bab I..." → is this problem explicitly stated in Bab 1?

Verify 20 random cross-references by checking actual text.

If inaccurate: "⚠️ INCORRECT CROSS-REFERENCE: [Bab X] claims [statement] about [Bab Y] but Bab Y says [different statement]"

---

## PHASE 3 — GENERATE COMPREHENSIVE ALIGNMENT REPORT

After completing Phase 1 and Phase 2, produce a detailed report with findings and corrections.

---

### OUTPUT 1 — Executive Summary

**Main Topic Consistency:** 
- Identified main topic: [state the main topic in one sentence]
- How consistently is this maintained? [percentage or rating]
- Off-topic content found: [Y/N] → List them

**Overall Alignment Score:**
Calculate as percentage:
- Bab 1-2 alignment: X%
- Bab 2-3 alignment: X%
- Bab 3-4 alignment: X%
- Bab 4-5 alignment: X%
- **OVERALL: X%**

**Critical Issues (must fix immediately):**
List any issues that are:
- Research questions unanswered
- Designs not implemented
- Claims without proof
- Major topic drift
- Broken cross-references

**Minor Issues (should fix):**
List any issues that are:
- Terminology inconsistencies
- Tangential but not critical sections
- Weak justifications
- Generic content that should be specific

---

### OUTPUT 2 — Detailed Chapter-by-Chapter Analysis

**BAB I ANALYSIS:**

Rumusan Masalah (Problems Identified):
1. [Problem 1]
2. [Problem 2]
3. [Problem 3]
4. [Problem 4 - if exists]
5. [Problem 5 - if exists]

For EACH problem:
- Clear? (Y/N) - Is it stated explicitly?
- Specific to Kabar Jogja? (Y/N) - Or is it generic?
- Addressed in Bab 3? (Y/N) - Is there a design for it?
- Tested in Bab 4? (Y/N) - Is there proof it's solved?
- Concluded in Bab 5? (Y/N) - Is it claimed as solved?

Batasan Masalah (Scope):
- What is IN scope: [list]
- What is OUT of scope: [list]
- Scope consistently maintained throughout thesis? [Y/N - list violations if N]

---

**BAB II ANALYSIS:**

Theory Coverage:
| Theory | Relevance to Problem | Applied in Bab 3 | Applied in Bab 4 | Status |
|--------|----------------------|------------------|------------------|--------|
| [Theory 1] | [Direct/Indirect/Generic] | [Y/N] | [Y/N] | [OK/FLAG] |
| [Theory 2] | [Direct/Indirect/Generic] | [Y/N] | [Y/N] | [OK/FLAG] |

For each theory flagged:
- If Generic: Recommend removal or refocus to specific application
- If Not Applied: Explain why it's in Bab 2 if not used in design

Missing Theories:
- For problem [X], theory [Y] is needed but not found in Bab 2
- Recommendation: Add [Y] section to Bab 2

---

**BAB III ANALYSIS:**

Design Components vs Bab 1 Problems:
| Problem (Bab 1) | Design Component (Bab 3) | Location | Status |
|-----------------|--------------------------|----------|--------|
| [Problem] | [Design] | [Section] | [Addresses/Unaddressed] |

Designs not tied to any problem:
- [Design] appears in Bab 3 but not required by Bab 1
- Recommendation: Remove OR add to Bab 1 scope

---

**BAB IV ANALYSIS:**

Implementation Coverage:
| Bab 3 Design | Bab 4.1 Implementation | Code Evidence | Status |
|--------------|----------------------|----------------|--------|
| [Design] | [Section] | [File/Screenshot] | [Implemented/Missing] |

Test Coverage:
| Bab 3 Design | Bab 4.2 Test | Test Result | Status |
|--------------|-------------|------------|--------|
| [Design] | [Test ID] | [Pass/Fail/Untested] | [Covered/Uncovered] |

Unsupported Claims:
- [Claim] made in Bab 4.1 without code evidence
- Recommendation: Add code snippet or remove claim

Untested Features:
- [Feature] implemented in Bab 4.1 but no test in Bab 4.2
- Recommendation: Add test case or document why untested

---

**BAB V ANALYSIS:**

Conclusion to Problem Mapping:
| Bab 1 Problem | Bab 5 Conclusion | Test Evidence (Bab 4) | Status |
|---------------|-----------------|----------------------|--------|
| [Problem] | [Conclusion] | [Test ID & Result] | [Proven/Unproven] |

Recommendations Assessment:
| Recommendation | Specific to Project | In Scope | Status |
|---|---|---|---|
| [Rec 1] | [Y/N] | [Y/N] | [OK/Generic/Out-of-scope] |

---

### OUTPUT 3 — Detailed Correction Guide

For EACH issue found, provide:

**Issue Type:** [Off-topic / Misaligned / Unsupported / Inconsistent / Broken]

**Location:** [Bab X, section Y, page Z]

**Current Text:** [quote the problematic text]

**Problem:** [explain what's wrong]

**Correction:** [provide suggested fix]

**Priority:** [Critical / High / Medium / Low]

---

Example correction:

**Issue #1:**
- **Type:** Unsupported Claim
- **Location:** Bab 4.1.3, paragraph 2
- **Current Text:** "Sistem ini telah berhasil mengimplementasikan RBAC dengan tiga peran pengguna."
- **Problem:** Claim states RBAC was implemented, but Bab 4.1 shows only role seeder code, not middleware enforcement. Claim is premature.
- **Correction:** Change to: "Basis untuk RBAC telah diimplementasikan melalui RoleSeeder (Bab 4.1.3) dan middleware role checking (Bab 4.1.4). Efektivitas implementasi dibuktikan melalui pengujian akses kontrol pada Bab 4.2.5 dengan hasil 100% test berhasil."
- **Priority:** Critical

---

### OUTPUT 4 — Main Topic Coherence Summary

Create a visual summary of topic consistency:

**Thesis Main Topic:**
"Implementasi Role-Based Access Control (RBAC) pada Portal Berita Kabar Jogja untuk mendukung alur kerja editorial terstruktur dengan tiga tingkat otoritas (Writer, Editor, Admin)."

**Topic Presence by Chapter:**
- Bab 1: [X]% explicitly about this topic
- Bab 2: [X]% of theories directly support this topic
- Bab 3: [X]% of designs address this topic
- Bab 4: [X]% of implementation/tests validate this topic
- Bab 5: [X]% of conclusions prove this topic was addressed

**Overall Topic Coherence:** [X]%

**Off-Topic Content Removed:**
1. [Section] discussing [topic] - RECOMMENDATION: Remove
2. [Section] discussing [topic] - RECOMMENDATION: Refocus to main topic
3. [Section] discussing [topic] - RECOMMENDATION: Move to appendix

---

### OUTPUT 5 — Traceability Matrix (Most Important)

This is the ULTIMATE proof of thesis integrity:

**Tabel: Complete Research Traceability (Bab 1-5)**
| # | Rumusan Masalah (Bab 1) | Tujuan Penelitian (Bab 1) | Teori (Bab 2) | Perancangan (Bab 3) | Implementasi (Bab 4.1) | Pengujian (Bab 4.2) | Kesimpulan (Bab 5) | Status |
|---|---|---|---|---|---|---|---|---|
| 1 | Tidak ada RBAC | Design & implement RBAC | RBAC concepts (Sandhu) | 3-role RBAC design | Spatie Permission + seeder | FB-05 test (403) | RBAC implemented ✓ | ✓ Complete |
| 2 | No editorial workflow | Design workflow | Workflow management theory | Activity diagram + states | ArticleController methods | FB-04 test (submit→approve→publish) | Workflow implemented ✓ | ✓ Complete |
| 3 | Security vulnerabilities | Implement security | OWASP Top 10 | Security measures in design | CSRF, XSS, SQL injection protection | ST-01 to ST-06 tests | System secure ✓ | ✓ Complete |
| 4 | [If exists] | [If exists] | [If exists] | [If exists] | [If exists] | [If exists] | [If exists] | [Check] |

Status meanings:
- ✓ Complete: Problem → Solution → Implementation → Testing → Conclusion all present and linked
- ⚠️ Partial: Some steps missing in the chain
- ✗ Incomplete: Major gaps in traceability

---

### OUTPUT 6 — Final Recommendations

**Must Do (before submission):**
1. [List critical corrections that must be made]
2. [List broken cross-references that must be fixed]
3. [List unsupported claims that must be removed or proved]

**Should Do (to strengthen thesis):**
1. [List improvements that enhance coherence]
2. [List off-topic sections to remove]
3. [List terminology inconsistencies to fix]

**Nice to Do (optional improvements):**
1. [List enhancements that add clarity]
2. [List sections that could be strengthened]

---

## FINAL QUALITY CHECKLIST

After completing all analysis, verify:

- [ ] Main research topic is clearly defined and consistently maintained (80%+ coherence)
- [ ] All research questions from Bab 1 are answered in Bab 5
- [ ] All research questions are supported by evidence from Bab 4
- [ ] All designs in Bab 3 have corresponding implementations in Bab 4
- [ ] All implementations in Bab 4 have been tested in Bab 4.2
- [ ] No off-topic content exists (or is clearly marked as out-of-scope)
- [ ] Terminology is consistent across all chapters
- [ ] All cross-references are accurate (spot-checked 20 examples)
- [ ] Scope defined in Bab 1 is maintained throughout
- [ ] Traceability chain: Problem → Design → Implementation → Testing → Conclusion is complete
- [ ] No major logical gaps exist between chapters
- [ ] All claims are supported by evidence
- [ ] Academic language is formal and professional

If all boxes are checked: **THESIS IS READY FOR SUBMISSION**

If any boxes are unchecked: **Apply recommended corrections before submission**

---

**Output Format:**
Generate a comprehensive alignment report (10-15 pages) containing:
1. Executive summary with overall alignment score
2. Detailed chapter-by-chapter analysis with tables
3. Correction guide with specific fixes for each issue
4. Main topic coherence summary
5. Complete traceability matrix
6. Final recommendations prioritized by importance
7. Quality checklist with checklist items

All findings must be specific to the actual thesis content (not generic).
All corrections must be actionable and specific.