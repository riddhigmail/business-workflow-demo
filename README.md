# Business Workflow Demo (Laravel 12)
An independent, fictional CRM demo for prospects. No production credentials, real client data or third-party keys are included.

## Install locally (PHP 8.2+ and Composer)
1. Extract the ZIP, open a terminal in the Business_Demo directory.
2. Run composer install.
3. Copy .env.example to .env.
4. Run php artisan key:generate.
5. Run php artisan serve.
6. Open http://127.0.0.1:8000/ .

## Demonstration
- Add a fictional company enquiry. A qualification task is created automatically.
- Change its stage to Qualified, Proposal, Won or Lost.
- Complete or reopen tasks and watch counts update.
- Apply Viewer to demonstrate write restrictions; apply Manager to return.
- Open the JSON endpoint to view session-specific data.
- Reset demo restores sample records.
Role switching is intentionally available to every visitor for demonstration only, not production authentication. Data is stored in the isolated server-side session, not a shared CRM database. The JSON endpoint is a sample read-only endpoint, not an externally integrated API. No email, WhatsApp or payment calls occur. Do not enter personal or confidential information.

## Before public hosting
Host this separately from any client systems, on a dedicated HTTPS demo domain or subdomain. Use public/ as the host document root, generate a unique APP_KEY, set APP_ENV=production, APP_DEBUG=false, APP_URL to the HTTPS URL and SESSION_SECURE_COOKIE=true. Leave CACHE_STORE=file, SESSION_DRIVER=file, QUEUE_CONNECTION=sync and MAIL_MAILER=array. Ensure storage and bootstrap/cache are writable by the app. Configure web server request limits and periodic session cleanup; do not enable access to the project root, storage or .env. Test two independent browser sessions and review public hosting security before sending the URL to prospects.
