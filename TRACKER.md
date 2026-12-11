# Support Activity Tracker

The tracker is an authenticated applications-support workspace for operators and administrators.

## Operator provisioning

Public registration is disabled. Provision accounts only from a trusted server/terminal:

```bash
php artisan support:create-user
```

The command prompts for the operator name, email, and hidden password. It never accepts a password as a command-line argument. The terminal prompt also asks whether the account should be an administrator.

Administrator access can also be granted or revoked by email:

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

The existing `/activity-history` URL redirects to `/reports`.

## Update integrity

Activity updates are append-only. Daily status and responsibility are stored separately on the daily record. The responsible person is snapshotted from the reusable definition only when a daily record is first created. Every update submission uses a server-validated unique submission key to prevent duplicate timeline entries on retry or double submission.
