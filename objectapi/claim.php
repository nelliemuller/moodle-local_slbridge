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
 * SLBridge source file (objectapi/claim.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


// SLBridge Object API v2: pairing claim.
define('NO_DEBUG_DISPLAY', true);
require_once(__DIR__ . '/../../../config.php');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function local_slbridge_claim_reply(bool $ok, string $message): void {
    echo json_encode([
        'ok' => $ok,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_https()) {
    http_response_code(400);
    local_slbridge_claim_reply(false, get_string('apiresponse_https_post_required', 'local_slbridge'));
}

$objectuuid = strtolower(trim(
    $_SERVER['HTTP_X_SECONDLIFE_OBJECT_KEY'] ?? ''
));

if (!preg_match(
    '/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/',
    $objectuuid
)) {
    http_response_code(403);
    local_slbridge_claim_reply(false, get_string('apiresponse_invalid_object_identity', 'local_slbridge'));
}


// Limit repeated pairing attempts.
$ratekey = hash(
    'sha256',
    $objectuuid . ':' . ($_SERVER['REMOTE_ADDR'] ?? '')
);

$factory = \core\lock\lock_config::get_lock_factory(
    'local_slbridge'
);

$lock = $factory->get_lock(
    'slbridge_claim_rate_' . $ratekey, 5
);

if (!$lock) {
    http_response_code(503);
    local_slbridge_claim_reply(false, get_string('apiresponse_service_busy', 'local_slbridge'));
}

try {
    $cache = \cache::make(
        'local_slbridge',
        'apiratelimit'
    );

    $key = 'claim_' . $ratekey;
    $record = $cache->get($key);
    $now = time();

    if (!is_array($record) ||
        ($record['start'] ?? 0) + 600 <= $now) {
        $record = [
            'start' => $now,
            'attempts' => 0
        ];
    }

    if ($record['attempts'] >= 10) {
        $limited = true;
    } else {
        $record['attempts']++;
        $cache->set($key, $record);
        $limited = false;
    }
} finally {
    $lock->release();
}

if ($limited) {
    http_response_code(429);
    local_slbridge_claim_reply(false, get_string('apiresponse_too_many_pairing_attempts', 'local_slbridge'));
}

$code = strtoupper(trim(
    optional_param('code', '', PARAM_ALPHANUM)
));

if (!\local_slbridge\object_pairing::valid_code($code)) {
    http_response_code(400);
    local_slbridge_claim_reply(false, get_string('apiresponse_invalid_pairing_code', 'local_slbridge'));
}

$claimed = \local_slbridge\pairing_requests::claim(
    $code,
    $objectuuid
);

if (!$claimed) {
    http_response_code(403);
    local_slbridge_claim_reply(false, get_string('apiresponse_pairing_unavailable', 'local_slbridge'));
}

local_slbridge_claim_reply(true, get_string('apiresponse_awaiting_teacher_approval', 'local_slbridge'));
