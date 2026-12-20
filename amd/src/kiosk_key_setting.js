import {getStrings} from 'core/str';
/**
 * Initialize the SLBridge API key setting.
 * @param {Object} config
 */
export const init = async(config) => {
    const keys = [
        "keyview",
        "keyhide",
        "keyunchanged",
        "keyreplaceinstruction",
        "keyconfirmfirst",
        "keygenerationunavailable",
        "keygeneratedcopy",
        "keysavewhenready",
        "keycleared",
        "keygeneratedcopied",
        "keysavedcopied",
        "keycopyfallback",
    ];
    const values = await getStrings(keys.map(key => ({
        key,
        component: "local_slbridge"
    })));
    config.strings = Object.fromEntries(keys.map((key, index) => [key, values[index]]));

    (function(config) {
        /**
         *
         */
        function initialize() {
            const byId = id => document.getElementById(id);
            const hidden = byId(config.fieldid);
            const visible = byId('slbridge-key-visible');
            const view = byId('slbridge-view-key');
            const replace = byId('slbridge-start-replace');
            const panel = byId('slbridge-replace-panel');
            const generate = byId('slbridge-generate');
            const cancel = byId('slbridge-cancel');
            const confirm = byId('slbridge-confirm-replace');
            const copy = byId('slbridge-copy');
            const clear = byId('slbridge-clear');
            const status = byId('slbridge-key-status');

            if (!hidden || !visible || !status) {
                return;
            }

            const savedValue = config.saved ? visible.value : '';
            let generated = false;

            /**
             *
             */
            function reset() {
                hidden.value = '';
                visible.value = savedValue;
                visible.type = 'password';
                generated = false;

                if (confirm) {
 confirm.checked = false;
}
                if (panel) {
 panel.style.display = 'none';
}
                if (replace) {
 replace.style.display = '';
}
                if (view) {
 view.textContent = config.strings.keyview;
}

                copy.style.display = 'none';
                clear.style.display = 'none';
                status.textContent = config.strings.keyunchanged;
            }

            if (view) {
                view.addEventListener('click', function() {
                    const revealing = visible.type === 'password';
                    visible.type = revealing ? 'text' : 'password';
                    view.textContent = revealing
                        ? config.strings.keyhide : config.strings.keyview;
                    copy.style.display = revealing
                        ? 'inline-block' : 'none';
                });
            }

            if (replace) {
                replace.addEventListener('click', function() {
                    panel.style.display = 'block';
                    replace.style.display = 'none';
                    visible.type = 'password';
                    visible.value = savedValue;
                    if (view) {
                        view.textContent = config.strings.keyview;
                        view.style.display = 'none';
                    }
                    copy.style.display = 'none';
                    status.textContent =
                        config.strings.keyreplaceinstruction;
                });
            }

            if (generate) {
                generate.addEventListener('click', function() {
                    if (confirm && !confirm.checked) {
                        status.textContent =
                            config.strings.keyconfirmfirst;
                        return;
                    }

                    if (!window.crypto || !window.crypto.getRandomValues) {
                        status.textContent =
                            config.strings.keygenerationunavailable;
                        return;
                    }

                    const bytes = new Uint8Array(32);
                    window.crypto.getRandomValues(bytes);

                    const key = Array.from(bytes, byte =>
                        byte.toString(16).padStart(2, '0')
                    ).join('');

                    hidden.value = key;
                    visible.value = key;
                    visible.type = 'text';
                    generated = true;

                    copy.style.display = 'inline-block';
                    clear.style.display = 'inline-block';

                    status.textContent =
                        config.strings.keygeneratedcopy + ' '
                        + config.strings.keysavewhenready;
                });
            }

            if (clear) {
                clear.addEventListener('click', function() {
                    if (config.saved) {
                        reset();
                        if (view) {
 view.style.display = '';
}
                    } else {
                        hidden.value = '';
                        visible.value = '';
                        visible.type = 'password';
                        generated = false;
                        copy.style.display = 'none';
                        clear.style.display = 'none';
                        status.textContent =
                            config.strings.keycleared;
                    }
                });
            }

            if (cancel) {
                cancel.addEventListener('click', function() {
                    reset();
                    if (view) {
 view.style.display = '';
}
                });
            }

            if (copy) {
                copy.addEventListener('click', async function() {
                    if (!visible.value) {
 return;
}

                    try {
                        await navigator.clipboard.writeText(visible.value);
                        status.textContent = generated
                            ? config.strings.keygeneratedcopied
                            : config.strings.keysavedcopied;
                    } catch (error) {
                        visible.type = 'text';
                        visible.select();
                        status.textContent =
                            config.strings.keycopyfallback;
                    }
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize);
        } else {
            initialize();
        }
    })(config);
};
