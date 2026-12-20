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
$PAGE->set_cacheable(false);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(\get_string('objectregistrationtitle', 'local_slbridge'));
$PAGE->set_heading(format_string($course->fullname));


$confirmid = optional_param('confirmid', 0, PARAM_INT);

if ($confirmid) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        throw new \moodle_exception('invalidrequest');
    }
    require_sesskey();

    \local_slbridge\pairing_requests::confirm(
        $confirmid,
        $stationid
    );

    redirect($url);
}


$provisionedsecret = null;
$prepareobjectid = 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $prepareobjectid = optional_param(
        'prepareobjectid', 0, PARAM_INT
    );

    if ($prepareobjectid) {
        require_sesskey();
    }
}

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

    $prepareobjectid = $objectid;
    unset($provisionedsecret);
    $provisionedsecret = null;
}

$code = null;

if (optional_param('generate', 0, PARAM_BOOL)) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        throw new \moodle_exception('invalidrequest');
    }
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

$activeobjects = $DB->get_records(
    'local_slbridge_object',
    [
        'stationid' => $stationid,
        'status' => 'active',
        'enabled' => 1,
    ]
);

$configuredobjects = [];

foreach ($objects as $object) {
    if (!empty($object->credentialenc)) {
        $configuredobjects[] = $object;
    }
}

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

$PAGE->requires->js_call_amd(
    'local_slbridge/clipboard',
    'init'
);



$updateobjectid = 0;
$updatedscript = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $updateobjectid = optional_param(
        'updateobjectid',
        0,
        PARAM_INT
    );
}

if ($updateobjectid) {
    require_sesskey();

    require_capability(
        'local/slbridge:manage',
        $context
    );

    $updateobject = $DB->get_record(
        'local_slbridge_object',
        [
            'id' => $updateobjectid,
            'stationid' => $stationid,
            'status' => 'active',
            'enabled' => 1,
        ],
        '*',
        MUST_EXIST
    );

    if (empty($updateobject->credentialenc)) {
        throw new moodle_exception(
            'updatecredentialmissing',
            'local_slbridge'
        );
    }

    $updatesecret =
        \local_slbridge\credential_crypto::decrypt(
            $updateobject->credentialenc,
            \local_slbridge\credential_key::get()
        );

    if (!is_string($updatesecret) ||
        !preg_match('/^[a-f0-9]{64}$/D', $updatesecret)) {
        throw new moodle_exception(
            'updatecredentialmissing',
            'local_slbridge'
        );
    }

    $updatedscript = file_get_contents(
        __DIR__ . '/kiosk/slbridge_course_kiosk.lsl'
    );

    $updatedscript = str_replace(
        [
            'https://YOUR-MOODLE-SITE.example/local/slbridge',
            'https://YOUR-MOODLE-SITE.example/course/view.php?id=0',
            'string OBJECT_SECRET = "PASTE_OBJECT_CREDENTIAL_HERE";',
        ],
        [
            $CFG->wwwroot . '/local/slbridge',
            $CFG->wwwroot . '/course/view.php?id=' . $courseid,
            'string OBJECT_SECRET = "' . $updatesecret . '";',
        ],
        $updatedscript
    );

    unset($updatesecret);
}

echo $OUTPUT->header();

require_once(__DIR__ . '/clipboard.php');

$copyscript = file_get_contents(
    __DIR__ . '/kiosk/slbridge_course_kiosk.lsl'
);

if ($copyscript === false) {
    throw new \RuntimeException(
        get_string('kiosktemplateunavailable', 'local_slbridge')
    );
}

$copyscript = str_replace(
    [
        'https://YOUR-MOODLE-SITE.example/local/slbridge',
        'https://YOUR-MOODLE-SITE.example/course/view.php?id=0',
    ],
    [
        $CFG->wwwroot . '/local/slbridge',
        $CFG->wwwroot . '/course/view.php?id=' . (int)$courseid,
    ],
    $copyscript
);

if (!empty($activeobjects)) {
    echo $OUTPUT->notification(
        get_string('kioskactiveconfirmed', 'local_slbridge'),
        'success'
    );
}

echo $OUTPUT->render_from_template(
    'local_slbridge/object_pair',
    $data
);

