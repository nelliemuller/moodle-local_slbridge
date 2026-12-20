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
 * SLBridge source file (classes/platform.php).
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

final class platform {

    public const SECOND_LIFE = 'secondlife';
    public const OPENSIM = 'opensim';

    public static function normalize(
        string $platform,
        string $grid
    ): array {
        $platform = strtolower(trim($platform));
        $grid = strtolower(trim($grid));

        if ($platform === self::SECOND_LIFE) {
            if ($grid !== '' && $grid !== 'agni') {
                throw new \invalid_parameter_exception(
                    get_string('invalidsecondlifegrid', 'local_slbridge')
                );
            }

            return [self::SECOND_LIFE, 'agni'];
        }

        if ($platform === self::OPENSIM) {
            if ($grid === '' ||
                strlen($grid) > 255 ||
                !preg_match(
                    '/^[a-z0-9][a-z0-9.:-]*$/',
                    $grid
                )) {
                throw new \invalid_parameter_exception(
                    get_string('invalidopensimgrid', 'local_slbridge')
                );
            }

            return [self::OPENSIM, $grid];
        }

        throw new \invalid_parameter_exception(
            get_string('unsupportedplatform', 'local_slbridge')
        );
    }
}
