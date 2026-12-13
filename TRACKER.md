# Support Activity Tracker

The tracker is an authenticated applications-support workspace for operators and administrators.

## User management and provisioning

Public registration is disabled. Administrators can create member or administrator accounts and manage roles from **User Management**. Access is restricted to administrators; new accounts are marked verified, consistent with the provisioning commands.

The terminal command remains available for initial or operational provisioning:

```bash
php artisan support:create-user
```

The command prompts for the operator name, email, and hidden password. It never accepts a password as a command-line argument. The terminal prompt also asks whether the account should be an administrator.

Administrator access can also be granted or revoked by email when the web interface is unavailable:

```bash
php artisan support:make-admin operator@example.com
php artisan support:make-admin operator@example.com --revoke
```

## Main destinations

- **Dashboard**: persisted daily totals, pending handovers, recent updates and personnel summary.
- **Activities**: date/status/responsible-person filters, search, sorting and daily detail.
- **Handover**: pending activities for a selected day with latest remarks and complete timelines.
- **Reports**: compatible custom-range activity history.
- **Personnel**: actual operator directory and update counts.
- **Activity Management**: administrator-only reusable definitions and responsible-person assignments.
- **User Management**: administrator-only user search, account creation, account details, and role management.

The existing `/activity-history` URL redirects to `/reports`.

## Update integrity

Activity updates are append-only. Daily status and responsibility are stored separately on the daily record. The responsible person is snapshotted from the reusable definition only when a daily record is first created. Every update submission uses a server-validated unique submission key to prevent duplicate timeline entries on retry or double submission.

## Carry-forward and availability

The `support:carry-forward` command and the administrator-only **Carry forward pending** action use the same service. It copies only yesterday's pending daily records to the target date, preserving their responsible-assignee snapshot and creating no update or attributed author. Re-running for the same date is safe: the unique activity/date key and conflict-tolerant insert prevent duplicates, and existing records are never overwritten.

Laravel schedules carry-forward daily at 00:05 in the application timezone. Production needs a Render Cron Job (or equivalent) that runs `php artisan schedule:run` every minute. Configure it with the same application environment and database as the web service. Set production `APP_ENV`, `APP_KEY`, `APP_DEBUG=false`, `APP_URL`, and the appropriate `DB_CONNECTION`/database connection variables; the database must be reachable by both services. Keep the scheduler output and Laravel application logs available for failure investigation. A safe manual retry is `php artisan support:carry-forward YYYY-MM-DD`; it uses the same idempotent logic.

Activity and personnel availability periods are recorded separately from update authors and responsible assignees. Personnel availability can be changed by an administrator on **Personnel**; activity availability follows definition activation/deactivation. Each period records its source:

- `tracked`: changes recorded by the application after the migration.
- `migration_cutoff`: current active definitions and existing personnel, starting on the migration date.
- `recorded_daily_activity` / `recorded_update`: one-day historical periods backed by an actual daily record or authenticated update.

The migration date is the historical cutoff. No pre-cutoff gaps or personnel/activity deactivation dates are inferred. Not-reported totals count every calendar day inside recorded activity-availability periods that has no submitted update; a carried-forward row without an update remains not reported. When a report is filtered by personnel, **Update author** means the authenticated update author and **Responsible assignee** means the daily-record assignee. Missing updates have neither dimension, so the aggregate not-reported total is intentionally omitted while either personnel filter is active. No Render deployment manifest is assumed or generated.
