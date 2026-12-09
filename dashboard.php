<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <http://www.gnu.org/licenses/>.

/**
 * SLBridge source file (dashboard.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */



require_once(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$course = get_course($courseid);

require_login($course);

$context = context_course::instance($courseid);

require_capability('local/slbridge:manage', $context);

$url = new moodle_url(
    '/local/slbridge/dashboard.php',
    ['courseid' => $courseid]
);

$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(
    get_string('teacherdashboard', 'local_slbridge')
);
$PAGE->set_heading(format_string($course->fullname));

$stations = $DB->get_records(
    'local_slbridge_station',
    ['courseid' => $courseid],
    'name ASC'
);

$active = 0;
$pending = 0;

foreach ($stations as $station) {
    $active += $DB->count_records(
        'local_slbridge_object',
        [
            'stationid' => $station->id,
            'status' => 'active',
            'enabled' => 1,
        ]
    );

    $pending += $DB->count_records(
        'local_slbridge_object',
        [
            'stationid' => $station->id,
            'status' => 'pending',
        ]
    );
}

echo $OUTPUT->header();

echo $OUTPUT->heading(
    get_string('teacherdashboard', 'local_slbridge')
);

echo html_writer::tag(
    'p',
    get_string('teacherdashboardintro', 'local_slbridge')
);

$metrics = [
    'dashboardstationcount' => count($stations),
    'dashboardactivecount' => $active,
    'dashboardpendingcount' => $pending,
];

echo html_writer::start_div('row mb-4');

foreach ($metrics as $label => $value) {
    echo html_writer::start_div('col-md-4 mb-3');
    echo html_writer::start_div('card h-100');
    echo html_writer::start_div('card-body');

    echo html_writer::tag(
        'h3',
        (string)$value,
        ['class' => 'display-6']
    );

    echo html_writer::tag(
        'p',
        get_string($label, 'local_slbridge')
    );

    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
}

echo html_writer::end_div();

$items = [
    [
        'dashboardstations',
        'dashboardstationshelp',
        '/local/slbridge/stations.php',
    ],
    [
        'dashboardaddstation',
        'dashboardaddstationhelp',
        '/local/slbridge/station_edit.php',
    ],
    [
        'dashboardworldsettings',
        'dashboardworldsettingshelp',
        '/local/slbridge/course_settings.php',
    ],
    [
        'dashboardattendance',
        'dashboardattendancehelp',
        '/local/slbridge/sessions.php',
    ],
    [
        'dashboardtestavatar',
        'dashboardtestavatarhelp',
        '/local/slbridge/link.php',
    ],
];

echo html_writer::start_div('row');

foreach ($items as [$title, $description, $path]) {
    $target = new moodle_url(
        $path,
        ['courseid' => $courseid]
    );

    echo html_writer::start_div('col-md-6 mb-3');
    echo html_writer::start_div('card h-100');
    echo html_writer::start_div('card-body');

    echo html_writer::tag(
        'h3',
        get_string($title, 'local_slbridge'),
        ['class' => 'h5']
    );

    echo html_writer::tag(
        'p',
        get_string($description, 'local_slbridge')
    );

    echo html_writer::link(
        $target,
        get_string($title, 'local_slbridge'),
        ['class' => 'btn btn-primary']
    );

    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
}

echo html_writer::end_div();

echo $OUTPUT->heading(
    get_string('dashboardkiosks', 'local_slbridge'),
    3
);

if (!$stations) {
    echo $OUTPUT->notification(
        get_string('nostations', 'local_slbridge'),
        'info'
    );
}

foreach ($stations as $station) {
    $stationactive = $DB->count_records(
        'local_slbridge_object',
        [
            'stationid' => $station->id,
            'status' => 'active',
            'enabled' => 1,
        ]
    );

    $stationpending = $DB->count_records(
        'local_slbridge_object',
        [
            'stationid' => $station->id,
            'status' => 'pending',
        ]
    );

    echo html_writer::start_div('card mb-3');
    echo html_writer::start_div('card-body');

    echo html_writer::tag(
        'h4',
        format_string($station->name)
    );

    $status = !$station->enabled
        ? 'dashboardstationdisabled'
        : ($stationactive
            ? 'dashboardstationactive'
            : 'dashboardstationnotactive');

    echo $OUTPUT->notification(
        get_string($status, 'local_slbridge'),
        $station->enabled && $stationactive
            ? 'success'
            : 'info'
    );

    echo html_writer::tag(
        'p',
        get_string(
            'dashboardobjectsummary',
            'local_slbridge',
            (object)[
                'active' => $stationactive,
                'pending' => $stationpending,
            ]
        )
    );

    echo html_writer::link(
        new moodle_url(
            '/local/slbridge/object_pair.php',
            [
                'courseid' => $courseid,
                'stationid' => $station->id,
            ]
        ),
        get_string('dashboardmanagekiosk', 'local_slbridge'),
        ['class' => 'btn btn-primary']
    );

    echo html_writer::end_div();
    echo html_writer::end_div();
}

echo html_writer::link(
    new moodle_url(
        '/course/view.php',
        ['id' => $courseid]
    ),
    get_string('avatarlinkreturncourse', 'local_slbridge'),
    ['class' => 'btn btn-secondary mt-3']
);

echo $OUTPUT->footer();
