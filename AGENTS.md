# DOPI-SIMS development guidelines

## Shared interface

Apply these rules to every new or updated DOPI-SIMS page and component. Inspect the existing Laravel routes, role middleware, Blade layout, models, validation, reports and related JavaScript before changing a workflow. Preserve existing data contracts, permissions and audit fields. Avoid adding frontend frameworks or build dependencies for ordinary UI work.

Use the existing application shell and the login and registration pages as visual references. Reuse the registration field component in resources/views/components/registration/field.blade.php, the scoped styles in public/assets/css/registration.css, the studentConfirm helper and the existing Select2, SweetAlert and toastr integrations. Extract shared controls into Blade components and shared styles as their use expands. Extend existing variants before introducing a new one.

- Keep navigation and breadcrumbs consistent. Give each page one heading, a short description and a clear primary action. Use a flexible content area up to 1400px, 24–32px desktop padding, 16px mobile padding, 24–32px section spacing and 16–20px field gaps.
- Use Poppins for headings and Segoe UI with a sans-serif fallback for body text. Use 24–28px page headings, 16–18px section headings, 13–14px medium or semibold labels, 14–16px input text and 12–13px helper text.
- Use institutional navy #0B2D50, primary blue #086B9C, secondary blue #167DA4 and sparse gold #EAC85D accents. Use #F8FAFC backgrounds, white surfaces, #CBD5E1 borders, #0F172A text, #64748B secondary text, #15803D success, #B45309 warning and #DC2626 danger. Ensure contrast on the actual surface.
- Use white cards with subtle borders, 12–16px corners and minimal shadows. Separate related sections with spacing and dividers. Avoid decorative gradients, unnecessary animation and nested cards.
- Use blue primary buttons, outlined secondary actions, quiet cancellation links and destructive styling for destructive actions. Keep labels specific. During loading, announce progress, disable duplicate submissions, preserve user input and restore controls on failure.
- Standardize text, email, password, number, telephone, date and date-picker inputs, textareas, selects, input groups and file controls. Provide visible labels 6–8px above fields, required indicators, 44–48px control heights, 8–10px corners, readable placeholders and distinct disabled, read-only, focus and validation states. Keep units and prefixes accessible. Allow textareas to expand.
- Use native keyboard-operable checkboxes, radio groups and switches with clickable labels, 18–20px controls, generous targets, blue selected states and wrapping text. Group related choices with legends. Use accessible searchable selects for large datasets, debounce lookups, provide empty and loading states, prevent duplicates and support removable chips for multi-selects.
- Give image uploads a default avatar, preview, replace and remove actions. Explain formats and limits. Validate file contents and size on the server, preserve existing uploads unless explicitly changed and surface errors inline.
- Use semantic tables with named column headers, identified row actions and meaningful empty states with a next action. Keep wide tables scrollable within their container. Use an explicit loading state and an actionable error state.
- Reserve modals for focused tasks. Use accessible titles, focus management, keyboard dismissal and focus restoration. Use shared confirmations with a specific action, affected record, consequence and safe cancellation. Distinguish deletion from deactivation. Protect unsaved edits. A final review needs no second save confirmation.
- Use concise notifications and accessible status or alert regions. Associate inline errors with fields and focus the first invalid field, including on another step. Validate on the server, retain CSRF and authorize every lookup and write. Save related records transactionally. Keep sensitive information out of logs, browser storage and list payloads that do not need it.
- Adapt desktop columns to tablets and single-column phones. Keep navigation and sticky actions keyboard accessible and clear of safe areas, fixed headers and form content. Test portrait, landscape, zoom, long labels, keyboard interaction, focus visibility and horizontal overflow. Convey state through text or icons as well as color.

## Administrative dashboard and reports

- Keep the overview compact and actionable. Use real records, state each period and denominator, and link summaries to filtered reports. Keep detailed tables in Reports Center. Exclude registration drafts from every dashboard query, notification and activity feed. Preserve registration recovery features.
- Use config/reports.php, the reporting services and the shared insights Blade components for new work. Document metric definitions and missing data in REPORTING.md. Preserve official templates and mappings. Distinguish distinct learners, selections, transactions, assessment attempts and issued credentials. Never infer unsupported outcomes.
- Protect every panel, report and export with admin middleware. Validate applicable filters and preserve search, grouping and sort across pagination and exports. Test drill-down parity, multiple selections, empty denominators and restricted roles with isolated fixtures.
- Use server-side pagination and aggregate queries. Avoid N+1 queries and polling. Measure query counts and response times before and after changes. Scope cached values to authorized users and filters, document invalidation and preserve Hostinger compatibility. Follow the shared interface rules above for reusable controls and all responsive and accessible states.

## Verification

Use isolated data for write tests. For registration run php vendor/bin/phpunit --filter StudentRegistrationTest, check changed scripts with node --check and run npm run build. Check create and edit behavior, validation, role restrictions, relationship preservation and existing reports. Document untested flows explicitly.
