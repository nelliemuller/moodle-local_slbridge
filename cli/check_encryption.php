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

echo "SLBridge encryption configuration check\n";

if (!extension_loaded('sodium')) {
    fwrite(STDERR, "PHP Sodium extension is unavailable.\n");
    exit(1);
}

echo "PHP Sodium: AVAILABLE\n";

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
            'Encryption round-trip verification failed.'
        );
    }

    unset($key, $test, $encrypted, $decrypted);

    echo "Encryption key configuration: VALID\n";
    echo "Encryption and decryption: PASSED\n";
    echo "No credentials displayed or modified.\n";
    exit(0);

} catch (\Throwable $exception) {
    fwrite(
        STDERR,
        "SLBridge encryption configuration check failed.\n"
    );

    fwrite(
        STDERR,
        "Review the administrator instructions in ENCRYPTION.md.\n"
    );

    exit(1);
}
