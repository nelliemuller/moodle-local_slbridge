/**
 * SLBridge clipboard controls.
 *
 * @module local_slbridge/clipboard
 * @copyright 2026 Nellie Deutsch
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {
    'use strict';

    let initialized = false;

    /**
     * Initialize the clipboard controls and click feedback.
     */
    function init() {
        if (initialized) {
            return;
        }

        initialized = true;

        document.querySelectorAll(
            '[data-slbridge-copy]'
        ).forEach(function(button) {
            button.style.cursor = 'pointer';
            button.style.transition =
                'transform 120ms ease, opacity 120ms ease';

            button.addEventListener('pointerdown', function() {
                button.style.transform = 'scale(0.96)';
                button.style.opacity = '0.8';
            });

            /**
             * Restore the button appearance after pointer interaction.
             */
            function release() {
                button.style.transform = '';
                button.style.opacity = '';
            }

            button.addEventListener('pointerup', release);
            button.addEventListener('pointerleave', release);
            button.addEventListener('pointercancel', release);
        });

        document.addEventListener('click', function(event) {
            const button = event.target.closest(
                '[data-slbridge-copy]'
            );

            if (!button) {
                return;
            }

            event.preventDefault();

            const field = document.getElementById(
                button.dataset.slbridgeCopy
            );

            const status = document.getElementById(
                button.dataset.slbridgeStatus
            );

            if (!field || !status) {
                return;
            }

            /**
             * Display confirmation after a successful copy operation.
             */
            function success() {
                if (!button.dataset.originalLabel) {
                    button.dataset.originalLabel =
                        button.textContent.trim();
                }

                button.textContent =
                    button.dataset.slbridgeSuccess;

                button.classList.add('btn-success');
                button.style.transform = 'scale(0.97)';

                window.setTimeout(function() {
                    button.style.transform = '';
                }, 150);

                window.clearTimeout(button.slbridgeReset);

                button.slbridgeReset = window.setTimeout(function() {
                    button.textContent =
                        button.dataset.originalLabel;

                    button.classList.remove('btn-success');
                }, 2500);

                status.textContent =
                    button.dataset.slbridgeSuccess;

                status.classList.add('text-success');
            }

            /**
             * Copy using the selection fallback when necessary.
             */
            function fallback() {
                field.focus();
                field.select();

                let copied = false;

                try {
                    copied = document.execCommand('copy');
                } catch (error) {
                    copied = false;
                }

                if (copied) {
                    success();
                } else {
                    status.textContent =
                        button.dataset.slbridgeFallback;
                }
            }

            if (navigator.clipboard &&
                navigator.clipboard.writeText) {
                navigator.clipboard.writeText(field.value)
                    .then(success)
                    .catch(fallback);
            } else {
                fallback();
            }
        });
    }

    return {
        init: init
    };
});
