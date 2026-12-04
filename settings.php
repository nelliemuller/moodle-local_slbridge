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
    $settings = new admin_settingpage('local_slbridge', 'SLBridge (Simulator Learning Bridge)');

    $endpoint = $CFG->wwwroot . '/local/slbridge/api.php';

    $guide = $OUTPUT->render_from_template('local_slbridge/getting_started', []);

    // Use Moodle's native settings columns.


    // Kiosk Setup Wizard for the public SLBridge plugin.
    // The kiosk script is prepared only after administrator interaction.







    $guide .= $OUTPUT->render_from_template('local_slbridge/kiosk_wizard', []);

    $slbridgetemplate = file_get_contents(
        __DIR__ . '/kiosk/slbridge_kiosk.lsl'
    );

    $slbridgeconfig = [
        'strings' => [
            'wizardmsg_selectcourse' => get_string('wizardmsg_selectcourse', 'local_slbridge'),
            'wizardmsg_loadcontent' => get_string('wizardmsg_loadcontent', 'local_slbridge'),
            'wizardmsg_nocompletionitems' => get_string('wizardmsg_nocompletionitems', 'local_slbridge'),
            'wizardmsg_completionerror' => get_string('wizardmsg_completionerror', 'local_slbridge'),
            'wizardmsg_selectitems' => get_string('wizardmsg_selectitems', 'local_slbridge'),
            'wizardmsg_selectall' => get_string('wizardmsg_selectall', 'local_slbridge'),
            'wizardmsg_clearselection' => get_string('wizardmsg_clearselection', 'local_slbridge'),
            'wizardmsg_noitems' => get_string('wizardmsg_noitems', 'local_slbridge'),
            'wizardmsg_noeligibleitems' => get_string('wizardmsg_noeligibleitems', 'local_slbridge'),
            'wizardmsg_loadingitems' => get_string('wizardmsg_loadingitems', 'local_slbridge'),
            'wizardmsg_attendanceerror' => get_string('wizardmsg_attendanceerror', 'local_slbridge'),
            'wizardmsg_activitieserror' => get_string('wizardmsg_activitieserror', 'local_slbridge'),
            'wizardmsg_courseerror' => get_string('wizardmsg_courseerror', 'local_slbridge'),
            'wizardmsg_loadsessions' => get_string('wizardmsg_loadsessions', 'local_slbridge'),
            'wizardmsg_linkonly' => get_string('wizardmsg_linkonly', 'local_slbridge'),
            'wizardmsg_nosessions' => get_string('wizardmsg_nosessions', 'local_slbridge'),
            'wizardmsg_sessionerror' => get_string('wizardmsg_sessionerror', 'local_slbridge'),
            'wizardmsg_invalidsession' => get_string('wizardmsg_invalidsession', 'local_slbridge'),
            'wizardmsg_copyfallback' => get_string('wizardmsg_copyfallback', 'local_slbridge'),
            'wizardmsg_configchanged' => get_string('wizardmsg_configchanged', 'local_slbridge'),
        ],
        'template' => $slbridgetemplate,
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
        'API Endpoint URL',
        html_writer::tag('code', s($endpoint))
    ));

    $settings->add(new \local_slbridge\admin\kiosk_secret_setting(
        'local_slbridge/apikey',
        'API Key',
        'Generate, view, copy, or replace the secure kiosk API key.',
        ''
    ));

    $settings->add(new admin_setting_configtext(
        'local_slbridge/objectuuid',
        'Authorized kiosk object UUID',
        'Enter the UUID of the trusted Second Life kiosk object.',
        ''
    ));


    $settings->add(new admin_setting_configselect(
        'local_slbridge/kioskplatform',
        'Authorized kiosk platform',
        'Select the virtual world containing the authorized kiosk object.',
        'secondlife',
        [
            'secondlife' => 'Second Life',
            'opensim' => 'OpenSimulator'
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'local_slbridge/kioskgrid',
        'Authorized kiosk grid',
        'For Second Life use agni. For OpenSimulator enter the grid hostname and optional port, for example grid.example.org:8002.',
        'agni',
        PARAM_TEXT
    ));

    $PAGE->requires->css(new moodle_url('/local/slbridge/admin_guide.css'));

    $ADMIN->add('localplugins', $settings);
}
