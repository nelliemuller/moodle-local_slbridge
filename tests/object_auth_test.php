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
 * SLBridge source file (tests/object_auth_test.php).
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
 * Authentication regression tests.
 *
 * @covers \local_slbridge\object_auth
 */
final class object_auth_test extends \basic_testcase {

    public function test_signature_validation(): void {
        $secret = 'temporary-test-secret';
        $timestamp = '1795478400';
        $nonce = str_repeat('a', 32);
        $uuid = '12345678-1234-1234-1234-123456789abc';
        $body = 'action=activate';

        $signature = \local_slbridge\object_auth::sign(
            $secret, $timestamp, $nonce, $uuid, $body
        );

        $this->assertTrue(
            \local_slbridge\object_auth::verify(
                $secret, $timestamp, $nonce,
                $uuid, $body, $signature
            )
        );

        $invalid = [
            ['wrong-secret', $timestamp, $nonce, $uuid, $body],
            [$secret, '1795478401', $nonce, $uuid, $body],
            [$secret, $timestamp, str_repeat('b', 32), $uuid, $body],
            [$secret, $timestamp, $nonce, '87654321-4321-4321-4321-cba987654321', $body],
            [$secret, $timestamp, $nonce, $uuid, 'action=visit'],
        ];

        foreach ($invalid as $args) {
            $args[] = $signature;
            $this->assertFalse(
                \local_slbridge\object_auth::verify(...$args)
            );
        }
    }

    public function test_timestamp_window(): void {
        $now = 1795478400;

        foreach ([-300, 0, 300] as $offset) {
            $this->assertTrue(
                \local_slbridge\object_auth::valid_timestamp(
                    (string)($now + $offset), $now
                )
            );
        }

        foreach ([-301, 301] as $offset) {
            $this->assertFalse(
                \local_slbridge\object_auth::valid_timestamp(
                    (string)($now + $offset), $now
                )
            );
        }

        $this->assertFalse(
            \local_slbridge\object_auth::valid_timestamp(
                'invalid', $now
            )
        );
    }
}
