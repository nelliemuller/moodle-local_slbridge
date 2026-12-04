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
 * SLBridge source file (classes/observer.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
// Copyright (C) 2026 Nellie Deutsch.
// SPDX-License-Identifier: GPL-3.0-or-later.

namespace local_slbridge;

defined('MOODLE_INTERNAL') || die();

/**
 * Handles Moodle course lifecycle events.
 */
final class observer {

    /**
     * Remove SLBridge records belonging to a deleted course.
     *
     * @param \core\event\course_deleted $event
     */
    public static function course_deleted(
        \core\event\course_deleted $event
    ): void {
        global $DB;

        $courseid = (int)$event->objectid;

        if ($courseid <= 0 || $courseid === SITEID) {
            return;
        }

        $transaction = $DB->start_delegated_transaction();

        $DB->delete_records_select(
            'local_slbridge_pairing',
            "stationid IN (SELECT id FROM {local_slbridge_station} WHERE courseid = :courseid)",
            ['courseid' => $courseid]
        );
        $DB->delete_records_select(
            'local_slbridge_object',
            "stationid IN (SELECT id FROM {local_slbridge_station} WHERE courseid = :courseid)",
            ['courseid' => $courseid]
        );

        $DB->delete_records(
            'local_slbridge_visit',
            ['courseid' => $courseid]
        );

        $DB->delete_records(
            'local_slbridge_station',
            ['courseid' => $courseid]
        );

        $DB->delete_records_select(
            'local_slbridge_attend',
            "sessionid IN (SELECT id FROM {local_slbridge_session} WHERE courseid = :courseid)",
            ['courseid' => $courseid]
        );

        $DB->delete_records(
            'local_slbridge_session',
            ['courseid' => $courseid]
        );

        unset_config(
            'courseworlds_' . $courseid,
            'local_slbridge'
        );

        $transaction->allow_commit();
    }
}
