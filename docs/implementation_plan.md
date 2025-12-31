# Aplikasi CPAR (Corrective Preventive Action Request)
## Product Requirements Document - RPG Method
### Pengadilan Agama Penajam Kelas II

---

<overview>
## Problem Statement

Pengadilan Agama Penajam membutuhkan sistem terpadu untuk mengelola proses perbaikan berkelanjutan (continuous improvement). Saat ini, penanganan ketidaksesuaian dilakukan secara manual melalui formulir kertas atau spreadsheet, menyebabkan:
- Kesulitan tracking status dan progress
- Tidak ada audit trail yang jelas
- Proses approval lambat dan tidak transparan
- Sulit menganalisis tren dan pola masalah

## Target Users

| Persona | Role | Kebutuhan |
|---------|------|-----------|
| **Staf/PP/JSP** | Pelapor | Submit ketidaksesuaian, update progress |
| **Panmud/Kasubag** | Koordinator | Review, assign PIC, root cause analysis |
| **Panitera/Sekretaris** | Verifikator | Verifikasi efektivitas perbaikan |
| **Ketua/Wakil Ketua** | Pimpinan | Final approval, monitoring strategis |
| **Admin** | System Admin | Kelola user, master data, laporan |

## Success Metrics

- ✅ 90% CPAR tersubmit digital dalam 1 hari kerja
- ✅ 80% CPAR selesai sesuai target SLA
- ✅ 100% CPAR memiliki audit trail lengkap
- ✅ < 5% CPAR overdue tanpa tindak lanjut
- ✅ Waktu approval rata-rata < 3 hari kerja

</overview>

---

<functional-decomposition>
## Capability Tree

### Capability: Authentication & Authorization
Mengelola akses pengguna berdasarkan role dan permission

#### Feature: User Login
- **Description**: Autentikasi pengguna dengan NIP dan password
- **Inputs**: NIP, password
- **Outputs**: Session token, user data
- **Behavior**: Validate credentials, create session, load permissions

#### Feature: Role-Based Access Control
- **Description**: Membatasi akses berdasarkan role pengguna
- **Inputs**: User role, requested resource
- **Outputs**: Allow/deny decision
- **Behavior**: Check role permissions against resource policies

---

### Capability: CPAR Management
Mengelola siklus hidup laporan ketidaksesuaian

#### Feature: Create CPAR
- **Description**: Input laporan ketidaksesuaian baru
- **Inputs**: Title, description, category, department, urgency, attachments
- **Outputs**: CPAR record with generated number
- **Behavior**: Validate input, generate CPAR number, save to database, notify coordinator

#### Feature: View CPAR List
- **Description**: Menampilkan daftar CPAR dengan filter dan pagination
- **Inputs**: Filters (status, category, date range), pagination params
- **Outputs**: Paginated list of CPARs
- **Behavior**: Query database with filters, apply role-based visibility

#### Feature: View CPAR Detail
- **Description**: Menampilkan detail lengkap satu CPAR
- **Inputs**: CPAR ID
- **Outputs**: Full CPAR data with approvals, comments, attachments
- **Behavior**: Eager load relationships, check view permission

#### Feature: Update CPAR Progress
- **Description**: Update status dan progress implementasi
- **Inputs**: CPAR ID, progress data, attachments
- **Outputs**: Updated CPAR record
- **Behavior**: Validate status transition, log activity, notify stakeholders

#### Feature: Root Cause Analysis
- **Description**: Input analisis akar masalah (5 Why / Fishbone)
- **Inputs**: CPAR ID, root cause data, corrective/preventive actions
- **Outputs**: Updated CPAR with RCA
- **Behavior**: Save analysis, update status to investigating

---

### Capability: Approval Workflow
Mengelola alur persetujuan berjenjang

#### Feature: Coordinator Review
- **Description**: Review awal oleh Panmud/Kasubag
- **Inputs**: CPAR ID, decision, comment, assigned PIC
- **Outputs**: Approval record
- **Behavior**: Validate reviewer role, create approval record, notify next approver

