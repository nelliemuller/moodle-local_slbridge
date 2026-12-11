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
 * SLBridge source file (settings.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
// Copyright (C) 2026 Nellie Deutsch.
// SPDX-License-Identifier: GPL-3.0-or-later.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_slbridge', get_string('settingsheading', 'local_slbridge'));

    $endpoint = $CFG->wwwroot . '/local/slbridge/api.php';

    $guide = $OUTPUT->render_from_template('local_slbridge/getting_started', []);

    // Use Moodle's native settings columns.


    // Kiosk Setup Wizard for the public SLBridge plugin.
    // The kiosk script is prepared only after administrator interaction.







    $guide .= $OUTPUT->render_from_template('local_slbridge/kiosk_wizard', []);

    $slbridgetemplate = file_get_contents(
        __DIR__ . '/kiosk/slbridge_kiosk.lsl'
    );

    $guide .= html_writer::tag(
        "div",
        "",
        [
            "id" => "slbridge-kiosk-script-template",
            "hidden" => "hidden",
            "data-template" => $slbridgetemplate,
        ]
    );

    $slbridgeconfig = [
        'savedplatform' => get_config('local_slbridge', 'kioskplatform') ?: 'secondlife',
        'endpoint' => $CFG->wwwroot . '/local/slbridge/api.php',
    ];

    $PAGE->requires->js_call_amd('local_slbridge/kiosk_wizard', 'init', [$slbridgeconfig]);

    $settings->add(new admin_setting_description(
        'local_slbridge/gettingstarted',
        '',
        $guide
    ));

    $settings->add(new admin_setting_description(
        'local_slbridge/apiendpoint',
        get_string('settingsapiendpoint', 'local_slbridge'),
        html_writer::tag('code', s($endpoint))
    ));

    $settings->add(new \local_slbridge\admin\kiosk_secret_setting(
        'local_slbridge/apikey',
        get_string('settingsapikey', 'local_slbridge'),
        get_string('settingsapikeydesc', 'local_slbridge'),
        ''
    ));

    $settings->add(new admin_setting_configtext(
        'local_slbridge/objectuuid',
        get_string('settingsobjectuuid', 'local_slbridge'),
        get_string('settingsobjectuuiddesc', 'local_slbridge'),
        ''
    ));


    $settings->add(new admin_setting_configselect(
        'local_slbridge/kioskplatform',
        get_string('settingskioskplatform', 'local_slbridge'),
        get_string('settingskioskplatformdesc', 'local_slbridge'),
        'secondlife',
        [
            'secondlife' => get_string('wizard_second_life', 'local_slbridge'),
            'opensim' => get_string('wizard_opensimulator', 'local_slbridge')
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'local_slbridge/kioskgrid',
        get_string('settingskioskgrid', 'local_slbridge'),
        get_string('settingskioskgriddesc', 'local_slbridge'),
        'agni',
        PARAM_TEXT
    ));

    if (!$PAGE->requires->is_head_done()) {
        $PAGE->requires->css(new moodle_url('/local/slbridge/admin_guide.css'));
    }

    $ADMIN->add('localplugins', $settings);
}
