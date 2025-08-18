<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname'   => '\\core\\event\\user_created',
        'callback'    => '\\local_autocohorte\\observers::user_created',
        'includefile' => '/local/autocohorte/classes/observers.php',
        'priority'    => 9999,
        'internal'    => false,
    ],
];
