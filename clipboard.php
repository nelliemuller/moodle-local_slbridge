<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Clipboard controls for SLBridge.
 *
 * @package local_slbridge
 * @copyright 2026 Nellie Deutsch
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Render a copyable text field.
 *
 * @param string $id Field identifier.
 * @param string $value Text to copy.
 * @param string $label Button label.
 * @param bool $multiline Whether to display a textarea.
 * @return string
 */
function local_slbridge_clipboard(
    string $id,
    string $value,
    string $label,
    bool $multiline = false
): string {
    global $PAGE;

    $statusid = $id . '-status';
    $buttonid = $id . '-copy';

    $attributes = [
        'id' => $id,
        'class' => 'form-control font-monospace mb-2',
        'readonly' => 'readonly',
        'spellcheck' => 'false',
        'aria-label' => $label,
    ];

    if ($multiline) {
        $attributes['rows'] = 8;
        $field = html_writer::tag(
            'textarea',
            s($value),
            $attributes
        );
    } else {
        $attributes['type'] = 'text';
        $attributes['value'] = $value;
        $field = html_writer::empty_tag(
            'input',
            $attributes
        );
    }

    $button = html_writer::tag(
        'button',
        s($label),
        [
            'id' => $buttonid,
            'data-slbridge-copy' => $id,
            'data-slbridge-status' => $statusid,
            'data-slbridge-success' => get_string(
                'clipboardcopied', 'local_slbridge'
            ),
            'data-slbridge-fallback' => get_string(
                'clipboardfallback', 'local_slbridge'
            ),
            'type' => 'button',
            'class' => 'btn btn-primary mb-2',
        ]
    );

    $status = html_writer::tag(
        'div',
        '',
        [
            'id' => $statusid,
            'role' => 'status',
            'aria-live' => 'polite',
            'class' => 'mb-2',
        ]
    );

    return html_writer::div(
        $button . $field . $status,
        'border rounded p-3 mb-3'
    );
}
