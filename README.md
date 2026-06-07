# README.md

# Healthcare Platform

A modular Healthcare, Pharmacy, and Retail Management Platform designed to
support pharmacies, clinics, hospitals, diagnostic centers, and multi-branch
healthcare organizations.

The platform is designed as a SaaS-ready, self-hostable, modular monolith with
strong tenant isolation and future enterprise scalability.

---

# Vision

Build a healthcare platform that can operate in multiple configurations:

- Retail Pharmacy
- Clinic
- Medical Center
- Hospital
- Diagnostic Center
- Enterprise Healthcare Group

The same codebase should support all configurations through modular feature
enablement.

---

# Core Principles

## Modular

Every business capability is a module.

Examples:

- Inventory
- POS
- Patients
- Doctors
- Consultation
- Pharmacy
- Billing
- Laboratory
- Admission

Modules can be enabled or disabled independently.

---

## Tenant Isolation

Every tenant owns:

- Database
- Storage
- Cache Namespace

Tenant failures must not affect other tenants.

---

## SaaS Ready

The platform supports:

- Subscription Plans
- Feature Flags
- Usage Limits
- Licensing
- Multi-Branch Organizations

from day one.

---

## Self Host Ready

The platform must support:

- Cloud SaaS
- Private Cloud
- On-Premise Deployment

without architecture changes.

---

# Architecture

## Control Plane

Independent services responsible for platform management.

### Tenant Service

Responsibilities:

- Organization Management
- Tenant Provisioning
- Database Provisioning
- Domain Management
- Branch Management

### Subscription Service

Responsibilities:

- Plans
- Billing
- Renewals
- Usage Limits

### Licensing Service

Responsibilities:

- License Keys
- License Validation
- Self-Hosted Activation

### Notification Service

Responsibilities:

- Email
- SMS
- WhatsApp
- Push Notifications

---

## Data Plane

Healthcare Platform

Implemented as a Modular Monolith.

Modules communicate using domain events.

---

# Business Modules

## Core

Cannot be disabled.

Features:

- Authentication
- Authorization
- Roles
- Permissions
- Settings
- Audit Logs

---

## Inventory

Features:

- Products
- Categories
- Suppliers
- Purchases
- Stock Adjustments
- Batch Tracking
- Expiry Tracking

Dependencies:

- Core

---

## POS

Features:

- Walk-in Sales
- Receipts
- Returns
- Discounts

Dependencies:

- Inventory

---

## Patients

Features:

- Registration
- Demographics
- Medical History

Dependencies:

- Core

---

## Doctors

Features:

- Doctors
- Specialties
- Schedules

Dependencies:

- Core

---

## Appointments

Features:

- Booking
- Follow-ups
- Availability

Dependencies:

- Patients
- Doctors

---

## Queue

Features:

- Check-In
- Waiting Queue
- Priority Queue

Dependencies:

- Patients

---

## Consultation

Features:

- Encounters
- Diagnoses
- Notes

Dependencies:

- Patients
- Doctors

---

## Prescription

Features:

- Internal Prescriptions
- External Prescriptions

Dependencies:

- Consultation

---

## Pharmacy

Features:

- Dispensing
- Medication Review
- Prescription Fulfillment

Dependencies:

- Inventory

---

## Pharmacy Retail

Features:

- OTC Sales
- Walk-in Sales
- External Prescription Sales

Dependencies:

- Inventory
- POS

---

## Billing

Features:

- Invoices
- Payments
- Refunds

Dependencies:

- Core

---

## Laboratory

Future Module

---

## Radiology

Future Module

---

## Admission

Future Module

---

# Supported Pharmacy Workflows

## Internal Prescription

Patient → Consultation → Prescription → Pharmacy → Payment → Dispense

## External Prescription

Customer → Prescription Upload → Pharmacy → Payment → Dispense

## OTC Sale

Customer → POS Sale → Payment

---

# Patient Journey

Patient Arrival → Registration → Appointment or Walk-In → Queue → Consultation →
Prescription → Pharmacy → Billing → Payment → Dispensing → Visit Complete

---

# Scalability Strategy

## Stage 1

Single Application

Vertical Scaling

Target:

- 1-50 Organizations

---

## Stage 2

Multiple Application Nodes

Load Balancer

Target:

- 50-500 Organizations

---

## Stage 3

Dedicated Workers

Dedicated Reporting

Dedicated Notifications

Target:

- 500+ Organizations

---

## Stage 4

Selective Service Extraction

Only after proven need.

---

# Multi-Tenancy Strategy

Database Per Tenant

Example:

tenant_abc_hospital tenant_xyz_clinic tenant_retail_pharmacy

Benefits:

- Isolation
- Easier Backup
- Easier Restore
- Self Hosting Compatibility

---

# Event Driven Architecture

Domain Events:

- PatientCheckedIn
- VisitStarted
- ConsultationCompleted
- PrescriptionCreated
- PrescriptionCancelled
- InvoiceCreated
- PaymentReceived
- MedicationDispensed

Modules should communicate through events whenever possible.

---

# Product Roadmap

## Version 1

- Inventory
- POS
- Patients
- Doctors
- Queue
- Consultation
- Prescription
- Pharmacy
- Billing

## Version 2

- Laboratory
- Radiology

## Version 3

- Admission
- Ward Management

## Version 4

- SaaS Portal
- Subscription Management
- Licensing

## Version 5

- Mobile Apps
- Patient Portal
- Telemedicine

---

# Non-Negotiable Rules

1. Core module cannot be disabled.
2. Inventory must work independently.
3. POS must work independently.
4. Pharmacy Retail must work independently.
5. Tenant data must be isolated.
6. Inventory decreases only during dispensing or retail sales completion.
7. Billing is reusable across all modules.
8. Every critical action must be auditable.
9. Modules must remain loosely coupled.
10. Feature flags control functionality.
