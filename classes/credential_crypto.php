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
 * SLBridge source file (classes/credential_crypto.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


namespace local_slbridge;

defined('MOODLE_INTERNAL') || die();

final class credential_crypto {

    public static function encrypt(
        string $secret,
        string $key
    ): string {
        if (strlen($key) !== SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
            throw new \InvalidArgumentException(get_string('cryptoinvalidkey', 'local_slbridge'));
        }

        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

        $ciphertext = sodium_crypto_secretbox(
            $secret, $nonce, $key
        );

        return base64_encode($nonce . $ciphertext);
    }

    public static function decrypt(
        string $encoded,
        string $key
    ): string {
        if (strlen($key) !== SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
            throw new \InvalidArgumentException(get_string('cryptoinvalidkey', 'local_slbridge'));
        }

        $data = base64_decode($encoded, true);

        if ($data === false ||
            strlen($data) <
            SODIUM_CRYPTO_SECRETBOX_NONCEBYTES +
            SODIUM_CRYPTO_SECRETBOX_MACBYTES) {
            throw new \RuntimeException(get_string('cryptoinvalidciphertext', 'local_slbridge'));
        }

        $nonce = substr(
            $data, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
        );

        $ciphertext = substr(
            $data, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
        );

        $secret = sodium_crypto_secretbox_open(
            $ciphertext, $nonce, $key
        );

        if ($secret === false) {
            throw new \RuntimeException(get_string('cryptodecryptionfailed', 'local_slbridge'));
        }

        return $secret;
    }
}
