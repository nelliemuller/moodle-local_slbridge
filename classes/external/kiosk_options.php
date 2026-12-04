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
 * SLBridge source file (kiosk_options.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
// Copyright (C) 2026 Nellie Deutsch.
// SPDX-License-Identifier: GPL-3.0-or-later.

namespace local_slbridge\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use context_course;
use context_module;
use context_system;
use completion_info;
use invalid_parameter_exception;

/** List courses or course attendance sessions for the SLBridge wizard. */
final class kiosk_options extends external_api {
    /** Describe the service parameters. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID', VALUE_DEFAULT, 0),
        ]);
    }

    /** Return the wizard data for the requested course. */
    public static function execute(int $courseid = 0): array {
        global $DB;

        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        $courseid = $params['courseid'];
        $context = context_system::instance();
        self::validate_context($context);
        require_capability('moodle/site:config', $context);

        if ($courseid < 0) {
            throw new invalid_parameter_exception(get_string('serviceinvalidcourse', 'local_slbridge'));
        }

        if ($courseid === 0) {
            $sql = "SELECT c.id, c.fullname
                      FROM {course} c
                     WHERE c.id > 1
                  ORDER BY c.fullname, c.id";

            $courses = $DB->get_records_sql($sql);

            $result = [];

            foreach ($courses as $course) {
                $result[] = [
                    'id' => (int)$course->id,
                    'name' => format_string(
                        $course->fullname,
                        true,
                        ['context' => context_course::instance($course->id)]
                    ),
                ];
            }

            return ['ok' => true, 'courses' => $result];
        }

        if (!$DB->record_exists('course', ['id' => $courseid])) {
            throw new invalid_parameter_exception(get_string('servicecoursenotfound', 'local_slbridge'));
        }

        $sessions = $DB->get_records(
            'local_slbridge_session',
            ['courseid' => $courseid],
            'starts DESC, id DESC'
        );

        $result = [];

        foreach ($sessions as $session) {
            $start = userdate((int)$session->starts);
            $end = userdate((int)$session->ends);

            $result[] = [
                'id' => (int)$session->id,
                'label' => $start . ' – ' . $end,
                'active' => (
                    time() >= (int)$session->starts &&
                    time() <= (int)$session->ends
                ),
            ];
        }

        return ['ok' => true, 'sessions' => $result];
    }

    /** Describe the service response. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Request succeeded'),
            'courses' => new external_multiple_structure(new external_single_structure([
                            'id' => new external_value(PARAM_INT, 'Course ID'),
                            'name' => new external_value(PARAM_RAW, 'Formatted course name'),
                        ]), 'Courses', VALUE_OPTIONAL),
            'sessions' => new external_multiple_structure(new external_single_structure([
                            'id' => new external_value(PARAM_INT, 'Session ID'),
                            'label' => new external_value(PARAM_RAW, 'Formatted session label'),
                            'active' => new external_value(PARAM_BOOL, 'Session is active'),
                        ]), 'Sessions', VALUE_OPTIONAL),
        ]);
    }
}
