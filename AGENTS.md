# AGENTS.md

# AI Development Rules

This document defines the mandatory architecture and coding standards for all AI
agents contributing to the project.

Applies to:

- ChatGPT
- Claude Code
- Cursor
- GitHub Copilot
- Aider
- Any automated coding assistant

---

# Project Type

Modular Healthcare, Pharmacy and Retail Management Platform.

Architecture:

Modular Monolith

Future:

SaaS + Self Hosted

---

# Architectural Constraints

AI agents MUST NOT introduce architecture that violates this document.

---

# Module Boundaries

Every business capability belongs to a module.

Example:

Modules/Inventory Modules/POS Modules/Patients Modules/Doctors
Modules/Consultation Modules/Prescription Modules/Pharmacy Modules/Billing

Modules own:

- Models
- Services
- Policies
- Events
- Listeners
- Filament Resources
- Controllers
- DTOs

---

# Allowed Dependencies

Inventory → Core

POS → Inventory

Patients → Core

Doctors → Core

Appointments → Patients → Doctors

Consultation → Patients → Doctors

Prescription → Consultation

Pharmacy → Inventory

Billing → Core

AI agents MUST NOT create circular dependencies.

---

# Communication Rules

Preferred:

Domain Events

Example:

PrescriptionCreated

PaymentReceived

MedicationDispensed

Avoid direct module coupling.

---

# Database Rules

Multi-Tenant Architecture

Database Per Tenant

AI agents must never assume shared tenant tables for healthcare data.

Tenant-aware services are required.

---

# Inventory Rules

Inventory is the source of truth for stock.

Inventory MUST NOT decrease when:

- Prescription Created
- Invoice Created

Inventory MUST decrease only when:

- Medication Dispensed
- Retail Sale Completed

---

# Prescription Rules

Support:

- Internal Prescriptions
- External Prescriptions

Prescription statuses:

- draft
- sent_to_pharmacy
- partially_filled
- filled
- cancelled
- expired

---

# Pharmacy Rules

Support:

1. Internal Prescriptions
2. External Prescriptions
3. OTC Retail Sales

All three workflows must coexist.

---

# Billing Rules

Payments belong to invoices.

Never attach payments directly to prescriptions.

Invoices must support:

- Consultation
- Drugs
- Laboratory
- Radiology
- Admission
- Other Services

---

# Feature Flag Rules

Every module must support enable/disable behavior.

Disabled modules:

- Hidden from navigation
- APIs disabled
- Permissions unavailable

Data must remain intact.

---

# Queue Rules

Support:

- Walk-In Patients
- Appointments
- Follow-Ups
- Emergency Patients

Priority Levels:

- normal
- urgent
- emergency

---

# Audit Requirements

The following actions MUST generate audit records:

- Prescription Creation
- Prescription Updates
- Prescription Cancellation
- Invoice Creation
- Payment Receipt
- Dispensing
- Returns
- Inventory Adjustments

---

# SaaS Rules

Control Plane Services:

- Tenant Service
- Subscription Service
- Licensing Service
- Notification Service

Business modules must not contain SaaS billing logic.

---

# Self Hosting Rules

All code must be deployable in:

- SaaS
- Private Cloud
- On-Premise

without code modifications.

---

# Code Quality Rules

AI agents should:

- Prefer services over fat controllers.
- Use DTOs for complex operations.
- Use domain events.
- Avoid direct cross-module database access.
- Maintain module boundaries.
- Write tests for business-critical workflows.
- Keep modules independently maintainable.

---

# Performance Rules

Do not prematurely introduce:

- Microservices
- Distributed Transactions
- Event Buses
- Kafka Clusters

unless explicitly requested.

Prefer simplicity.

---

# Future Evolution Path

Current:

Modular Monolith

Future:

Selective service extraction based on:

- Proven bottlenecks
- Independent scaling requirements
- Team ownership requirements

Never split services based on speculation.

---

# Success Criteria

A single codebase should support:

- Retail Pharmacy
- Clinic
- Hospital
- Diagnostic Center
- Multi-Branch Healthcare Organization

through configuration, licensing, and feature enablement rather than separate
products.

This file provides guidance to agents when working with code in this repository.

## Build/Lint/Test Commands

```bash
composer test      # Runs lint + php artisan test (clears config first)
composer lint      # Runs pint in parallel
npm run dev        # Vite dev server
npm run build      # Build frontend assets
php artisan test --compact  # Run tests compactly
```

## Project-Specific Gotchas

- **Flux UI Credentials**: Composer requires Flux UI credentials. Add to
  `composer.json` or CI:
  ```
  composer config http-basic.composer.fluxui.dev "$FLUX_USERNAME" "$FLUX_LICENSE_KEY"
  ```
  Without this, `composer install` will fail.

- **Test Database**: Tests use SQLite in-memory (`:memory:`) - defined in
  `phpunit.xml`. Do not assume MySQL/PostgreSQL.

- **Config Clear**: The `composer test` script runs `php artisan config:clear`
  first. If tests fail unexpectedly, ensure config is fresh.

- **Frontend Build**: Vite 7 + Tailwind CSS 4. Run `npm run build` after changes
  or if you see Vite manifest errors.

- **Auth**: Uses Laravel Fortify with two-factor authentication enabled. Test
  files are in `tests/Feature/Auth/`.
