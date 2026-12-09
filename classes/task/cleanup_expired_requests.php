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
 * SLBridge source file (classes/task/cleanup_expired_requests.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */



namespace local_slbridge\task;

defined("MOODLE_INTERNAL") || die();

/**
 * Removes expired temporary linking and pairing requests.
 *
 * @package local_slbridge
 * @copyright 2026 Nellie Deutsch
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cleanup_expired_requests extends \core\task\scheduled_task {

    /**
     * Returns the scheduled task name.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string(
            "taskcleanupexpiredrequests",
            "local_slbridge"
        );
    }

    /**
     * Removes expired temporary requests.
     *
     * @return void
     */
    public function execute(): void {
        global $DB;

        $cutoff = time() - DAYSECS;

        $DB->delete_records_select(
            "local_slbridge_chal",
            "expiresat < :cutoff",
            ["cutoff" => $cutoff]
        );

        $DB->delete_records_select(
            "local_slbridge_pairing",
            "expiresat < :cutoff",
            ["cutoff" => $cutoff]
        );
    }
}
