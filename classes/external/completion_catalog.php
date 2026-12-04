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
 * SLBridge source file (completion_catalog.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge completion-enabled course content catalog.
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

/** List visible course activities with completion tracking for the SLBridge wizard. */
final class completion_catalog extends external_api {
    /** Describe the service parameters. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
        ]);
    }

    /** Return the wizard data for the requested course. */
    public static function execute(int $courseid): array {
        global $DB;

        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        $courseid = $params['courseid'];
        $context = context_system::instance();
        self::validate_context($context);
        require_capability('moodle/site:config', $context);

        if ($courseid <= SITEID) {
            throw new invalid_parameter_exception(get_string('serviceinvalidcourse', 'local_slbridge'));
        }

        $course = get_course($courseid);
        $coursecontext = context_course::instance($courseid);

        $modinfo = get_fast_modinfo($course);
        $completion = new completion_info($course);

        $items = [];

        foreach ($modinfo->get_cms() as $cm) {
            if (empty($cm->completion)) {
                continue;
            }

            // Do not expose hidden course content through this catalog.
            if (!$cm->uservisible) {
                continue;
            }

            $mode = (int)$cm->completion;

            if ($mode === COMPLETION_TRACKING_MANUAL) {
                $description = get_string('servicemanualcompletion', 'local_slbridge');
            } else if ($mode === COMPLETION_TRACKING_AUTOMATIC) {
                $description = get_string('serviceautomaticcompletion', 'local_slbridge');
            } else {
                continue;
            }

            $items[] = [
                'cmid' => (int)$cm->id,
                'name' => format_string(
                    $cm->name,
                    true,
                    ['context' => context_module::instance($cm->id)]
                ),
                'module' => $cm->modname,
                'completionmode' => $mode,
                'description' => $description,
            ];
        }

        return [
            'ok' => true,
            'courseid' => $courseid,
            'completionenabled' => $completion->is_enabled(),
            'items' => array_values($items),
        ];
    }

    /** Describe the service response. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Request succeeded'),
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
            'completionenabled' => new external_value(PARAM_BOOL, 'Course completion tracking is enabled'),
            'items' => new external_multiple_structure(new external_single_structure([
                            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
                            'name' => new external_value(PARAM_RAW, 'Formatted activity name'),
                            'module' => new external_value(PARAM_PLUGIN, 'Module type'),
                            'completionmode' => new external_value(PARAM_INT, 'Completion mode'),
                            'description' => new external_value(PARAM_TEXT, 'Completion description'),
                        ]), 'Activities with completion tracking'),
        ]);
    }
}