#### Feature: Verifier Approval
- **Description**: Verifikasi efektivitas oleh Panitera/Sekretaris
- **Inputs**: CPAR ID, verification decision, comment
- **Outputs**: Verification record
- **Behavior**: Check implementation complete, create verification record

#### Feature: Final Approval
- **Description**: Persetujuan final oleh Ketua
- **Inputs**: CPAR ID, decision, comment
- **Outputs**: Closed CPAR
- **Behavior**: Create final approval, set status to closed, log activity

---

### Capability: Dashboard & Reporting
Visualisasi data dan laporan

#### Feature: Dashboard Statistics
- **Description**: Menampilkan ringkasan statistik CPAR
- **Inputs**: Date range, department filter
- **Outputs**: Stat cards, trend chart, category distribution
- **Behavior**: Aggregate data, calculate metrics, render charts

#### Feature: Generate Report
- **Description**: Generate laporan periodik
- **Inputs**: Report type, date range, filters
- **Outputs**: PDF or Excel file
- **Behavior**: Query data, format report, generate downloadable file

#### Feature: Aging Report
- **Description**: Daftar CPAR yang melewati deadline
- **Inputs**: Current date
- **Outputs**: List of overdue CPARs
- **Behavior**: Compare target_date with current date, sort by overdue days

---

### Capability: Notification System
Mengirim pemberitahuan ke stakeholder

#### Feature: Email Notification
- **Description**: Kirim notifikasi via email
- **Inputs**: Recipient, notification type, data
- **Outputs**: Sent email
- **Behavior**: Load email template, inject data, send via SMTP

#### Feature: In-App Notification
- **Description**: Notifikasi dalam aplikasi
- **Inputs**: User ID, notification type, data
- **Outputs**: Notification record
- **Behavior**: Create notification record, broadcast via WebSocket

#### Feature: Deadline Reminder
- **Description**: Pengingat otomatis untuk deadline
- **Inputs**: Current date
- **Outputs**: Reminder notifications
- **Behavior**: Query upcoming deadlines, send reminders to PICs

---

### Capability: Master Data Management
Mengelola data referensi

#### Feature: Manage Users
- **Description**: CRUD operasi untuk user
- **Inputs**: User data
- **Outputs**: User record
- **Behavior**: Validate data, create/update/delete user

#### Feature: Manage Categories
- **Description**: CRUD operasi untuk kategori CPAR
- **Inputs**: Category data (name, code, SLA days)
- **Outputs**: Category record
- **Behavior**: Validate data, manage category

#### Feature: Manage Departments
- **Description**: CRUD operasi untuk unit kerja
- **Inputs**: Department data (name, code, parent)
- **Outputs**: Department record
- **Behavior**: Validate data, manage department hierarchy

</functional-decomposition>

---

<structural-decomposition>
## Repository Structure

