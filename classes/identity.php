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
 * SLBridge source file (classes/identity.php).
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


final class identity {

    public static function verified_link(
        string $platform,
        string $grid,
        string $avataruuid
    ): ?\stdClass {
        global $DB;

        [$platform, $grid] =
            \local_slbridge\platform::normalize(
                $platform,
                $grid
            );

        $avataruuid = strtolower(trim($avataruuid));

        if (!preg_match(
            '/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/',
            $avataruuid
        )) {
            return null;
        }

        $links = $DB->get_records(
            'local_slbridge_link',
            [
                'platform' => $platform,
                'grid' => $grid,
                'avataruuid' => $avataruuid,
                'revokedat' => 0
            ],
            'id ASC',
            '*',
            0,
            2
        );

        if (count($links) !== 1) {
            return null;
        }

        $link = reset($links);

        if (empty($link->verifiedat)) {
            return null;
        }

        return $link;
    }

    public static function verified_user(
        string $platform,
        string $grid,
        string $avataruuid
    ): ?int {
        $link = self::verified_link(
            $platform,
            $grid,
            $avataruuid
        );

        return $link ? (int)$link->userid : null;
    }
}
