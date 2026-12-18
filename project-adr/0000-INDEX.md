# Gilt Edge Architects — Architecture Decision Records (ADR) Index

Welcome to the definitive Architectural & Engineering Knowledge Base for **Gilt Edge Architects**.

This directory (`project-adr/`) contains the complete system design, technical decisions, database architecture, design system specifications, administrative CMS operations, and development history for the entire platform.

> **Purpose**: Any developer or AI assistant reading these documents can immediately understand, maintain, debug, and expand the platform without needing access to historical chat logs or external context.

---

## Master Document Directory

| ADR ID | Document Title | Description & Scope |
| :--- | :--- | :--- |
| **[ADR-0001](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0001-project-overview-and-brand-identity.md)** | **Project Overview & Brand Identity** | Firm history, Jaipur studio, founders, philosophy, brand renaming, logo status & design concepts. |
| **[ADR-0002](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0002-technology-stack-and-architecture.md)** | **Technology Stack & Architecture** | Procedural PHP + Repository pattern, no-framework rationale, directory layout, DRY layout system. |
| **[ADR-0003](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0003-database-schema-and-data-layer.md)** | **Database Schema & Data Layer** | Complete 21-table MySQL schema, `ContentRepository` architecture, resilient zero-crash offline fallbacks, auto-migrations. |
| **[ADR-0004](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0004-routing-seo-and-server-configuration.md)** | **Routing, SEO & Server Configuration** | Apache `.htaccess` clean URL rewrite engine, 301 redirects, Gzip/Deflate compression, caching headers, Schema.org JSON-LD & XML sitemap. |
| **[ADR-0005](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0005-frontend-design-system-and-ui-components.md)** | **Frontend Design System & UI Components** | CSS variables, typography hierarchy, terracotta/gold luxury palette, cards, buttons, modals, responsive breakpoints. |
| **[ADR-0006](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0006-javascript-subsystems-and-microinteractions.md)** | **JavaScript Subsystems & Micro-interactions** | Vanilla JS `main.js`: sticky header, IST studio clock, ambient cursor glow, magnetic hover, bulletproof video enforcer, disabled jitter cursor. |
| **[ADR-0007](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0007-public-pages-breakdown.md)** | **Public Pages Breakdown** | Detailed analysis of all 11 user-facing pages, data dependencies, hero stats, and layout hierarchy. |
| **[ADR-0008](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0008-admin-panel-and-cms-capabilities.md)** | **Admin Panel & CMS Back-Office** | 13 admin panel management modules, session authentication, bcrypt security, PRG pattern, and dynamic content controls. |
| **[ADR-0009](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0009-production-readiness-and-audit-history.md)** | **Production Readiness & Audit History** | Frontend & code quality audit log, resolved edge cases, zero-regression verification, client-first presentation history. |
| **[ADR-0010](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0010-deployment-guide-and-environment-setup.md)** | **Deployment Guide & Environment Setup** | Local XAMPP configuration, MySQL database initialization, Hostinger shared hosting migration steps. |
| **[ADR-0011](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0011-future-roadmap-and-pending-tasks.md)** | **Future Roadmap & Pending Work** | Final logo asset placement, live deployment, SMTP email alerting, CSRF tokens, and security hardening. |
| **[ADR-0012](file:///Applications/XAMPP/xamppfiles/htdocs/giltedge/project-adr/0012-development-rules-and-workflow-guidelines.md)** | **Development Rules & Workflow Protocol** | Core behavioral guidelines: "Plan first", Senior Developer standards, artifact approval before modification, link consistency. |

---

## Quick Reference Summary

- **Local Development URL**: `http://localhost/giltedge/`
- **Admin Panel URL**: `http://localhost/giltedge/admin/login.php`
- **Default Admin Credentials**:
  - Email: `admin@gmail.com`
  - Password: `Admin@123`
- **Database Name**: `giltedge_db` (MySQL / UTF8mb4)
- **Primary Data Layer**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/config/database.php`
- **Master Stylesheet**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/assets/css/style.css`
- **Primary Scripts**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/assets/js/main.js`