```
cpar-papenajam/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                      # Authentication capability
│   │   │   ├── CparController.php         # CPAR Management capability
│   │   │   ├── ApprovalController.php     # Approval Workflow capability
│   │   │   ├── DashboardController.php    # Dashboard capability
│   │   │   ├── ReportController.php       # Reporting capability
│   │   │   └── Admin/
│   │   │       ├── UserController.php     # Master Data - Users
│   │   │       ├── CategoryController.php # Master Data - Categories
│   │   │       └── DepartmentController.php # Master Data - Departments
│   │   ├── Middleware/
│   │   │   └── CheckRole.php              # RBAC capability
│   │   └── Requests/
│   │       ├── StoreCparRequest.php       # CPAR validation
│   │       └── ApprovalRequest.php        # Approval validation
│   ├── Models/
│   │   ├── User.php
│   │   ├── Department.php
│   │   ├── Category.php
│   │   ├── Cpar.php
│   │   ├── CparApproval.php
│   │   ├── CparComment.php
│   │   └── CparAttachment.php
│   ├── Services/
│   │   ├── CparService.php                # CPAR business logic
│   │   ├── ApprovalService.php            # Workflow logic
│   │   ├── ReportService.php              # Report generation
│   │   └── NotificationService.php        # Notification dispatch
│   ├── Notifications/
│   │   ├── CparSubmitted.php
│   │   ├── CparApproved.php
│   │   └── CparDeadlineReminder.php
│   ├── Policies/
│   │   └── CparPolicy.php
│   └── Enums/
│       ├── CparStatus.php
│       ├── UrgencyLevel.php
│       └── UserRole.php
├── resources/js/
│   ├── Pages/
│   │   ├── Auth/Login.tsx
│   │   ├── Dashboard.tsx
│   │   ├── Cpar/
│   │   │   ├── Index.tsx
│   │   │   ├── Create.tsx
│   │   │   ├── Show.tsx
│   │   │   └── Edit.tsx
│   │   ├── Report/Index.tsx
│   │   └── Admin/
│   │       ├── Users/Index.tsx
│   │       ├── Categories/Index.tsx
│   │       └── Departments/Index.tsx
│   └── Components/
│       ├── ui/                            # Shadcn/ui components
│       ├── Layout/
│       │   ├── AppLayout.tsx
│       │   ├── Sidebar.tsx
│       │   └── Header.tsx
│       ├── Cpar/
│       │   ├── CparCard.tsx
│       │   ├── CparTable.tsx
│       │   ├── CparForm.tsx
│       │   ├── ApprovalTimeline.tsx
│       │   └── RootCauseForm.tsx
│       └── Dashboard/
│           ├── StatCard.tsx
│           ├── TrendChart.tsx
│           └── CategoryPieChart.tsx
├── database/
│   ├── migrations/
│   └── seeders/
└── tests/
    ├── Feature/
    └── Unit/
```

## Module Definitions

### Module: Authentication
- **Maps to capability**: Authentication & Authorization
- **Responsibility**: Handle user login, logout, session management
- **Exports**:
  - `LoginController` - handle login/logout
  - `CheckRole` middleware - enforce RBAC

### Module: Cpar
- **Maps to capability**: CPAR Management
- **Responsibility**: Full CRUD operations for CPAR
- **Exports**:
  - `CparController` - HTTP endpoints
  - `CparService` - business logic
  - `Cpar` model - data access

### Module: Approval
- **Maps to capability**: Approval Workflow
- **Responsibility**: Handle multi-level approval workflow
- **Exports**:
  - `ApprovalController` - approval endpoints
  - `ApprovalService` - workflow logic

### Module: Dashboard
- **Maps to capability**: Dashboard & Reporting
- **Responsibility**: Aggregate data and generate reports
- **Exports**:
  - `DashboardController` - dashboard endpoints
  - `ReportController` - report generation
  - `ReportService` - data aggregation

### Module: Notification
- **Maps to capability**: Notification System
- **Responsibility**: Send notifications via email and in-app
- **Exports**:
  - `NotificationService` - dispatch notifications
  - `CparSubmitted`, `CparApproved`, `CparDeadlineReminder` - notification classes

### Module: Admin
- **Maps to capability**: Master Data Management
- **Responsibility**: CRUD for users, categories, departments
- **Exports**:
  - `UserController`, `CategoryController`, `DepartmentController`

</structural-decomposition>

---

<dependency-graph>
## Dependency Chain

### Foundation Layer (Phase 0)
No dependencies - these are built first.

- **base-types**: Enums (CparStatus, UrgencyLevel, UserRole)
- **config**: Environment configuration (.env, config files)
- **database-schema**: Migrations for all tables
- **auth-setup**: Laravel Breeze authentication scaffold

### Data Layer (Phase 1)
- **models**: Depends on [database-schema, base-types]
  - User, Department, Category, Cpar, CparApproval, CparComment, CparAttachment
- **seeders**: Depends on [models]
  - DepartmentSeeder, CategorySeeder, UserSeeder
- **policies**: Depends on [models]
  - CparPolicy

### Core Services Layer (Phase 2)
- **cpar-service**: Depends on [models, policies, base-types]
  - CPAR business logic
- **approval-service**: Depends on [models, cpar-service]
  - Workflow state machine
- **notification-service**: Depends on [models]
  - Email and in-app notifications

### Controller Layer (Phase 3)
- **cpar-controller**: Depends on [cpar-service, approval-service]
  - CRUD endpoints
- **approval-controller**: Depends on [approval-service, notification-service]
  - Approval workflow endpoints
