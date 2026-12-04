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
 * SLBridge source file (classes/admin/kiosk_secret_setting.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// SLBridge: Simulator Learning Bridge.
// Copyright (C) 2026 Nellie Deutsch.
// SPDX-License-Identifier: GPL-3.0-or-later.

namespace local_slbridge\admin;

defined('MOODLE_INTERNAL') || die();

class kiosk_secret_setting extends \admin_setting_configpasswordunmask {

    private function validkey(string $key): bool {
        return (bool)preg_match('/^[a-f0-9]{64}$/i', $key);
    }

    public function write_setting($data) {
        $existing = (string)get_config('local_slbridge', 'apikey');
        $new = trim((string)$data);

        // An empty submission never clears a saved key.
        if ($new === '' || hash_equals($existing, $new)) {
            return '';
        }

        if (!$this->validkey($new)) {
            return \get_string('apikeyinvalidlength', 'local_slbridge');
        }

        if ($this->validkey($existing) &&
                optional_param('slbridge_confirm_replace', 0, PARAM_BOOL) !== 1) {
            return \get_string('apikeyconfirmreplace', 'local_slbridge');
        }

        return parent::write_setting($new);
    }

    public function output_html($data, $query = '') {
        global $PAGE;

        $existing = (string)get_config('local_slbridge', 'apikey');
        $saved = $this->validkey($existing);
        $readonly = $this->is_readonly();

        $id = $this->get_id();
        $name = $this->get_full_name();

        $html = \html_writer::empty_tag('input', [
            'type' => 'hidden',
            'id' => $id,
            'name' => $name,
            'value' => '',
        ]);

        if ($saved) {
            $html .= \html_writer::div(
                \get_string('keysavedhelp', 'local_slbridge'),
                'alert alert-info'
            );
        } else {
            $html .= \html_writer::div(
                \get_string('keymissinghelp', 'local_slbridge'),
                'alert alert-warning'
            );
        }

        $html .= \html_writer::empty_tag('input', [
            'id' => 'slbridge-key-visible',
            'type' => 'password',
            'class' => 'form-control mb-2',
            'value' => $saved ? $existing : '',
            'readonly' => 'readonly',
            'autocomplete' => 'off',
            'aria-label' => \get_string('apikeylabel', 'local_slbridge'),
        ]);

        if (!$readonly) {
            $html .= \html_writer::start_div(
                'd-flex flex-wrap align-items-center mb-2',
                ['style' => 'gap:8px']
            );

            if ($saved) {
                $html .= \html_writer::tag(
                    'button',
                    \get_string('keyview', 'local_slbridge'),
                    [
                        'type' => 'button',
                        'id' => 'slbridge-view-key',
                        'class' => 'btn btn-secondary',
                    ]
                );

                $html .= \html_writer::tag(
                    'button',
                    \get_string('keyreplace', 'local_slbridge'),
                    [
                        'type' => 'button',
                        'id' => 'slbridge-start-replace',
                        'class' => 'btn btn-primary',
                    ]
                );
            } else {
                $html .= \html_writer::tag(
                    'button',
                    \get_string('keygenerate', 'local_slbridge'),
                    [
                        'type' => 'button',
                        'id' => 'slbridge-generate',
                        'class' => 'btn btn-primary',
                    ]
                );
            }

            $html .= \html_writer::tag(
                'button',
                \get_string('keycopy', 'local_slbridge'),
                [
                    'type' => 'button',
                    'id' => 'slbridge-copy',
                    'class' => 'btn btn-secondary',
                    'style' => 'display:none',
                ]
            );

            $html .= \html_writer::tag(
                'button',
                \get_string('keyclear', 'local_slbridge'),
                [
                    'type' => 'button',
                    'id' => 'slbridge-clear',
                    'class' => 'btn btn-secondary',
                    'style' => 'display:none',
                ]
            );

            $html .= \html_writer::end_div();

            if ($saved) {
                $html .= \html_writer::start_div(
                    'mt-3',
                    [
                        'id' => 'slbridge-replace-panel',
                        'style' => 'display:none',
                    ]
                );

                $html .= \html_writer::start_tag(
                    'label',
                    [
                        'for' => 'slbridge-confirm-replace',
                        'class' => 'd-flex align-items-start mb-2',
                        'style' => 'gap:8px',
                    ]
                );

                $html .= \html_writer::empty_tag('input', [
                    'type' => 'checkbox',
                    'id' => 'slbridge-confirm-replace',
                    'name' => 'slbridge_confirm_replace',
                    'value' => '1',
                    'style' => 'margin-top:5px;flex-shrink:0',
                ]);

                $html .= \html_writer::span(
                    'I understand that replacing this key will disconnect kiosks using the previous key.'
                );

                $html .= \html_writer::end_tag('label');

                $html .= \html_writer::tag(
                    'button',
                    \get_string('keygeneratereplacement', 'local_slbridge'),
                    [
                        'type' => 'button',
                        'id' => 'slbridge-generate',
                        'class' => 'btn btn-primary',
                    ]
                );

                $html .= ' ' . \html_writer::tag(
                    'button',
                    \get_string('keycancelreplacement', 'local_slbridge'),
                    [
                        'type' => 'button',
                        'id' => 'slbridge-cancel',
                        'class' => 'btn btn-secondary',
                    ]
                );

                $html .= \html_writer::end_div();
            }
        }

        $html .= \html_writer::div(
            '',
            'mt-2',
            [
                'id' => 'slbridge-key-status',
                'role' => 'status',
                'aria-live' => 'polite',
            ]
        );

        $html .= \html_writer::div(
            \get_string('apikeysavehelp', 'local_slbridge'),
            'form-text mt-2'
        );

        if (!$readonly) {
            $config = [
                'fieldid' => $id,
                'saved' => $saved,
                'strings' => [
                    'keyview' => \get_string('keyview', 'local_slbridge'),
                    'keyhide' => \get_string('keyhide', 'local_slbridge'),
                    'keyunchanged' => \get_string('keyunchanged', 'local_slbridge'),
                    'keyreplaceinstruction' => \get_string('keyreplaceinstruction', 'local_slbridge'),
                    'keyconfirmfirst' => \get_string('keyconfirmfirst', 'local_slbridge'),
                    'keygenerationunavailable' => \get_string('keygenerationunavailable', 'local_slbridge'),
                    'keysavewhenready' => \get_string('keysavewhenready', 'local_slbridge'),
                    'keycleared' => \get_string('keycleared', 'local_slbridge'),
                    'keygeneratedcopied' => \get_string('keygeneratedcopied', 'local_slbridge'),
                    'keysavedcopied' => \get_string('keysavedcopied', 'local_slbridge'),
                    'keycopyfallback' => \get_string('keycopyfallback', 'local_slbridge'),
                ],
            ];

            $PAGE->requires->js_call_amd(
                'local_slbridge/kiosk_key_setting', 'init', [$config]
            );
        }

        return format_admin_setting(
            $this,
            $this->visiblename,
            $html,
            $this->description,
            '',
            $query
        );
    }
}
