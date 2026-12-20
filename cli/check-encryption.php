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
 * SLBridge source file (cli/check-encryption.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


define('CLI_SCRIPT', true);

require_once(__DIR__ . '/../../../config.php');

try {
    if (!extension_loaded('sodium')) {
        throw new RuntimeException(get_string('clisodiumunavailable', 'local_slbridge'));
    }

    $key = \local_slbridge\credential_key::get();

    if (strlen($key) !== SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
        throw new RuntimeException(get_string('clikeylengthinvalid', 'local_slbridge'));
    }

    echo get_string('clisodiumpass', 'local_slbridge') . PHP_EOL;
    echo get_string('clikeyconfigured', 'local_slbridge') . PHP_EOL;
    echo get_string('clikeyvalid', 'local_slbridge') . PHP_EOL;
    echo get_string('clikeynotdisplayed', 'local_slbridge') . PHP_EOL;

} catch (Throwable $e) {
    fwrite(STDERR, "FAIL: " . $e->getMessage() . "\n");
    exit(1);
}