if (!empty($configuredobjects)) {
    echo $OUTPUT->heading(
        get_string('kioskreadytoactivate', 'local_slbridge'),
        3
    );

    echo $OUTPUT->notification(
        get_string('kioskcredentialready', 'local_slbridge'),
        'success'
    );

    foreach ($configuredobjects as $object) {
        echo html_writer::tag(
            'p',
            s($object->objectuuid)
        );

        echo html_writer::start_tag('form', [
            'method' => 'post',
            'action' => $url->out(false),
            'class' => 'mb-3',
        ]);

        echo html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'sesskey',
            'value' => sesskey(),
        ]);

        echo html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'prepareobjectid',
            'value' => $object->id,
        ]);

        echo html_writer::tag(
            'button',
            get_string('prepareconfiguredkiosk', 'local_slbridge'),
            ['type' => 'submit', 'class' => 'btn btn-primary']
        );

        echo html_writer::end_tag('form');

        if ($prepareobjectid !== (int)$object->id) {
            continue;
        }

        $secret = \local_slbridge\credential_crypto::decrypt(
            $object->credentialenc,
            \local_slbridge\credential_key::get()
        );

        if (!preg_match('/^[a-f0-9]{64}$/D', $secret)) {
            throw new \RuntimeException(
                get_string('invalidstoredcredential', 'local_slbridge')
            );
        }

        $configuredscript = str_replace(
            'string OBJECT_SECRET = "PASTE_OBJECT_CREDENTIAL_HERE";',
            'string OBJECT_SECRET = "' . $secret . '";',
            $copyscript,
            $replacements
        );

        if ($replacements !== 1) {
            throw new \RuntimeException(
                get_string('credentialplaceholdermissing', 'local_slbridge')
            );
        }

        echo local_slbridge_clipboard(
            'slbridge-configured-kiosk-' . $object->id,
            $configuredscript,
            get_string('copyconfiguredkiosk', 'local_slbridge'),
            true
        );

        unset($secret, $configuredscript);
    }

    echo html_writer::tag(
        'p',
        get_string('kioskactivationinstructions', 'local_slbridge')
    );

    echo html_writer::tag(
        'p',
        get_string('kioskcredentialprivate', 'local_slbridge')
    );

    echo html_writer::link(
        $url,
        get_string('checkkioskactivation', 'local_slbridge'),
        ['class' => 'btn btn-primary mb-3']
    );

}

// Keep the generic script available for additional registrations.
if (empty($configuredobjects) || $prepareobjectid === 0) {
    if ($copyscript !== '') {
        echo $OUTPUT->heading(
            get_string('copycoursekioskscript', 'local_slbridge'),
            3
        );

        echo html_writer::tag(
            'p',
            get_string('coursekioskcopyhelp', 'local_slbridge')
        );

        echo local_slbridge_clipboard(
            'slbridge-course-kiosk-script',
            $copyscript,
            get_string('copycoursekioskscript', 'local_slbridge'),
            true
        );
    }
}

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/slbridge/stations.php', [
            'courseid' => $courseid,
        ]),
        get_string('returnlearningstations', 'local_slbridge'),
        ['class' => 'btn btn-secondary']
    ),
    'mt-3 mb-3'
);


if (!empty($activeobjects)) {
    echo $OUTPUT->heading(
        get_string('updateactivekiosk', 'local_slbridge'),
        3
    );

    echo html_writer::tag(
        'p',
        get_string('updateactivekioskhelp', 'local_slbridge')
    );

    foreach ($activeobjects as $activeobject) {
        echo html_writer::start_div('card mb-3');
        echo html_writer::start_div('card-body');

        echo html_writer::tag(
            'p',
            s($activeobject->objectuuid)
        );

        echo html_writer::start_tag(
            'form',
            [
                'method' => 'post',
                'action' => (new moodle_url(
                    '/local/slbridge/object_pair.php',
                    [
                        'courseid' => $courseid,
                        'stationid' => $stationid,
                    ]
                ))->out(false),
            ]
        );

        echo html_writer::empty_tag(
            'input',
            [
                'type' => 'hidden',
                'name' => 'sesskey',
                'value' => sesskey(),
            ]
        );

        echo html_writer::empty_tag(
            'input',
            [
                'type' => 'hidden',
                'name' => 'updateobjectid',
                'value' => $activeobject->id,
            ]
        );

        echo html_writer::tag(
            'button',
            get_string('prepareupdatedkiosk', 'local_slbridge'),
            [
                'type' => 'submit',
                'class' => 'btn btn-primary',
            ]
        );

        echo html_writer::end_tag('form');

        if ($updateobjectid === (int)$activeobject->id &&
            $updatedscript !== '') {

            echo $OUTPUT->notification(
                get_string('updatedkioskready', 'local_slbridge'),
                'success'
            );

            echo local_slbridge_clipboard(
                'slbridge-update-kiosk-' . $activeobject->id,
                $updatedscript,
                get_string('copyupdatedkiosk', 'local_slbridge'),
                true
            );

            echo html_writer::tag(
                'p',
                get_string('updatedkioskprivate', 'local_slbridge')
            );
        }

        echo html_writer::end_div();
        echo html_writer::end_div();
    }
}

unset($updatedscript);

echo html_writer::link(
    new moodle_url(
        '/local/slbridge/dashboard.php',
        ['courseid' => $courseid]
    ),
    get_string('teacherdashboard', 'local_slbridge'),
    ['class' => 'btn btn-secondary mt-3']
);

echo $OUTPUT->footer();
