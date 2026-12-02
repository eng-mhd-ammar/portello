<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# Portello — agent context

This project is **Portello**, a multi-tenant SaaS portfolio builder and template marketplace (see [README.md](./README.md) and [Portello-README.md](./Portello-README.md)).

## Follow these rules

- `.cursor/rules/portello-architecture.mdc` — always apply (tenancy, modules, security, deployment).
- `.cursor/rules/portello-laravel-modules.mdc` — PHP/TS/React work (editor schema, entitlements, Inertia boundaries).

Do **not** apply legacy Faz3a API/module conventions (`faz3a-code-style.mdc`, `apidog-sync.mdc`) unless the codebase is explicitly aligned with that stack.

## Implementation guardrails

1. **Workspace tenancy** on all customer data; policies + tests for cross-workspace access.
2. **Modular monolith** — respect module boundaries from `Portello-README.md` §4.
3. **Inertia + React + TypeScript** for app UI; avoid a parallel REST API for every screen.
4. **Schema-driven editor** — validated JSON documents; safe static rendering for MVP.
5. **Immutable deployments** with rollback; shared static hosting before isolated runtime.
6. **Entitlement keys** and template licenses — no hardcoded plan names in business logic.

## Open decisions

Confirm with the user or use configurable interfaces before locking migrations: see `Portello-README.md` §25 (editor depth, payments, hosting provider, downgrade policy, etc.).

## MVP boundary

Must have: registration/auth, personal workspace, entitlements, small template catalog, schema-driven editor, drafts/revisions/preview, shared static deploy, Portello subdomain, basic admin and template moderation.

Defer: arbitrary template code execution, isolated runtime, creator payouts, full teams, AI, full analytics, white-label — unless explicitly requested.

## Roadmap phases

1. Foundation → 2. Editor → 3. Hosting/domains → 4. Marketplace/monetization → 5. Advanced (see `Portello-README.md` §22).

## Roles & modules

Customer, Creator, Employee, Administrator — `Portello-README.md` §3. Nineteen modules — §4. Suggested entities — §15. Security — §17.

## Non-functional expectations

Tenant isolation, module boundaries, immutable deploys with rollback, structured logs/metrics, i18n/RTL-ready design, accessibility on editor controls — §24.