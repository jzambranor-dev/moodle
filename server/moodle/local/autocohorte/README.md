# local_autocohorte

Adds every newly created user to a site cohort (by `idnumber`) automatically.
Use it with the "Cohort sync" enrolment method in a course to auto-enrol users.

## Install
1. Unzip into `moodle/local/autocohorte` (the directory must be exactly `autocohorte`).
2. Visit **Site administration → Notifications** to complete the install.

## Configure
- Go to **Site administration → Plugins → Local plugins → Auto Cohorte (registro automático)**.
- Set the **Cohort idnumber** (default: `todos_usuarios`). Make sure the cohort exists in *Site administration → Users → Accounts → Cohorts* with that `ID de la cohorte`.

## How it works
- On `core\event\user_created`, the plugin reads the configured `idnumber`,
  finds that cohort and calls `cohort_add_member($cohortid, $userid)`.
- If the cohort does not exist, nothing happens (safe no-op).

## Notes
- Tested on Moodle 4.3/4.4/5.0.
- Pair it with **Cohort sync** in your course to auto-enrol everyone.
