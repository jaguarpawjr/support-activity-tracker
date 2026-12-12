# Support activity tracker

The tracker is available to authenticated, verified users at **Daily overview**. Team members can select a day, report an activity as pending or done, and add a handover note. Each submission adds an immutable update with the authenticated actor and server timestamp; changing status never erases earlier notes. **Activity history** supports date ranges of up to one year, status filters, and activity-name search.

Administrators can maintain reusable definitions at **Manage activities**. Deactivate definitions instead of removing them: existing records and audit trails remain available. Administration is protected by the `SupportActivityPolicy`; the `is_admin` flag is not mass assignable.

## Provision an administrator

Create a regular account through the existing registration process, then run this command on the server as an operator:

```sh
php artisan support:make-admin person@example.com
```

The target account must already exist. Revoke administrator access with:

```sh
php artisan support:make-admin person@example.com --revoke
```

No default administrator or credential is created by migrations or seeders.

## Data model

- `support_activities` stores reusable definitions and active/inactive state.
- `daily_activities` stores one status per definition and calendar date.
- `activity_updates` is an append-only actor, status, remark, and timestamp timeline.
- `support_activity_availability_periods` and `personnel_availability_periods` record inclusive calendar-date availability periods and a provenance source.

The daily activity key is unique per activity and day. Database foreign keys retain update history if a user account is removed and prevent deleting a definition with historical records.

## Carry-forward

Automatic scheduling and the administrator-only manual action both call the same carry-forward service. For a target date, it copies only pending activity records from the prior date, preserving status and the responsible-assignee snapshot; it does not copy update history or claim an update author. A unique activity/date key and conflict-tolerant insert make the operation safe to retry without overwriting existing target records.

Laravel schedules `support:carry-forward` daily at 00:05 in the application timezone. Configure one Render Cron Job (or equivalent) to run `php artisan schedule:run` every minute. It must use the web service's production environment and database connection so Laravel can load configuration and connect to the same database. Set `APP_ENV=production`, `APP_KEY`, `APP_DEBUG=false`, `APP_URL`, and the database connection variables for the configured database. Keep Cron Job output and Laravel logs available; command exceptions are not swallowed. For a safe retry, invoke `php artisan support:carry-forward YYYY-MM-DD` for a date no later than today. No Render manifest is included because deployment configuration has not been established.

## Availability and report interpretation

Availability periods use inclusive `available_from` / `available_until` dates; a null end date means the period is ongoing. The migration's execution date is the historical cutoff. Current active activity definitions and existing personnel receive a cutoff snapshot; older availability is reconstructed only as one-day periods supported by recorded daily activities or authenticated updates. Source values distinguish tracked history, cutoff snapshots, and reconstructed records. The migration does not infer unavailable dates, fill historical gaps, or derive deactivation dates from a current status.

Not-reported activity-days count calendar dates within recorded activity-availability periods that have no submitted update. A carry-forward creates a daily activity record but not an update, so that date remains not reported until a user submits an update. Reports distinguish **Update author** (the authenticated person who submitted an update) from **Responsible assignee** (the person assigned to the daily record). Missing updates cannot be attributed to either person; the aggregate not-reported total is therefore shown only when neither personnel filter is selected. Filtered timeline rows are based on the selected author or assignee dimension, never the other.
