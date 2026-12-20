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
 * SLBridge source file (download_course_kiosk.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
// Copyright (C) 2026 Nellie Deutsch.
// SPDX-License-Identifier: GPL-3.0-or-later.

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$stationid = required_param('stationid', PARAM_INT);

$course = get_course($courseid);

require_login($course);
require_sesskey();

$context = context_course::instance($courseid);

require_capability(
    'local/slbridge:manage',
    $context
);

$station = $DB->get_record(
    'local_slbridge_station',
    [
        'id' => $stationid,
        'courseid' => $courseid
    ],
    '*',
    MUST_EXIST
);

$location = \local_slbridge\world_location::parse(
    $station->slurl
);

if (!$location ||
    !\local_slbridge\course_worlds::allows(
        $courseid,
        $location['platform']
    )) {
    throw new invalid_parameter_exception(
        get_string('disabledworldlocation', 'local_slbridge')
    );
}

// Both supported platforms use the signed course kiosk protocol.
if (!in_array(
    $location['platform'],
    ['secondlife', 'opensim'],
    true
)) {
    throw new invalid_parameter_exception(
        get_string('unsupportedplatform', 'local_slbridge')
    );
}

$filename = __DIR__ .
    '/kiosk/slbridge_course_kiosk.lsl';

if (!is_readable($filename)) {
    throw new moodle_exception('filenotfound');
}

$script = file_get_contents($filename);

if ($script === false) {
    throw new moodle_exception('filenotfound');
}

$baseurl = rtrim($CFG->wwwroot, '/') .
    '/local/slbridge';

$courseurl = (new moodle_url(
    '/course/view.php',
    ['id' => $courseid]
))->out(false);

function local_slbridge_lsl_string(string $value): string {
    return str_replace(
        ["\\", '"', "\r", "\n"],
        ["\\\\", '\\"', '', ''],
        $value
    );
}

$script = str_replace(
    [
        'https://YOUR-MOODLE-SITE.example/local/slbridge',
        'https://YOUR-MOODLE-SITE.example/course/view.php?id=0'
    ],
    [
        local_slbridge_lsl_string($baseurl),
        local_slbridge_lsl_string($courseurl)
    ],
    $script
);

$downloadname = 'slbridge_' .
    $location['platform'] . '_course_' .
    $courseid . '_station_' . $stationid . '.lsl';

\core\session\manager::write_close();

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');

header(
    'Content-Disposition: attachment; filename="' .
    $downloadname . '"'
);

echo $script;
exit;
