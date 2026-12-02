# Portello

> **Your Work. Your Identity. Your Portfolio.**

Portello is a **multi-tenant SaaS** platform to create, customize, publish, and manage professional portfolio sites from ready-made templates. It also targets a **template marketplace** where approved creators can publish and monetize templates.

**Full specification:** [Portello-README.md](./Portello-README.md) (architecture, data model, security, roadmap). Items marked **Proposed** in that document should be confirmed before migrations.

**Status:** Laravel application scaffold — product spec draft; features are not yet implemented end-to-end.

---

## What Portello combines

| Pillar | Description |
|--------|-------------|
| **Portfolio builder** | Pick a template, edit in a schema-driven visual editor, preview, publish. |
| **Template marketplace** | Free/paid templates, creator submissions, moderation, purchases and licenses. |
| **Portfolio hosting** | Portello subdomain (`username.portello.com`) and custom domains with SSL. |

**Audience:** Anyone who wants a professional online presence without writing code; creators who want to distribute and sell reusable portfolio templates.

---

## Product principles (summary)

- Workspace-based **multi-tenancy** with strict authorization on every boundary.
- **Modular monolith** — bounded Laravel modules, no cross-module table hacking.
- **Inertia.js + React + TypeScript** for app UI; Laravel owns auth, validation, and policies.
- **Schema-driven templates** — structured JSON documents, not arbitrary executable code in the shared renderer.
- **Immutable deployments** — versioned artifacts and rollback via an active deployment pointer.
- **Entitlements** — feature keys and limits; subscriptions and template licenses are separate concerns.
- **Progressive complexity** — shared static hosting first; isolated runtime only when justified.

---

## Technology stack (proposed)

| Layer | Choice |
|-------|--------|
| Backend | Laravel (modular monolith) |
| App UI | Inertia.js, React, TypeScript, Tailwind, shadcn/ui, dnd-kit |
| Database | PostgreSQL |
| Cache / queues | Redis, Laravel Queue |
| Files | S3-compatible storage + CDN for published sites |
| Public sites | Pre-rendered / static artifacts (MVP default) |

Dashboards use Laravel routes and Inertia. Use JSON endpoints only where they add clear value (autosave, uploads, job status, webhooks) — not REST for every screen.

---

## Core modules

IAM, Workspaces, Plans, Billing, Portfolio, Editor, Templates, Marketplace, Creator, Domains, Deployment, Rendering, Storage, Analytics, Notifications, Moderation, Support, Audit, Admin — see [§4](./Portello-README.md#4-core-product-modules) in the full spec.

---

## MVP scope

### Must have (first release)

Registration and auth · personal workspace · workspace-scoped authorization · free plan entitlements · small approved template catalog · schema-driven editor · drafts, revisions, preview · shared static deploy · Portello subdomain · basic admin and template moderation.

### Defer

Arbitrary custom template execution · general isolated runtime · multi-country creator payouts · full teams/agencies · AI assistant · full analytics · white-label · microservices split.

Details: [§23 MVP](./Portello-README.md#23-mvp-scope).

---

## Roadmap (phases)

1. Foundation — IAM, workspaces, RBAC, plans, catalog, portfolios  
2. Template engine & editor — schema, registry, canvas, autosave  
3. Hosting & domains — static pipeline, subdomain, custom domain, SSL, rollback  
4. Marketplace & monetization — creators, checkout, commissions, payouts  
5. Advanced — analytics, i18n/RTL, teams, AI, isolated hosting  

See [§22 Development roadmap](./Portello-README.md#22-development-roadmap).

---

## Open decisions

Editor depth, payment providers, hosting/CDN vendor, downgrade policy, template license wording, and more — [§25](./Portello-README.md#25-open-decisions-before-implementation). Use interfaces and config until confirmed.

---

## Local development

### Requirements

- PHP **^8.3**, [Composer](https://getcomposer.org/)
- Node.js and npm (for future Inertia/React toolchain)
- PostgreSQL and Redis (target production stack; local setup may use SQLite until modules land — align with team choice)

### Quick start

```bash
composer install
cp .env.example .env   # if missing
php artisan key:generate
php artisan migrate
composer run dev       # or: php artisan serve
```

### Module scaffold (database + models)

Domain code lives under `Modules/{Feature}/` in Faz3a style (`Models`, `Database/migrations`, empty `V1/` layers). One migration file per table.

```bash
php database/scaffold/generate-module-skeleton.php   # dirs + service providers
php database/scaffold/rebuild-migrations.php         # single-table migrations from spec
php database/scaffold/emit-models.php                 # domain models + relations
php database/scaffold/write-models.php                # User + Workspace aggregate
```

Workspace tenancy: `Modules\Core\Models\WorkspaceOwnedModel` + `BelongsToWorkspace` (`workspace_id` + `scopeForWorkspace`).

### AI-assisted development

```bash
composer require laravel/boost --dev
php artisan boost:install
```

See [AGENTS.md](./AGENTS.md) and `.cursor/rules/portello-*.mdc` for agent guardrails.

---

## Specification index

| Section | Topic |
|---------|--------|
| [§1–3](./Portello-README.md) | Vision, principles, roles |
| [§6–7](./Portello-README.md) | Tenancy, auth/RBAC |
| [§8](./Portello-README.md) | Editor & document model |
| [§9–11](./Portello-README.md) | Templates, marketplace, entitlements |
| [§12–14](./Portello-README.md) | Hosting, deployment, domains |
| [§15](./Portello-README.md) | Suggested entities |
| [§17](./Portello-README.md) | Security |
| [§19–21](./Portello-README.md) | Inertia boundaries, module layout, testing |

---

## License

Application code: [MIT](https://opensource.org/licenses/MIT) unless otherwise noted. Laravel is an MIT-licensed framework.