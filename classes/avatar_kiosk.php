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
 * SLBridge source file (classes/avatar_kiosk.php).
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


final class avatar_kiosk {

    public static function registered(
        string $objectuuid,
        string $platform,
        string $grid
    ): ?\stdClass {
        global $DB;

        $objectuuid = strtolower(trim($objectuuid));

        if (!preg_match(
            '/^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/D',
            $objectuuid
        )) {
            return null;
        }

        try {
            [$platform, $grid] =
                \local_slbridge\platform::normalize(
                    $platform,
                    $grid
                );
        } catch (\invalid_parameter_exception $e) {
            return null;
        }

        $objects = $DB->get_records(
            'local_slbridge_object',
            [
                'objectuuid' => $objectuuid,
                'platform' => $platform,
                'grid' => $grid,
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

        if (empty($object->credentialenc)) {
            return null;
        }

        $station = $DB->get_record(
            'local_slbridge_station',
            [
                'id' => $object->stationid,
                'enabled' => 1
            ]
        );

        if (!$station) {
            return null;
        }

        $location = world_location::parse(
            $station->slurl
        );

        if (!$location ||
            $location['platform'] !== $platform ||
            $location['grid'] !== $grid) {
            return null;
        }


        if (!course_worlds::allows(
            (int)$station->courseid,
            $platform
        )) {
            return null;
        }

        return (object)[
            'objectid' => (int)$object->id,
            'objectuuid' => $objectuuid,
            'stationid' => (int)$station->id,
            'courseid' => (int)$station->courseid,
            'platform' => $platform,
            'grid' => $grid
        ];
    }

    public static function eligible(
        \stdClass $kiosk,
        int $userid
    ): bool {
        global $DB;

        if ($userid <= 0) {
            return false;
        }

        $user = $DB->get_record(
            'user',
            [
                'id' => $userid,
                'deleted' => 0,
                'suspended' => 0
            ],
            'id'
        );

        if (!$user) {
            return false;
        }

        $context = \context_course::instance(
            $kiosk->courseid
        );

        return is_enrolled(
            $context,
            $userid,
            '',
            true
        );
    }


    /**
     * Determine permissions for a verified avatar in its kiosk course.
     *
     * @param \stdClass $kiosk Registered course kiosk.
     * @param int $userid Verified Moodle user ID.
     * @return array Course-specific permissions.
     */
    public static function permissions(
        \stdClass $kiosk,
        int $userid
    ): array {
        $permissions = [
            'canmanage' => false,
            'canparticipate' => false,
        ];

        if (!self::eligible($kiosk, $userid)) {
            return $permissions;
        }

        $context = \context_course::instance(
            (int)$kiosk->courseid
        );

        $permissions['canmanage'] = has_capability(
            'local/slbridge:manage',
            $context,
            $userid
        );

        $permissions['canparticipate'] = has_capability(
            'local/slbridge:view',
            $context,
            $userid
        );

        return $permissions;
    }

    public static function legacy_matches(
        string $objectuuid,
        string $platform,
        string $grid
    ): bool {

        $registered = strtolower(
            trim((string)get_config(
                'local_slbridge',
                'objectuuid'
            ))
        );

        if ($registered === '' ||
            !hash_equals(
                $registered,
                strtolower(trim($objectuuid))
            )) {
            return false;
        }

        try {
            [$expectedplatform, $expectedgrid] =
                \local_slbridge\platform::normalize(
                    (string)(get_config(
                        'local_slbridge',
                        'kioskplatform'
                    ) ?: 'secondlife'),
                    (string)(get_config(
                        'local_slbridge',
                        'kioskgrid'
                    ) ?: 'agni')
                );

            [$platform, $grid] =
                \local_slbridge\platform::normalize(
                    $platform,
                    $grid
                );

        } catch (\invalid_parameter_exception $e) {
            return false;
        }

        return $platform === $expectedplatform &&
            $grid === $expectedgrid;
    }
}