- **dashboard-controller**: Depends on [models]
  - Dashboard data aggregation
- **report-controller**: Depends on [models, cpar-service]
  - Report generation

### Admin Layer (Phase 3)
- **admin-controllers**: Depends on [models]
  - UserController, CategoryController, DepartmentController

### Frontend Foundation (Phase 4)
- **ui-components**: Depends on [auth-setup] (Shadcn/ui installation)
  - Button, Card, Table, Dialog, etc.
- **layout-components**: Depends on [ui-components]
  - AppLayout, Sidebar, Header

### Frontend Pages (Phase 5)
- **dashboard-page**: Depends on [layout-components, dashboard-controller]
- **cpar-pages**: Depends on [layout-components, cpar-controller]
  - Index, Create, Show, Edit
- **report-page**: Depends on [layout-components, report-controller]
- **admin-pages**: Depends on [layout-components, admin-controllers]

### Integration Layer (Phase 6)
- **notifications-integration**: Depends on [notification-service, cpar-controller, approval-controller]
- **scheduler**: Depends on [notification-service]
  - Deadline reminder scheduler

</dependency-graph>

---

<implementation-roadmap>
## Development Phases

### Phase 0: Foundation
**Goal**: Setup project dengan semua konfigurasi dasar

**Entry Criteria**: Clean Laravel project

**Tasks**:
- [ ] Setup Laravel 12 + Inertia v2 + React 19 (depends on: none)
  - Acceptance: `php artisan serve` runs without error
  - Test: Home page renders
- [ ] Configure MySQL 9.x database (depends on: none)
  - Acceptance: Database connection works
  - Test: `php artisan migrate` succeeds
- [ ] Create Enums (CparStatus, UrgencyLevel, UserRole) (depends on: none)
  - Acceptance: Enums defined with all values
  - Test: Enum values accessible in code
- [ ] Create all migrations (depends on: database)
  - Acceptance: All tables created
  - Test: `php artisan migrate:fresh` succeeds
- [ ] Install Tailwind CSS v4 + Shadcn/ui (depends on: project setup)
  - Acceptance: Sample component renders with styles
  - Test: Button component visible

**Exit Criteria**: Project runs, database migrated, UI framework ready

**Delivers**: Developers can start building features

---

### Phase 1: Data Layer
**Goal**: Models, relationships, and seeders ready

**Entry Criteria**: Phase 0 complete

**Tasks**:
- [ ] Create Eloquent Models with relationships (depends on: migrations)
  - Acceptance: All models with proper relationships
  - Test: Relationships return correct related data
- [ ] Create Model Factories (depends on: models)
  - Acceptance: Factories generate valid test data
  - Test: `User::factory()->create()` works
- [ ] Create Seeders (depends on: factories)
  - Acceptance: Database seeded with sample data
  - Test: `php artisan db:seed` populates data
- [ ] Create CparPolicy (depends on: models)
  - Acceptance: Authorization rules defined
  - Test: Policy methods return correct boolean

**Exit Criteria**: Database populated, models working with relationships

**Delivers**: Backend data layer ready for service implementation

---

### Phase 2: Core Services
**Goal**: Business logic layer complete

**Entry Criteria**: Phase 1 complete

**Tasks**:
- [ ] Implement CparService (depends on: models, policies)
  - Acceptance: CRUD logic works
  - Test: Service methods pass unit tests
- [ ] Implement ApprovalService (depends on: CparService)
  - Acceptance: Workflow state transitions work
  - Test: Status transitions validated
- [ ] Implement NotificationService (depends on: models)
  - Acceptance: Notifications dispatched
  - Test: Mail fake receives notifications

**Exit Criteria**: All business logic implemented and tested

**Delivers**: Services ready for controller consumption

---

### Phase 3: Controllers & API
**Goal**: All API endpoints working

**Entry Criteria**: Phase 2 complete

**Tasks**:
- [ ] Implement CparController (depends on: CparService)
  - Acceptance: All CRUD endpoints work
  - Test: Feature tests pass for all endpoints
- [ ] Implement ApprovalController (depends on: ApprovalService, NotificationService)
  - Acceptance: Approval workflow accessible via HTTP
  - Test: Approval flow works end-to-end
