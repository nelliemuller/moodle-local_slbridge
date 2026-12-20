import {getString, getStrings} from 'core/str';
import Ajax from 'core/ajax';

/**
 * Initialize the SLBridge kiosk setup wizard.
 * @param {string} methodname
 * @param {number|string} courseid
 */
const request = async(methodname, courseid) => {
    const data = await Ajax.call([{methodname, args: {courseid: Number(courseid)}}])[0];
    if (!data.ok) {
        throw new Error(await getString('wizardinvalidresponse', 'local_slbridge'));
    }
    return data;
};

export const init = async(config) => {
    const keys = [
        'wizardmsg_selectcourse',
        'wizardmsg_loadcontent',
        'wizardmsg_nocompletionitems',
        'wizardmsg_completionerror',
        'wizardmsg_courseerror',
        'wizardmsg_loadsessions',
        'wizardmsg_linkonly',
        'wizardmsg_nosessions',
        'wizardmsg_sessionerror',
        'wizardmsg_invalidsession',
        'wizardmsg_copyfallback',
        'wizardmsg_configchanged',
        'wizardmsg_catalogheading',
        'wizardmsg_cataloghelp',
        'wizardmsg_viewcontent',
        'wizardmsg_completiondisabled',
        'wizardmsg_active',
        'wizardmsg_choosecourse',
        'wizardmsg_noattendance',
        'wizardmsg_courseloadfailed',
        'wizardmsg_sessionloadfailed',
        'wizardmsg_includekey',
        'wizardmsg_savedkeyrequired',
        'wizardmsg_scriptcopied',
        'wizard_select_a_course_first',
        'wizard_second_life',
        'wizard_opensimulator',
        'wizardmsg_privatekeywarning',
        'wizardmsg_addkeyprivately',
    ];
    const values = await getStrings(keys.map(key => ({
        key,
        component: "local_slbridge"
    })));
    config.strings = Object.fromEntries(keys.map((key, index) => [key, values[index]]));
    const template = document.getElementById("slbridge-kiosk-script-template");
    if (!template) {
        return;
    }
    config.template = template.dataset.template;

    (function() {
        /**
         *
         */
        function start() {
            const wizard = document.getElementById('slbridge-kiosk-wizard');
            const course = document.getElementById('slbridge-course');

            if (!wizard || !course) {
                return;
            }

            if (document.getElementById('slbridge-completion-catalog')) {
                return;
            }

            const panel = document.createElement('section');
            panel.id = 'slbridge-completion-catalog';
            panel.className = 'card p-3 mt-3 mb-3';

            const heading = document.createElement('h5');
            heading.textContent = config.strings.wizardmsg_catalogheading;

            const explanation = document.createElement('p');
            explanation.textContent =
                config.strings.wizardmsg_cataloghelp;

            const message = document.createElement('p');
            message.textContent = config.strings.wizardmsg_viewcontent;

            const list = document.createElement('div');

            panel.append(heading, explanation, message, list);

            const session = document.getElementById('slbridge-session-id');

            if (session && session.parentElement) {
                session.parentElement.insertAdjacentElement(
                    'afterend', panel
                );
            } else {
                wizard.appendChild(panel);
            }

            let generation = 0;

            /**
             *
             */
            async function refresh() {
                const current = ++generation;
                list.replaceChildren();

                if (!course.value) {
                    message.textContent =
                        config.strings.wizardmsg_viewcontent;
                    return;
                }

                message.textContent = config.strings.wizardmsg_loadcontent;

                try {
                    const data = await request('local_slbridge_completion_catalog', course.value);

                    if (current !== generation) {
                        return;
                    }

                    if (!data.ok) {
                        throw new Error(await getString('wizardinvalidresponse', 'local_slbridge'));
                    }

                    if (!data.completionenabled) {
                        message.textContent =
                            config.strings.wizardmsg_completiondisabled;
                        return;
                    }

                    message.textContent = data.items.length
                        ? await getString('wizardmsg_founditems', 'local_slbridge', String(data.items.length))
                        : config.strings.wizardmsg_nocompletionitems;

                    for (const item of data.items) {
                        const row = document.createElement('div');
                        row.className = 'py-2 border-bottom';

                        const name = document.createElement('strong');
                        name.textContent = item.name;

                        const details = document.createElement('div');
                        details.className = 'text-muted small';
                        const moduleLabel = await getString('modulename', 'mod_' + item.module);
                        if (current !== generation) {
                            return;
                        }
                        details.textContent = moduleLabel + ' | ' + item.description;

                        row.append(name, details);
                        list.appendChild(row);
                    }

                } catch (error) {
                    if (current === generation) {
                        message.textContent =
                            config.strings.wizardmsg_completionerror;
                    }
                }
            }

            course.addEventListener('change', refresh);

            // The existing wizard populates courses asynchronously.
            // Wait for that population without modifying its handlers.
            const observer = new MutationObserver(function() {
                if (course.value) {
                    observer.disconnect();
                    refresh();
                }
            });

            observer.observe(course, {childList: true});

            if (course.value) {
                observer.disconnect();
                refresh();
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', start);
        } else {
            start();
        }
    })();

    (function(config) {
        /**
         *
         */
        function init() {
            const el = id => document.getElementById(id);
            const prepare = el('slbridge-prepare-script');
            const copy = el('slbridge-copy-script');
            const output = el('slbridge-script-output');
            const preview = el('slbridge-script-preview');
            const status = el('slbridge-wizard-status');
            const includeKey = el('slbridge-include-key');
            const session = el('slbridge-session-id');
            const course = el('slbridge-course');
            const platform = el('slbridge-platform');

            if (platform && ['secondlife', 'opensim'].includes(config.savedplatform)) {
                platform.value = config.savedplatform;
            }

            if (!prepare || !copy || !output || !status) {
 return;
}

            /**
             *
             */
            function getSavedKey() {
                const field = el('slbridge-key-visible');
                if (!field) {
 return '';
}

                // Only use the existing saved key.
                // A newly generated unsaved replacement is not accepted.
                const hidden = document.querySelector(
                    'input[name="s_local_slbridge_apikey"]'
                );

                if (hidden && hidden.value) {
 return '';
}

                return /^[a-f0-9]{64}$/i.test(field.value)
                    ? field.value : '';
            }


            /**
             *
             */
            function resetPreparedScript() {
                output.value = '';
                preview.style.display = 'none';
                copy.disabled = true;
            }

            /**
             *
             * @param {HTMLSelectElement} select
             * @param {Array} rows
             * @param {string} placeholder
             * @param {Function} labelFn
             */
            function setOptions(select, rows, placeholder, labelFn) {
                select.replaceChildren();

                const first = document.createElement('option');
                first.value = '';
                first.textContent = placeholder;
                select.appendChild(first);

                for (const row of rows) {
                    const option = document.createElement('option');
                    option.value = String(row.id);
                    option.textContent = labelFn(row);
                    select.appendChild(option);
                }
            }

            /**
             *
             * @param {number|string} courseId
             */
            async function loadOptions(courseId) {
                return request('local_slbridge_kiosk_options', courseId || 0);
            }

            /**
             *
             */
            async function loadCourses() {
                try {
                    const data = await loadOptions(null);

                    setOptions(
                        course,
                        data.courses,
                        config.strings.wizardmsg_choosecourse,
                        row => row.name
                    );

                    if (!data.courses.length) {
                        status.textContent =
                            config.strings.wizardmsg_noattendance;
                    }
                } catch (error) {
                    setOptions(course, [], config.strings.wizardmsg_courseloadfailed, row => row.name);
                    status.textContent =
                        config.strings.wizardmsg_courseerror;
                }
            }

            course.addEventListener('change', async function() {
                resetPreparedScript();

                setOptions(
                    session, [],
                    course.value ? config.strings.wizardmsg_loadsessions : config.strings.wizard_select_a_course_first,
                    row => row.label
                );

                if (!course.value) {
 return;
}

                const requestedCourse = course.value;

                try {
                    const data = await loadOptions(requestedCourse);

                    if (course.value !== requestedCourse) {
 return;
}

                    setOptions(
                        session,
                        data.sessions,
                        config.strings.wizardmsg_linkonly,
                        row => row.label + (row.active ? config.strings.wizardmsg_active : '')
                    );

                    if (!data.sessions.length) {
                        status.textContent =
                            config.strings.wizardmsg_nosessions;
                    }
                } catch (error) {
                    setOptions(session, [], config.strings.wizardmsg_sessionloadfailed, row => row.label);
                    status.textContent =
                        config.strings.wizardmsg_sessionerror;
                }
            });

            loadCourses();

            prepare.addEventListener('click', async function() {
                const id = session.value === ''
                    ? 0 : Number(session.value);

                if (!Number.isSafeInteger(id) || id < 0) {
                    status.textContent =
                        config.strings.wizardmsg_invalidsession;
                    return;
                }

                if (session.value !== '' && !course.value) {
                    status.textContent = config.strings.wizardmsg_selectcourse;
                    return;
                }

                let script = config.template;
                const courseId = Number(course.value);
                if (!Number.isSafeInteger(courseId) || courseId <= 1) {
                    status.textContent = config.strings.wizardmsg_selectcourse;
                    return;
                }
                const courseUrl = new URL(
                    '../../course/view.php?id=' + courseId,
                    config.endpoint
                ).toString();
                script = script.replace(
                    /string COURSE_URL = "[^"]*";/,
                    'string COURSE_URL = "' + courseUrl + '";'
                ); // SLBRIDGE_COURSE_URL_INSERT

                script = script.replace(
                    'https://YOUR-MOODLE-SITE.example/local/slbridge/api.php',
                    config.endpoint
                );

                const key = includeKey.checked ? getSavedKey() : '';

                if (!includeKey.checked) {
                    status.textContent =
                        config.strings.wizardmsg_includekey;
                    resetPreparedScript();
                    return;
                }

                if (!key) {
                    status.textContent =
                        config.strings.wizardmsg_savedkeyrequired;
                    resetPreparedScript();
                    return;
                }

                script = script.replace(
                    'PASTE_YOUR_GENERATED_API_KEY_HERE',
                    key || 'PASTE_YOUR_GENERATED_API_KEY_HERE'
                );

                script = script.replace(
                    /(\binteger\s+SESSION_ID\s*=\s*)0\s*;/,
                    (match, prefix) => prefix + String(id) + ';'
                );

                output.value = script;
                preview.style.display = 'block';
                copy.disabled = false;

                status.textContent =
                    await getString(
                        'wizardmsg_preparedplatform',
                        'local_slbridge',
                        platform.value === 'opensim'
                            ? config.strings.wizard_opensimulator
                            : config.strings.wizard_second_life
                    ) + ' ' + (key
                        ? config.strings.wizardmsg_privatekeywarning
                        : config.strings.wizardmsg_addkeyprivately);
            });

            copy.addEventListener('click', async function() {
                if (!output.value) {
 return;
}

                try {
                    await navigator.clipboard.writeText(output.value);
                    status.textContent =
                        config.strings.wizardmsg_scriptcopied;
                } catch (error) {
                    output.focus();
                    output.select();
                    status.textContent =
                        config.strings.wizardmsg_copyfallback;
                }
            });

            for (const control of [course, session, platform, includeKey]) {
                control.addEventListener('change', function() {
                    output.value = '';
                    preview.style.display = 'none';
                    copy.disabled = true;
                    status.textContent =
                        config.strings.wizardmsg_configchanged;
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })(config);
};
