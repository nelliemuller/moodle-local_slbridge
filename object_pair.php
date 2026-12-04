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
 * SLBridge source file (object_pair.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
//
// Copyright (C) 2026 Nellie Deutsch
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program. If not, see <https://www.gnu.org/licenses/>.
//

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

// SLBRIDGE_SECURE_PROVISIONING_V1
if (!is_https()) {
    throw new \moodle_exception(
        'objectpair_httpsrequired', 'local_slbridge'
    );
}

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');


$courseid = required_param('courseid', PARAM_INT);
$stationid = required_param('stationid', PARAM_INT);

$course = get_course($courseid);
require_login($course);

$context = context_course::instance($courseid);
require_capability('local/slbridge:manage', $context);

$station = $DB->get_record(
    'local_slbridge_station',
    ['id' => $stationid, 'courseid' => $courseid],
    '*',
    MUST_EXIST
);

$url = new moodle_url('/local/slbridge/object_pair.php', [
    'courseid' => $courseid,
    'stationid' => $stationid
]);

$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(\get_string('objectregistrationtitle', 'local_slbridge'));
$PAGE->set_heading(format_string($course->fullname));


$confirmid = optional_param('confirmid', 0, PARAM_INT);

if ($confirmid) {
    require_sesskey();

    \local_slbridge\pairing_requests::confirm(
        $confirmid,
        $stationid
    );

    redirect($url);
}


$provisionedsecret = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    optional_param('provisionid', 0, PARAM_INT)) {
    require_sesskey();

    $objectid = required_param('provisionid', PARAM_INT);

    $DB->get_record(
        'local_slbridge_object',
        ['id' => $objectid, 'stationid' => $stationid],
        'id',
        MUST_EXIST
    );

    $provisionedsecret =
        \local_slbridge\credential_service::provision($objectid);
}

$code = null;

if (optional_param('generate', 0, PARAM_BOOL)) {
    require_sesskey();
    $platform = required_param('platform', PARAM_ALPHA);
    $grid = optional_param('grid', '', PARAM_RAW_TRIMMED);

    if ($platform === 'secondlife') {
        $grid = 'agni';
    }

    $code = \local_slbridge\pairing_requests::create(
        $stationid,
        $platform,
        $grid
    );
}

$location = \local_slbridge\world_location::parse($station->slurl);
if (!$location) {
    throw new \invalid_parameter_exception(
        get_string('objectpair_invalidlocation', 'local_slbridge')
    );
}

$isopensim = $location['platform'] === 'opensim';
$worldname = get_string($isopensim ? 'worldopensim' : 'worldsecondlife', 'local_slbridge');

$pending = $DB->get_records_select(
    'local_slbridge_pairing',
    'stationid = :stationid AND usedat = 0 AND expiresat >= :now AND objectuuid <> :empty',
    ['stationid' => $stationid, 'now' => time(), 'empty' => ''],
    'timecreated DESC'
);
$objects = $DB->get_records('local_slbridge_object', [
    'stationid' => $stationid,
    'status' => 'pending',
    'enabled' => 0,
]);
$downloadurl = new moodle_url('/local/slbridge/download_course_kiosk.php', [
    'courseid' => $courseid,
    'stationid' => $stationid,
    'sesskey' => sesskey(),
]);

$data = [
    'heading' => get_string('objectpair_heading', 'local_slbridge', format_string($station->name)),
    'pairingmessage' => $code === null ? '' : get_string('objectpair_code', 'local_slbridge', $code),
    'credentialmessage' => $provisionedsecret === null ? ''
        : get_string('objectpair_secret', 'local_slbridge', $provisionedsecret),
    'actionurl' => $url->out(false),
    'sesskey' => sesskey(),
    'platform' => $location['platform'],
    'worldname' => $worldname,
    'grid' => $location['grid'],
    'region' => $location['region'],
    'haspending' => !empty($pending),
    'pending' => array_values(array_map(static fn($request) => [
        'id' => (int)$request->id,
        'uuid' => $request->objectuuid,
    ], $pending)),
    'hasobjects' => !empty($objects),
    'objects' => array_values(array_map(static fn($object) => [
        'id' => (int)$object->id,
        'uuid' => $object->objectuuid,
        'needscredential' => empty($object->credentialenc),
    ], $objects)),
    'downloadurl' => $downloadurl->out(false),
    'downloadlabel' => get_string('downloadworldkiosk', 'local_slbridge', $worldname),
    'instructions' => get_string('kiosksetupinstructions', 'local_slbridge', $worldname),
    'opensim' => $isopensim,
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_slbridge/object_pair', $data);
echo $OUTPUT->footer();
