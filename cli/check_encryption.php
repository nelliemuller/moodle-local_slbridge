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
 * SLBridge source file (classes/credential_key.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */



define('CLI_SCRIPT', true);

$configpaths = [
    __DIR__ . '/../../../config.php',
    __DIR__ . '/../../../../config.php',
];

$configfound = false;

foreach ($configpaths as $configpath) {
    if (is_file($configpath)) {
        require_once($configpath);
        $configfound = true;
        break;
    }
}

if (!$configfound) {
    fwrite(STDERR, "Moodle configuration not found.\n");
    exit(1);
}

echo get_string('clichecktitle', 'local_slbridge') . PHP_EOL;

if (!extension_loaded('sodium')) {
    fwrite(STDERR, get_string('cliphpsodiumunavailable', 'local_slbridge') . PHP_EOL);
    exit(1);
}

echo get_string('cliphpsodiumavailable', 'local_slbridge') . PHP_EOL;

try {
    $key = \local_slbridge\credential_key::get();

    $test = bin2hex(random_bytes(32));

    $encrypted =
        \local_slbridge\credential_crypto::encrypt(
            $test,
            $key
        );

    $decrypted =
        \local_slbridge\credential_crypto::decrypt(
            $encrypted,
            $key
        );

    if (!is_string($decrypted) ||
        !hash_equals($test, $decrypted)) {
        throw new \RuntimeException(
            get_string('cliroundtripfailed', 'local_slbridge')
        );
    }

    unset($key, $test, $encrypted, $decrypted);

    echo get_string('clikeyconfigurationvalid', 'local_slbridge') . PHP_EOL;
    echo get_string('cliroundtrippassed', 'local_slbridge') . PHP_EOL;
    echo get_string('clinocredentialmodified', 'local_slbridge') . PHP_EOL;
    exit(0);

} catch (\Throwable $exception) {
    fwrite(
        STDERR,
        get_string('clicheckfailed', 'local_slbridge') . PHP_EOL
    );

    fwrite(
        STDERR,
        get_string('clireviewinstructions', 'local_slbridge') . PHP_EOL
    );

    exit(1);
}
