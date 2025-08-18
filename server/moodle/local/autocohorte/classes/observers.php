<?php
namespace local_autocohorte;

defined('MOODLE_INTERNAL') || die();

class observers {
    /**
     * When a user account is created, add it to the configured cohort (by idnumber).
     * @param \core\event\user_created $event
     * @return void
     */
    public static function user_created(\core\event\user_created $event): void {
        global $DB;
        // Get the idnumber of the cohort to use from plugin settings; default 'todos_usuarios'.
        $idnumber = get_config('local_autocohorte', 'idnumber') ?: 'todos_usuarios';

        if (empty($idnumber)) {
            return;
        }

        // Find cohort by idnumber.
        $cohortid = $DB->get_field('cohort', 'id', ['idnumber' => $idnumber], IGNORE_MISSING);

        if (!$cohortid) {
            // Nothing to do if the cohort doesn't exist.
            return;
        }

        $userid = $event->objectid ?? 0;
        if (!$userid) {
            return;
        }

        require_once($GLOBALS['CFG']->dirroot . '/cohort/lib.php');
        // Avoid duplicates.
        if (!$DB->record_exists('cohort_members', ['cohortid' => $cohortid, 'userid' => $userid])) {
            cohort_add_member($cohortid, $userid);
        }
    }
}
