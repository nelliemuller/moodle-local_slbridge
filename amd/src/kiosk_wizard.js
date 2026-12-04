import Ajax from 'core/ajax';

/** Initialize the SLBridge kiosk setup wizard. */
const request = async(methodname, courseid) => {
    const data = await Ajax.call([{methodname, args: {courseid: Number(courseid)}}])[0];
    if (!data.ok) {
        throw new Error('Invalid Moodle response');
    }
    return data;
};

export const init = (config) => {
    (function() {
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
            heading.textContent = 'Moodle Activities and Resources';

            const explanation = document.createElement('p');
            explanation.textContent =
                'Completion-enabled activities and resources in the ' +
                'selected Moodle course. Moodle retains control of ' +
                'completion conditions and course completion.';

            const message = document.createElement('p');
            message.textContent = 'Select a Moodle course to view its content.';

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

            async function refresh() {
                const current = ++generation;
                list.replaceChildren();

                if (!course.value) {
                    message.textContent =
                        'Select a Moodle course to view its content.';
                    return;
                }

                message.textContent = config.strings.wizardmsg_loadcontent;

                try {
                    const data = await request('local_slbridge_completion_catalog', course.value);

                    if (current !== generation) {
                        return;
                    }

                    if (!data.ok) {
                        throw new Error('Invalid response');
                    }

                    if (!data.completionenabled) {
                        message.textContent =
                            'Activity completion tracking is not enabled ' +
                            'for this course.';
                        return;
                    }

                    message.textContent = data.items.length
                        ? data.items.length +
                          ' completion-enabled activities and resources found.'
                        : config.strings.wizardmsg_nocompletionitems;

                    for (const item of data.items) {
                        const row = document.createElement('div');
                        row.className = 'py-2 border-bottom';

                        const name = document.createElement('strong');
                        name.textContent = item.name;

                        const details = document.createElement('div');
                        details.className = 'text-muted small';
                        details.textContent =
                            item.module + ' | ' + item.description;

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

    (function() {
        'use strict';

        function init() {
            const wizard = document.getElementById('slbridge-kiosk-wizard');
            const course = document.getElementById('slbridge-course');
            const session = document.getElementById('slbridge-session-id');

            if (!wizard || !course || !session ||
                document.getElementById('slbridge-multi-picker')) {
                return;
            }


            const panel = document.createElement('section');
            panel.id = 'slbridge-multi-picker';
            panel.className = 'card p-3 my-3';

            const heading = document.createElement('h5');
            heading.textContent = config.strings.wizardmsg_selectitems;

            const help = document.createElement('p');
            help.textContent =
                'Choose one or more attendance sessions, activities, ' +
                'resources, or course completion items.';

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className =
                'btn btn-outline-secondary w-100 text-start';
            toggle.textContent = 'Select Moodle items';
            toggle.setAttribute('aria-expanded', 'false');

            const menu = document.createElement('div');
            menu.className = 'border rounded p-3 mt-2';
            menu.hidden = true;
            menu.style.maxHeight = '340px';
            menu.style.overflowY = 'auto';

            const actions = document.createElement('div');
            actions.className = 'd-flex gap-2 mb-3';

            const all = document.createElement('button');
            all.type = 'button';
            all.className = 'btn btn-sm btn-outline-primary';
            all.textContent = config.strings.wizardmsg_selectall;

            const clear = document.createElement('button');
            clear.type = 'button';
            clear.className = 'btn btn-sm btn-outline-secondary';
            clear.textContent = config.strings.wizardmsg_clearselection;

            actions.append(all, clear);

            const choices = document.createElement('div');

            const summary = document.createElement('p');
            summary.className = 'small mt-2';

            const note = document.createElement('p');
            note.className = 'small text-muted';
            note.textContent =
                'Selecting items does not override Moodle completion ' +
                'conditions. Multi-item recording is not yet enabled.';

            menu.append(actions, choices);
            panel.append(
                heading, help, toggle, menu, summary, note
            );

            // Insert directly after the Moodle Course selector.
            course.insertAdjacentElement('afterend', panel);

            // Keep the original attendance control available to
            // the existing script generator, but hide its UI.
            const oldLabel = wizard.querySelector(
                'label[for="slbridge-session-id"]'
            );

            if (oldLabel) {
                oldLabel.hidden = true;
                oldLabel.style.display = 'none';
            }

            session.hidden = true;
            session.style.display = 'none';

            // Hide the old attendance explanation.
            const helpText = session.nextElementSibling;

            if (helpText && helpText.classList.contains('form-text')) {
                helpText.hidden = true;
                helpText.style.display = 'none';
            }

            // Hide the previous read-only catalog.
            // Its endpoint remains available for this selector.
            function hideOldCatalog() {
                const old = document.getElementById(
                    'slbridge-completion-catalog'
                );

                if (old) {
                    old.hidden = true;
                    old.style.display = 'none';
                }
            }

            hideOldCatalog();

            const catalogObserver = new MutationObserver(
                hideOldCatalog
            );

            catalogObserver.observe(wizard, {
                childList: true,
                subtree: true
            });

            const prepare = document.getElementById(
                'slbridge-prepare-script'
            );
            const copy = document.getElementById(
                'slbridge-copy-script'
            );
            const output = document.getElementById(
                'slbridge-script-output'
            );

            let available = [];
            const selected = new Map();
            let generation = 0;

            function invalidate() {
                if (output) output.value = '';
                if (copy) copy.disabled = true;
            }

            function updateSummary() {
                const values = Array.from(selected.values());

                toggle.textContent = values.length
                    ? values.length + ' Moodle items selected'
                    : 'Select Moodle items';

                summary.textContent = values.length
                    ? values.map(item => item.label).join(', ')
                    : config.strings.wizardmsg_noitems;

                const attendance = values.filter(
                    item => item.type === 'attendance'
                );

                session.value = attendance.length === 1
                    ? String(attendance[0].id)
                    : '';

                invalidate();
            }

            function render() {
                choices.replaceChildren();

                if (!available.length) {
                    const message = document.createElement('p');
                    message.textContent =
                        config.strings.wizardmsg_noeligibleitems;
                    choices.appendChild(message);
                    updateSummary();
                    return;
                }

                const groups = [
                    ['attendance', 'Attendance Sessions'],
                    ['activity', 'Activities and Resources'],
                    ['course', 'Course Completion']
                ];

                for (const [type, title] of groups) {
                    const items = available.filter(
                        item => item.type === type
                    );

                    if (!items.length) continue;

                    const h = document.createElement('div');
                    h.className = 'fw-bold mt-2 mb-1';
                    h.textContent = title;
                    choices.appendChild(h);

                    for (const item of items) {
                        const row = document.createElement('label');
                        row.className =
                            'd-flex align-items-start gap-2 py-1';

                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.className = 'form-check-input mt-1';
                        checkbox.checked = selected.has(item.key);

                        const text = document.createElement('span');
                        text.textContent = item.label;

                        checkbox.addEventListener('change', function() {
                            if (checkbox.checked) {
                                selected.set(item.key, item);
                            } else {
                                selected.delete(item.key);
                            }

                            updateSummary();
                        });

                        row.append(checkbox, text);
                        choices.appendChild(row);
                    }
                }

                updateSummary();
            }


            async function load() {
                const request = ++generation;

                selected.clear();
                available = [];
                render();
                invalidate();

                if (!course.value) {
                    summary.textContent =
                        config.strings.wizardmsg_selectcourse;
                    return;
                }

                toggle.textContent = config.strings.wizardmsg_loadingitems;

                const courseid = course.value;

                // Load independently so an unavailable attendance
                // endpoint does not hide working activity results.
                const results = await Promise.allSettled([
                    request('local_slbridge_kiosk_options', courseid),
                    request('local_slbridge_completion_catalog', courseid)
                ]);

                if (request !== generation) return;

                const items = [];
                const errors = [];

                if (results[0].status === 'fulfilled') {
                    for (const s of results[0].value.sessions || []) {
                        items.push({
                            key: 'attendance:' + s.id,
                            type: 'attendance',
                            id: s.id,
                            label: s.label +
                                (s.active ? ' (Active)' : '')
                        });
                    }
                } else {
                    errors.push(
                        config.strings.wizardmsg_attendanceerror
                    );
                }

                if (results[1].status === 'fulfilled') {
                    const catalog = results[1].value;

                    for (const a of catalog.items || []) {
                        items.push({
                            key: 'activity:' + a.cmid,
                            type: 'activity',
                            id: a.cmid,
                            label: a.module + ': ' + a.name +
                                ' (' + a.description + ')'
                        });
                    }

                    if (catalog.completionenabled) {
                        items.push({
                            key: 'course:' + courseid,
                            type: 'course',
                            id: courseid,
                            label: 'Course completion'
                        });
                    }
                } else {
                    errors.push(
                        config.strings.wizardmsg_activitieserror
                    );
                }

                available = items;
                render();

                if (errors.length) {
                    summary.textContent += ' ' + errors.join(' ');
                }
            }

            toggle.addEventListener('click', function() {
                menu.hidden = !menu.hidden;

                toggle.setAttribute(
                    'aria-expanded',
                    String(!menu.hidden)
                );
            });

            all.addEventListener('click', function() {
                for (const item of available) {
                    selected.set(item.key, item);
                }

                render();
            });

            clear.addEventListener('click', function() {
                selected.clear();
                render();
            });

            course.addEventListener('change', load);

            // Keep existing kiosk behavior safe until the API
            // supports recording multiple selected items.
            if (prepare) {
                prepare.addEventListener('click', function(event) {
                    const values = Array.from(selected.values());

                    const supported =
                        values.length === 0 ||
                        (values.length === 1 &&
                         values[0].type === 'attendance');

                    if (!supported) {
                        event.preventDefault();
                        event.stopImmediatePropagation();

                        invalidate();

                        summary.textContent =
                            'Multiple Moodle items can be selected, ' +
                            'but recording them requires the next ' +
                            'SLBridge API implementation.';
                    }
                }, true);
            }

            if (course.value) {
                load();
            } else {
                summary.textContent =
                    config.strings.wizardmsg_selectcourse;
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();

    (function(config) {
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

            if (!prepare || !copy || !output || !status) return;

            function getSavedKey() {
                const field = el('slbridge-key-visible');
                if (!field) return '';

                // Only use the existing saved key.
                // A newly generated unsaved replacement is not accepted.
                const hidden = document.querySelector(
                    'input[name="s_local_slbridge_apikey"]'
                );

                if (hidden && hidden.value) return '';

                return /^[a-f0-9]{64}$/i.test(field.value)
                    ? field.value : '';
            }


            function resetPreparedScript() {
                output.value = '';
                preview.style.display = 'none';
                copy.disabled = true;
            }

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

            async function loadOptions(courseId) {
                return request('local_slbridge_kiosk_options', courseId || 0);
            }

            async function loadCourses() {
                try {
                    const data = await loadOptions(null);

                    setOptions(
                        course,
                        data.courses,
                        'Select a Moodle course',
                        row => row.name
                    );

                    if (!data.courses.length) {
                        status.textContent =
                            'No SLBridge attendance sessions exist yet. ' +
                            'You can still prepare a kiosk for avatar linking.';
                    }
                } catch (error) {
                    setOptions(course, [], 'Unable to load courses', row => row.name);
                    status.textContent =
                        config.strings.wizardmsg_courseerror;
                }
            }

            course.addEventListener('change', async function() {
                resetPreparedScript();

                setOptions(
                    session, [],
                    course.value ? config.strings.wizardmsg_loadsessions : 'Select a course first',
                    row => row.label
                );

                if (!course.value) return;

                const requestedCourse = course.value;

                try {
                    const data = await loadOptions(requestedCourse);

                    if (course.value !== requestedCourse) return;

                    setOptions(
                        session,
                        data.sessions,
                        config.strings.wizardmsg_linkonly,
                        row => row.label + (row.active ? ' (Active)' : '')
                    );

                    if (!data.sessions.length) {
                        status.textContent =
                            config.strings.wizardmsg_nosessions;
                    }
                } catch (error) {
                    setOptions(session, [], 'Unable to load sessions', row => row.label);
                    status.textContent =
                        config.strings.wizardmsg_sessionerror;
                }
            });

            loadCourses();

            prepare.addEventListener('click', function() {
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
                    '/course/view.php?id=' + courseId,
                    window.location.origin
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
                        'Select the option to include your saved API key ' +
                        'before preparing a ready-to-use kiosk script. ' +
                        'Only do this for an object you own and control.';
                    resetPreparedScript();
                    return;
                }

                if (!key) {
                    status.textContent =
                        'A valid saved API key is required. ' +
                        'Save your key in Moodle first.';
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
                    'Script prepared for ' +
                    (platform.value === 'opensim'
                        ? 'OpenSimulator' : 'Second Life') +
                    '. Review it, then click Copy Kiosk Script.' +
                    (key
                        ? ' Warning: the script contains your private API key.'
                        : ' Add your API key privately before activating the kiosk.');
            });

            copy.addEventListener('click', async function() {
                if (!output.value) return;

                try {
                    await navigator.clipboard.writeText(output.value);
                    status.textContent =
                        'Script copied. Paste it into a new script ' +
                        'in the Contents tab of your kiosk object.';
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
