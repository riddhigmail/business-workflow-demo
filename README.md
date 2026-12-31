# Business Workflow Demo — Laravel 12

A reusable, fictional demonstration of business technology solutions. It shows a complete enquiry-to-follow-up workflow without sharing production credentials or client data.

## Features
- Four industry workspaces: digital agency, travel agency, healthcare and retail/ecommerce.
- Dynamic dashboard, opportunity value chart and visual Kanban pipeline. Drag a card or use its accessible stage selector.
- Enquiry capture with automated follow-up creation, role simulation and a printable quotation preview.
- Automation lab: a simulated website payload creates a lead and task through the real Laravel backend.
- Interactive workload savings estimate and predefined, rules-based business assistant. No live AI or external integration.
- Guided tour, session-specific JSON endpoint, activity log and reset.

## Run locally
PHP 8.2+ and Composer are required.

1. Clone the repository or extract the source.
2. Run composer install.
3. Copy .env.example to .env and run php artisan key:generate.
4. Run php artisan serve and open http://127.0.0.1:8000/.
5. Run php artisan test --filter=DemoWorkflowTest for the functional tests.

## Demo privacy
Data is isolated in a server-side session, not a shared CRM database. Role switching is deliberately available to every visitor to demonstrate read-only vs manager controls; it is not production authentication. All names and amounts are fictional. Do not enter real client, patient or confidential information. External integrations, messages, payments and AI services are not called.

## Public deployment
Use a dedicated HTTPS demo domain. Generate a separate APP_KEY, set APP_ENV=production, APP_DEBUG=false, APP_URL to the HTTPS URL, SESSION_SECURE_COOKIE=true, CACHE_STORE=file, SESSION_DRIVER=file, QUEUE_CONNECTION=sync and MAIL_MAILER=array. Protect .env, internal code, vendor and storage from direct HTTP access (prefer a public/ document root). Ensure storage and bootstrap/cache are writable. Review public hosting security, independent browser-session isolation and rate limits before sharing.
