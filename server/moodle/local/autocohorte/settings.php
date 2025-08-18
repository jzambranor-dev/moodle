<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_autocohorte', get_string('pluginname', 'local_autocohorte'));

    $settings->add(new admin_setting_configtext(
        'local_autocohorte/idnumber',
        get_string('idnumber', 'local_autocohorte'),
        get_string('idnumber_desc', 'local_autocohorte'),
        'todos_usuarios', PARAM_RAW_TRIMMED
    ));

    $ADMIN->add('localplugins', $settings);
}
