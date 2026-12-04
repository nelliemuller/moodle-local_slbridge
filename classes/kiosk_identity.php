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
 * SLBridge source file (classes/kiosk_identity.php).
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


final class kiosk_identity {

    public static function registered_object(
        string $objectuuid
    ): ?\stdClass {
        global $DB;

        $objectuuid = strtolower(trim($objectuuid));

        if (!preg_match(
            '/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/',
            $objectuuid
        )) {
            return null;
        }

        $objects = $DB->get_records(
            'local_slbridge_object',
            [
                'objectuuid' => $objectuuid,
                'enabled' => 1,
                'status' => 'active'
            ],
            'id ASC',
            '*',
            0,
            2
        );

        if (count($objects) !== 1) {
            return null;
        }

        $object = reset($objects);

        if ($object->platform === 'legacy') {
            return null;
        }

        try {
            [$platform, $grid] =
                \local_slbridge\platform::normalize(
                    $object->platform,
                    $object->grid
                );
        } catch (\invalid_parameter_exception $e) {
            return null;
        }

        $object->platform = $platform;
        $object->grid = $grid;

        return $object;
    }
}