- [ ] Implement DashboardController (depends on: models)
  - Acceptance: Dashboard data returned correctly
  - Test: Stats calculation correct
- [ ] Implement ReportController (depends on: CparService)
  - Acceptance: PDF/Excel download works
  - Test: File generated with correct data
- [ ] Implement Admin Controllers (depends on: models)
  - Acceptance: User, Category, Department CRUD works
  - Test: Admin operations function correctly

**Exit Criteria**: All HTTP endpoints working and tested

**Delivers**: Backend API complete, ready for frontend

---

### Phase 4: Frontend Foundation
**Goal**: UI component library and layout ready

**Entry Criteria**: Phase 3 complete (backend API ready)

**Tasks**:
- [ ] Install and configure Shadcn/ui components (depends on: none)
  - Acceptance: Core components available
  - Test: Components render correctly
- [ ] Create AppLayout with Sidebar (depends on: ui-components)
  - Acceptance: Layout wraps pages correctly
  - Test: Navigation works
- [ ] Create Header component (depends on: ui-components)
  - Acceptance: User menu, notifications visible
  - Test: User actions work

**Exit Criteria**: Reusable layout and UI components ready

**Delivers**: Frontend foundation for page development

---

### Phase 5: Frontend Pages
**Goal**: All pages implemented

**Entry Criteria**: Phase 4 complete

**Tasks**:
- [ ] Dashboard page with charts (depends on: layout, dashboard-controller)
  - Acceptance: Stats and charts render with real data
  - Test: Data matches backend
- [ ] CPAR Index page (depends on: layout, cpar-controller)
  - Acceptance: List, filter, pagination work
  - Test: Filtering produces correct results
- [ ] CPAR Create/Edit pages (depends on: cpar-controller)
  - Acceptance: Form submission works
  - Test: Validation errors display
- [ ] CPAR Show page with approval timeline (depends on: cpar-controller, approval-controller)
  - Acceptance: Detail and workflow visible
  - Test: Approval actions work
- [ ] Report page (depends on: report-controller)
  - Acceptance: Download PDF/Excel works
  - Test: Files download correctly
- [ ] Admin pages (depends on: admin-controllers)
  - Acceptance: CRUD operations work
  - Test: Create/edit/delete function

**Exit Criteria**: All pages functional and tested

**Delivers**: Complete user interface

---

### Phase 6: Integration & Polish
**Goal**: Notifications, scheduler, final polish

**Entry Criteria**: Phase 5 complete

**Tasks**:
- [ ] Wire up email notifications (depends on: notification-service)
  - Acceptance: Emails sent on CPAR events
  - Test: Mail received in test environment
- [ ] Implement deadline reminder scheduler (depends on: notification-service)
  - Acceptance: Daily reminders for upcoming deadlines
  - Test: Scheduler runs correctly
- [ ] Add audit trail logging (depends on: all controllers)
  - Acceptance: Activity log populated
  - Test: Actions logged correctly
- [ ] Performance optimization (depends on: all)
  - Acceptance: Page loads < 2s
  - Test: Lighthouse score > 80

**Exit Criteria**: Production-ready application

**Delivers**: Complete, polished application

</implementation-roadmap>

---

<test-strategy>
## Test Pyramid

```
        /\
       /E2E\       ← 10% (Browser tests with Pest v4)
      /------\
     /Integration\ ← 30% (Feature tests)
    /------------\
   /  Unit Tests  \ ← 60% (Service & model tests)
  /----------------\
```

## Coverage Requirements
- Line coverage: 80% minimum
- Branch coverage: 70% minimum
- Function coverage: 90% minimum
- Critical paths: 100% coverage

## Critical Test Scenarios

### CPAR Lifecycle
**Happy path**:
- User creates CPAR → Coordinator reviews → Verifier approves → Ketua closes
- Expected: Status transitions correctly, notifications sent

**Edge cases**:
- Empty description submission
- Expected: Validation error displayed

**Error cases**:
- Unauthorized approval attempt
- Expected: 403 Forbidden response

**Integration points**:
- CPAR creation triggers notification to coordinator
- Expected: Notification created in database, email queued

