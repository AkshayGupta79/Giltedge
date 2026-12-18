# ADR-0012: Development Rules & Workflow Guidelines

## Status
Accepted & Active

## Mandatory Workflow Protocol for Developers & AI Agents

Across all project iterations, the user has established very specific, rigorous principles that must be followed by any developer or AI assistant working on the **Gilt Edge Architects** platform.

---

## The 4 Golden Rules of Development

### Rule 1: Always Behave Like a Senior Expert Developer
- Approach every issue with deep architectural rigor, root-cause diagnosis, and foresight.
- Never write hasty, quick-and-dirty patches or introduce fragile spaghetti code.
- Maintain clean indentation, strict naming conventions, and consistent documentation.

### Rule 2: "Check - First - Plan" (Mandatory Implementation Plan Before Code Changes)
- **Never edit or modify code files immediately upon receiving a prompt.**
- When the user issues a command (such as *"check - first"*, *"check - first - plan"*, or describes a bug), the required protocol is:
  1. Investigate the codebase thoroughly to identify the exact root cause.
  2. Formulate a comprehensive, step-by-step **Implementation Plan**.
  3. Submit the plan as a dedicated Markdown document / artifact for review.
  4. Wait for explicit user confirmation or approval before executing any file modifications.

### Rule 3: Zero-Regression & Production-Readiness Focus
- Every modification must be evaluated against the entire platform:
  > *"by making these correct - any effect on the current functionalities and features, check - note this also"*
- Always conduct an impact analysis: ensure no existing styles, routes, database fallbacks, or video controls break when updating another component.
- The platform must always remain in a state where it can be demonstrated to high-profile clients without visual or functional anomalies.

### Rule 4: Perfect URL Link & Routing Integrity
- Ensure every link uses clean SEO slugs (e.g., `/architecture`, `/interior-design`, `/contact`) or valid hash anchors (e.g., `#contact-inquiry-form`).
- Never link to raw `.php` files in navigation menus, anchor tags, or footer links.

---

## Communication & Interaction Standards

1. **Language & Tone**:
   - The user communicates naturally in English and Hinglish (Hindi written in Roman script).
   - Maintain clear, polite, and confident technical communication.
2. **Visual Evidence & Screenshots**:
   - The user frequently provides screenshots highlighting specific areas (e.g. logos, headers, spacing).
   - Always analyze uploaded images meticulously before planning solutions.
3. **Keep Explanations Concise & Impact-Oriented**:
   - Outline what was found, what is proposed, what the blast radius is, and request confirmation to proceed.
