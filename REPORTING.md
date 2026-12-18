# Administrative dashboard and Reports Center

## Scope and architecture

This pass continued the in-progress replacement of the table-heavy administrator dashboard. The workspace already contained the routes, report catalog, controller, exports, reporting services, Blade pages and partial JavaScript. The shared stylesheet was absent. The old report routes remain available alongside 31 catalog reports. The catalog lists each title, description, visible columns, supported filters and grouping dimensions. Its six template links and six institutional downloads use the existing DashboardController.

The review covered routes/web.php, role middleware and User role checks, the application layout, sidebar, registration tests, dashboard and legacy report code, reporting services, export classes, Blade controls and page scripts. The admin routes require authentication and the admin role. InstitutionalController validates filters and rendering options. ReportScope supplies working terms, choices, labels and drill-down links. Records builds database queries. ReportTable supplies aggregate counts, grouping, search and sorting. Overview assembles cards and deferred panels. The same filtered query feeds detail, print, PDF, Excel and CSV. Original institutional downloads retain their own working-term rules. Template date defaults use the start of the year through today when no dates are supplied.

## Metric definitions

- The working academic year and semester come from working_sem_sy. Academic filters apply to the corresponding records. Semester applies to diploma enrollment. Calendar dates include both endpoints. The catalog describes the event date for each report. The trend shows up to twelve months and deduplicates enrolled learners within each month across both enrollment sources.
- Registered students count distinct active student accounts in users. The secondary count uses account creation in the selected calendar range, defaulting to the current month. The main link opens the active directory. Draft data is excluded. Demographics use user_profile and age at the range end or today.
- Active enrollees are the union of learner IDs on active advising and subject rows and active qualification_enrollee rows. Each branch applies its supported filters. A subject or batch enrollment is a transaction. A learner may have multiple transactions. Classification and submitted-document JSON selections join to their reference lists using string and numeric IDs. Group totals can overlap.
- Active qualifications and diploma programs use directory status. Ongoing trainer_qualifications require active status and today's date within the start and finish dates. Trainer workload counts ongoing batches. Assessor workload counts eligible active assignments. Directory account status remains separate from workload filters.
- Graduates count distinct completed trainees by scheduled batch finish. Completion rate uses completed enrollment rows divided by active plus completed rows by enrollment date. These periods can differ. Scholarship coverage uses nonblank scholarship entries. Blank funding is unknown.
- Attempts use active qualification_enrollee_assessor assignments for active or completed trainees. Results use grades against current active competencies. Missing requirements or excess grade entries are unverified. Partial recognized results are pending. A full set with any Not Yet Competent grade fails. Assessed learners are distinct learners with finalized attempts. Competency rate divides competent attempts by all finalized attempts. Rates with zero denominators display N/A.
- Subject grades of 75 through 100 pass, positive values below 75 fail, 1000 is incomplete and zero or null is pending. Graded rate divides passed plus failed by all subject records. Completions and credits use their own event records.
- Attention links count the corresponding filtered requests, assignments, training completions, grade rows or student records. Profile remarks signal notes for review. Activity uses source creation timestamps and available actor IDs. Schedules include dated training and assessment events and upcoming personnel credential expiries.

## Changes in this pass

- Added public/assets/css/insights.css for the shared shell, KPI grid, cards, filter controls, sidebar, charts, table scrolling, responsive layouts and focus states. Updated resources/views/components/layout/sidebar.blade.php, resources/views/components/insights/control.blade.php, resources/views/admin/insights/analytics.blade.php and public/assets/js/pages/insights.js. Reused shell, filters, control and chart components. Large lists use existing Select2 when available.
- Updated config/reports.php, app/Services/Reporting/{ReportScope,Records,ReportTable,Overview}.php and app/Http/Controllers/InstitutionalController.php. Fixed pending request scope, trainer filters on assessor workload, date range registration counts, trend link dates, literal zero searches and activity tie ordering. Reused totals for demographics, training and ungrouped pagination.
- Added tests/Feature/InstitutionalReportsTest.php and REPORTING.md. Updated AGENTS.md. No repository SKILL.md was found. No database schema, registration draft, dependency or official template changes were made in this pass.

## Verification and performance

Local read-only MySQL probes used the existing application schema. The baseline is the partial implementation at the start of this pass. Timings are individual local samples including framework overhead and variable cache warmth. They do not establish a production speedup.

| HTTP request | Queries before | Queries after | Before ms | After ms |
| --- | ---: | ---: | ---: | ---: |
| Dashboard | 29 | 29 | 106 | 322 |
| Analytics | 18 | 16 | 24 | 142 |
| Operations | 21 | 17 | 137 | 125 |
| Student report | 6 | 5 | 220 | 43 |

Service-only samples for primary, analytics and operations were 21, 16 and 146 ms before and 20, 14 and 126 ms after. Initial dashboard and panel timings should be measured again with repeated warm and cold runs on representative hosting. Profile JSON selection joins and year-option scans deserve attention before adding caching or indexes.

- All 31 detail queries and available grouping dimensions executed. A separate all-filter query check caught the assessor trainer-column error and passed after correction. HTTP checks returned 200 for dashboard, both panels, center, 31 searched reports, 31 grouped reports and six legacy template pages. These checks establish rendering and query execution. They do not validate every historical mapping.
- All eight cards and the one populated attention link matched report summaries in each of three scopes covering all records, calendar 2026 and an academic year with semester.
- Isolated SQLite tests passed for reporting (5 tests, 37 assertions) and registration (4 tests, 60 assertions). Coverage includes student-role rejection on admin routes, invalid filters, grouped totals, multi-selection counts, finalized attempts, filter consistency in print, CSV and Excel, and PDF response generation. PDF contents, physical printing, every role, large exports and all historical templates still need review. No official TESDA compliance determination was made.
- Headless Edge with synthetic long labels, cards, controls, trend and wide table measured zero page overflow and successful programmatic card focus at 320, 390, 768, 844, 1024 and 1440 px widths. Full authenticated visual review, keyboard traversal, zoom, screen reader and physical device testing remain open.
- JavaScript syntax check and Vite production build passed. Vite warned of outdated Browserslist data.

## Missing evidence and future work

Student certificate issuance needs an issuance record and date linked to the learner and qualification. Personnel credentials cannot establish student issuance. Funding utilization needs allocated slots or budgets and disbursements. Verified compliance requires a dated requirement checklist and review outcomes. Historical competency changes require versioned requirements for a reliable reconstruction. A full audit trail requires recorded actors and actions beyond available source timestamps. Confirm these workflows with the institution before proposing schema changes. Validate historical statuses and TESDA formats with report owners before rollout.