### Approval Workflow
**Happy path**:
- Coordinator approves, verifier verifies, ketua closes
- Expected: Status changes at each step

**Error cases**:
- Skip approval level (staf tries to close)
- Expected: Policy blocks action

### Dashboard Aggregation
**Integration points**:
- Dashboard stats match actual CPAR counts
- Expected: Counts accurate after CPAR operations

## Test Generation Guidelines
- Use Pest v4 for all tests
- Use factories for test data
- Mock external services (email, queue)
- Test policies with RefreshDatabase trait
- Browser tests for critical user flows

</test-strategy>

---

<architecture>
## Technology Stack

| Layer | Technology | Version | Rationale |
|-------|------------|---------|-----------|
| **Backend** | Laravel | 12.x | Modern PHP framework, active community |
| **Frontend** | React.js | 19.2.x | Latest features, performance |
| **Bridge** | Inertia.js | 2.x | SPA without API complexity |
| **Database** | MySQL | 9.x | Relational data, transactions |
| **CSS** | Tailwind CSS | 4.x | Utility-first, fast development |
| **UI** | Shadcn/ui | Latest | Accessible, customizable |
| **UX** | Magic UI | Latest | Animations, micro-interactions |
| **Build** | Vite | 6.x | Fast HMR, modern bundling |

## Data Models

See Database Schema in ERD section above.

## Key Design Decisions

**Decision: Inertia.js over REST API**
- **Rationale**: Simpler architecture, shared validation, no API maintenance
- **Trade-offs**: Less flexibility for mobile apps
- **Alternatives**: REST API + React SPA

**Decision: Service Layer Pattern**
- **Rationale**: Separate business logic from controllers
- **Trade-offs**: More files to maintain
- **Alternatives**: Fat controllers

**Decision: Enum-based Status**
- **Rationale**: Type-safe status values, IDE support
- **Trade-offs**: Migration needed for new statuses
- **Alternatives**: String constants

</architecture>

---

<risks>
## Technical Risks

**Risk**: React 19 + Inertia v2 compatibility issues
- **Impact**: High - blocks frontend development
- **Likelihood**: Low - both are stable
- **Mitigation**: Test early, pin specific versions
- **Fallback**: Downgrade to React 18 if needed

**Risk**: Performance degradation with large CPAR datasets
- **Impact**: Medium - slow page loads
- **Likelihood**: Medium - depends on usage
- **Mitigation**: Eager loading, pagination, caching
- **Fallback**: Add database indexes, implement lazy loading

## Dependency Risks

**Risk**: Shadcn/ui component breaking changes
- **Impact**: Medium - UI refactoring needed
- **Likelihood**: Low - components are stable
- **Mitigation**: Lock component versions
- **Fallback**: Use Radix primitives directly

## Scope Risks

**Risk**: Feature creep during UAT
- **Impact**: High - delays deployment
- **Likelihood**: High - common in internal projects
- **Mitigation**: Fix scope in PRD, defer enhancements to v2
- **Fallback**: Prioritize MVP features

</risks>

---

<appendix>
## References

1. Perma Nomor 7 Tahun 2015 - Struktur Organisasi PA Kelas II
2. Perpres No. 95 Tahun 2018 - SPBE
3. ISO 9001:2015 - Quality Management System
4. Laravel 12 Documentation
5. Inertia.js v2 Documentation

## Glossary

| Term | Definition |
|------|------------|
| **CPAR** | Corrective Preventive Action Request |
| **RCA** | Root Cause Analysis |
| **PIC** | Person In Charge |
| **SLA** | Service Level Agreement |
| **PP** | Panitera Pengganti |
| **JSP** | Juru Sita Pengganti |

## Open Questions

1. SSO integration dengan SIPP diperlukan untuk v1?
2. Backup data existing dari manual process?
3. Training timeline yang sesuai dengan jadwal Pengadilan?

</appendix>

---

_Dokumen ini disusun menggunakan RPG (Repository Planning Graph) methodology untuk Task Master AI parsing._

_Versi: 2.0 | Format: PRD-RPG | Tanggal: 31 Desember 2025_
