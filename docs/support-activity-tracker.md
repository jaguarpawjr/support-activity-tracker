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

The daily activity key is unique per activity and day. Database foreign keys retain update history if a user account is removed and prevent deleting a definition with historical records.
