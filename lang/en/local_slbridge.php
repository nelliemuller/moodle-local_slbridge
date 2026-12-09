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
 * SLBridge source file (lang/en/local_slbridge.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


$string['pluginname'] = 'SLBridge';
$string['slbridge:manage'] = 'Manage SLBridge course sessions';
$string['slbridge:view'] = 'View SLBridge course activities';
$string['privacy:metadata'] = 'SLBridge stores verified virtual world avatar identities, linking information, attendance and learning station participation records associated with Moodle accounts.';

$string['privacy:metadata:userid'] = 'The Moodle user associated with the record.';
$string['privacy:metadata:avataruuid'] = 'The Second Life or OpenSimulator avatar identifier.';
$string['privacy:metadata:avatarname'] = 'The Second Life or OpenSimulator avatar name.';
$string['privacy:metadata:verifiedat'] = 'When the avatar was linked.';
$string['privacy:metadata:revokedat'] = 'When the avatar link was revoked.';
$string['privacy:metadata:codehash'] = 'A hashed temporary avatar linking code.';
$string['privacy:metadata:firstseen'] = 'When attendance or a learning station visit was first recorded.';
$string['privacy:metadata:lastseen'] = 'When attendance or a learning station visit was last recorded.';
$string['privacy:metadata:local_slbridge_link'] = 'Stores verified connections between Moodle users and virtual world avatars.';
$string['privacy:metadata:local_slbridge_chal'] = 'Stores temporary avatar linking challenges.';
$string['privacy:metadata:local_slbridge_attend'] = 'Stores attendance records from supported virtual worlds.';

$string['stationname'] = 'Station name';
$string['stationslurl'] = 'Second Life location (SLURL)';
$string['stationassessment'] = 'Assessment method';
$string['stationmaxgrade'] = 'Maximum participation grade';
$string['stationactivity'] = 'Associated Moodle activity';
$string['stations'] = 'Second Life learning stations';
$string['addstation'] = 'Add learning station';
$string['nostations'] = 'No learning stations have been configured.';

$string['privacy:metadata:local_slbridge_visit'] = 'Stores participant visits to Second Life and OpenSimulator learning stations.';

$string['virtualworldconnections'] = 'SLBridge Virtual World Connections';
$string['connectionsintro'] = 'Connect your Second Life or OpenSimulator avatar once. Your verified connection remains available for future visits.';
$string['noconnections'] = 'No active avatar connections found.';
$string['avatar'] = 'Avatar UUID';
$string['platform'] = 'Virtual world';
$string['status'] = 'Connection status';
$string['verified'] = 'Verified';
$string['pending'] = 'Pending confirmation';
$string['notavailable'] = 'Not specified';
$string['manageavatarlink'] = 'Manage avatar linking';
$string['revokeconnection'] = 'Revoke';

$string['worldlocation'] = 'Virtual world location';
$string['worldlocation_help'] = 'Enter a Second Life SLURL or an OpenSimulator hop link. Each learning station can use a different virtual world or grid.';
$string['invalidworldlocation'] = 'Enter a valid Second Life SLURL or OpenSimulator hop link.';
$string['worldstations'] = 'Virtual World Learning Stations';
$string['worldstationsintro'] = 'Create learning stations in Second Life, OpenSimulator or both within this course.';
$string['worldplatform'] = 'Virtual world';
$string['worldgrid'] = 'Grid';
$string['worldsecondlife'] = 'Second Life';
$string['worldopensim'] = 'OpenSimulator';
$string['worldunknown'] = 'Unknown';
$string['visitworldstation'] = 'Visit Station';

$string['courseworldsettings'] = 'Virtual World Settings';
$string['courseworldsettingsintro'] = 'Choose the virtual worlds used in this course. Each OpenSimulator station can use a different grid.';
$string['worldboth'] = 'Second Life and OpenSimulator';
$string['worldnotenabled'] = 'This virtual world is not enabled in the course settings.';
$string['courseworldconflict'] = 'Unable to save the selection. Existing enabled stations must remain supported.';

$string['coursekioskscript'] = 'Learning Station Kiosk Script';
$string['downloadworldkiosk'] = 'Download {$a} Course Kiosk';
$string['kioskdownloadinfo'] = 'The downloaded script contains your Moodle site and course URLs. It does not contain your secret credential.';
$string['kiosksetupinstructions'] = 'Create an object in {$a} and add the downloaded script. Generate a pairing code in Moodle. Touch the object and select Pair Object. Confirm the object in Moodle, generate its individual credential, insert the credential into the script, save it and select Activate.';
$string['opensimrequirements'] = 'Your OpenSimulator grid must support llHMAC, llHTTPRequest, llGenerateKey and llJsonGetValue, and permit outbound HTTPS requests to Moodle.';

$string['privacy:metadata:platform'] = 'The virtual world platform associated with the record.';
$string['privacy:metadata:grid'] = 'The virtual world grid associated with the record.';
$string['privacy:metadata:expiresat'] = 'The expiration time of a temporary linking or pairing request.';
$string['privacy:metadata:usedat'] = 'The time a temporary linking or pairing request was used.';
$string['privacy:metadata:objectuuid'] = 'The identifier of a registered or participating virtual world object.';
$string['privacy:metadata:sessionid'] = 'The attendance session identifier.';
$string['privacy:metadata:courseid'] = 'The Moodle course identifier.';
$string['privacy:metadata:stationid'] = 'The virtual world learning station identifier.';
$string['privacy:metadata:teacherid'] = 'The Moodle user who created the attendance session.';
$string['privacy:metadata:sessiontitle'] = 'The title of the attendance session.';
$string['privacy:metadata:sessionstarts'] = 'The starting time of the attendance session.';
$string['privacy:metadata:sessionends'] = 'The ending time of the attendance session.';
$string['privacy:metadata:region'] = 'The virtual world region associated with the session.';
$string['privacy:metadata:local_slbridge_session'] = 'Attendance sessions configured by Moodle teachers.';
$string['cachedef_apiratelimit'] = 'SLBridge API rate limits';
$string['cachedef_requestreplay'] = 'SLBridge request replay protection';
$string['kiosksetuptitle'] = 'SLBridge kiosk setup';
$string['kioskapiconfiguration'] = 'Kiosk API configuration';
$string['kiosksetupintro'] = 'Generate and manage the secure API secret used by your trusted Second Life kiosk.';
$string['kiosksecretgenerated'] = 'API secret generated and saved successfully.';
$string['kiosksecretcopy'] = 'Copy this secret now and store it securely. Replacing it will invalidate the previous kiosk secret.';
$string['kiosksecretconfigured'] = 'An API secret is already configured.';
$string['kiosksecretreplace'] = 'Replace API Secret';
$string['kiosksecretgenerate'] = 'Generate API Secret';
$string['objectregistrationtitle'] = 'Register Second Life Object';
$string['objectgeneratepairingcode'] = 'Generate Pairing Code';
$string['objectpendingregistrations'] = 'Pending Object Registrations';
$string['objectconfirmregistration'] = 'Confirm Object';
$string['objectawaitingactivation'] = 'Approved Objects Awaiting Activation';
$string['objectgeneratecredential'] = 'Generate Object Credential';
$string['objectcredentialgenerated'] = 'Credential generated. Awaiting activation.';
$string['apikeyinvalidlength'] = 'Please generate a valid 64-character API key.';
$string['apikeyconfirmreplace'] = 'Confirm replacement of the saved API key.';
$string['apikeylabel'] = 'API key';
$string['apiresponse_https_post_required'] = 'HTTPS POST required';
$string['apiresponse_kiosk_identity_mismatch'] = 'Kiosk identity mismatch';
$string['apiresponse_unauthorized_object'] = 'Unauthorized object';
$string['apiresponse_invalid_or_expired_request'] = 'Invalid or expired request';
$string['apiresponse_invalid_request_signature'] = 'Invalid request signature';
$string['apiresponse_request_verification_busy'] = 'Request verification busy';
$string['apiresponse_duplicate_request'] = 'Duplicate request';
$string['apiresponse_invalid_object_request'] = 'Invalid object request';
$string['apiresponse_authentication_failed'] = 'Authentication failed';
$string['apiresponse_unauthorized_course_kiosk'] = 'Unauthorized course kiosk';
$string['apiresponse_service_busy_please_try_again'] = 'Service busy. Please try again.';
$string['apiresponse_too_many_requests_please_try_again_later'] = 'Too many requests. Please try again later.';
$string['apiresponse_invalid_kiosk_configuration'] = 'Invalid kiosk configuration';
$string['apiresponse_invalid_avatar_uuid'] = 'Invalid avatar UUID';
$string['apiresponse_unsupported_course_kiosk_action'] = 'Unsupported course kiosk action';
$string['apiresponse_invalid_signed_parameters'] = 'Invalid signed parameters';
$string['apiresponse_signed_parameters_mismatch'] = 'Signed parameters mismatch';
$string['apiresponse_invalid_code'] = 'Invalid code';
$string['apiresponse_linking_is_busy_please_try_again'] = 'Linking is busy. Please try again.';
$string['apiresponse_invalid_or_expired_code'] = 'Invalid or expired code';
$string['apiresponse_return_to_moodle_and_confirm_your_avatar'] = 'Return to Moodle and confirm your avatar';
$string['apiresponse_session_not_active'] = 'Session not active';
$string['apiresponse_wrong_region'] = 'Wrong region';
$string['apiresponse_no_eligible_linked_moodle_learner'] = 'No eligible linked Moodle learner';
$string['apiresponse_attendance_recorded'] = 'Attendance recorded';
$string['apiresponse_unknown_action'] = 'Unknown action';
$string['keysavedhelp'] = 'An API key is saved. View or copy it, or replace it when you choose.';
$string['keymissinghelp'] = 'No valid API key is configured. Generate your first API key.';
$string['keyview'] = 'View Saved Key';
$string['keyhide'] = 'Hide Saved Key';
$string['keyreplace'] = 'Replace API Key';
$string['keygenerate'] = 'Generate API Key';
$string['keycopy'] = 'Copy Key';
$string['keyclear'] = 'Clear Generated Key';
$string['keygeneratereplacement'] = 'Generate Replacement Key';
$string['keycancelreplacement'] = 'Cancel Replacement';
$string['keyunchanged'] = 'No changes to the saved API key.';
$string['keyreplaceinstruction'] = 'Confirm replacement, then generate a new key.';
$string['keyconfirmfirst'] = 'Tick the confirmation checkbox first.';
$string['keygenerationunavailable'] = 'Secure generation is unavailable in this browser.';
$string['keysavewhenready'] = 'Click Save changes only when ready to activate it.';
$string['keycleared'] = 'Generated key cleared. No key has been saved.';
$string['keygeneratedcopied'] = 'Generated key copied. Save changes to activate it.';
$string['keysavedcopied'] = 'Saved key copied.';
$string['keycopyfallback'] = 'Copy the selected key using your keyboard.';
$string['gettingstartedtext1'] = 'Getting Started';
$string['gettingstartedtext2'] = 'Follow these steps to connect your Second Life or OpenSimulator kiosk to Moodle. You can begin with a simple cube while testing.';
$string['gettingstartedtext3'] = 'Second Life:';
$string['gettingstartedtext4'] = 'Create or select an editable object and open its Contents tab.';
$string['gettingstartedtext5'] = 'OpenSimulator:';
$string['gettingstartedtext6'] = 'Follow the same object setup process. Your grid must allow outbound HTTPS requests and support the script functions required by SLBridge.';
$string['gettingstartedtext7'] = 'Prepare your kiosk.';
$string['gettingstartedtext8'] = 'Create a simple prim, information board, or other object you own and can edit. A special purchased kiosk is not required. Open the object in your viewer, select Edit, then Contents. The SLBridge kiosk script belongs in the Contents tab.';
$string['gettingstartedtext9'] = 'Find the object UUID.';
$string['gettingstartedtext10'] = 'Copy the UUID of your kiosk object using your viewer. Do not use your avatar UUID.';
$string['gettingstartedtext11'] = 'Generate your API key.';
$string['gettingstartedtext12'] = 'Use Generate API Key below, copy the key securely, and click Save changes. If a key already exists, use View Saved Key or Copy Key.';
$string['gettingstartedtext13'] = 'Configure the kiosk script.';
$string['gettingstartedtext14'] = 'Enter the API Endpoint URL and saved API key in your kiosk configuration. Keep the key private.';
$string['gettingstartedtext15'] = 'Authorize your kiosk.';
$string['gettingstartedtext16'] = 'Enter the object UUID in Authorized kiosk object UUID below, then click Save changes.';
$string['gettingstartedtext17'] = 'Test the connection.';
$string['gettingstartedtext18'] = 'Visit the kiosk and use a valid avatar-linking code or active attendance session. Verify the result in Moodle.';
$string['gettingstartedtext19'] = 'Manage your API key when needed.';
$string['gettingstartedtext20'] = 'View or copy your saved key, or use Replace API Key to generate a replacement. Confirm and save it, then update your kiosk configuration.';
$string['gettingstartedtext21'] = 'Security:';
$string['gettingstartedtext22'] = 'Never publish your API key. Replacing it invalidates the previous key.';
$string['wizard_kiosk_setup_wizard'] = 'Kiosk Setup Wizard';
$string['wizard_prepare_your_kiosk_script_without_downloading_or_editin'] = 'Prepare your kiosk script without downloading or editing a file.';
$string['wizard_virtual_world'] = 'Virtual world';
$string['wizard_second_life'] = 'Second Life';
$string['wizard_opensimulator'] = 'OpenSimulator';
$string['wizard_moodle_course'] = 'Moodle Course';
$string['wizard_loading_courses'] = 'Loading courses...';
$string['wizard_attendance_session'] = 'Attendance Session';
$string['wizard_select_a_course_first'] = 'Select a course first';
$string['wizard_choose_a_course_and_its_attendance_session_for_avatar_l'] = 'Choose a course and its attendance session. For avatar linking only, leave the session unselected.';
$string['wizard_include_my_saved_api_key_in_the_copied_script_the_scrip'] = 'Include my saved API key in the copied script. The script will contain a private credential. Only use this option for an object you control.';
$string['wizard_prepare_kiosk_script'] = 'Prepare Kiosk Script';
$string['wizard_copy_kiosk_script'] = 'Copy Kiosk Script';
$string['wizard_prepared_lsl_script'] = 'Prepared LSL script';
$string['wizard_next_step'] = 'Next step:';
$string['wizard_copy_the_prepared_script_into_a_new_script_in_the_conte'] = 'Copy the prepared script into a new script in the Content tab of your kiosk object. Follow Getting Started above to authorize the kiosk and verify the connection.';
$string['wizard_opensimulator_requires_a_compatible_scripting_engine_an'] = 'OpenSimulator requires a compatible scripting engine and permission for outbound HTTPS requests. Platform compatibility must be verified on the target grid.';
$string['wizardmsg_selectcourse'] = 'Select a Moodle course first.';
$string['wizardmsg_loadcontent'] = 'Loading course content...';
$string['wizardmsg_nocompletionitems'] = 'No completion-enabled activities or resources found.';
$string['wizardmsg_completionerror'] = 'Unable to load course completion information.';
$string['wizardmsg_selectitems'] = 'Select Moodle Items';
$string['wizardmsg_selectall'] = 'Select All';
$string['wizardmsg_clearselection'] = 'Clear Selection';
$string['wizardmsg_noitems'] = 'No items selected';
$string['wizardmsg_noeligibleitems'] = 'No eligible items found in this course.';
$string['wizardmsg_loadingitems'] = 'Loading Moodle items...';
$string['wizardmsg_attendanceerror'] = 'Attendance sessions could not be loaded.';
$string['wizardmsg_activitieserror'] = 'Activities and resources could not be loaded.';
$string['wizardmsg_courseerror'] = 'Could not load Moodle courses. Refresh the page.';
$string['wizardmsg_loadsessions'] = 'Loading sessions...';
$string['wizardmsg_linkonly'] = 'Avatar linking only (no attendance session)';
$string['wizardmsg_nosessions'] = 'This course has no attendance sessions.';
$string['wizardmsg_sessionerror'] = 'Could not load attendance sessions.';
$string['wizardmsg_invalidsession'] = 'Enter a valid nonnegative session ID.';
$string['wizardmsg_copyfallback'] = 'Script selected. Use Command+C or Ctrl+C to copy.';
$string['wizardmsg_configchanged'] = 'Configuration changed. Prepare the script again.';
$string['objectpair_heading'] = 'Register Object: {$a}';
$string['objectpair_code'] = 'Pairing code: {$a} (expires in 10 minutes)';
$string['objectpair_secret'] = 'Object credential (copy now; shown once): {$a}';
$string['objectpair_world'] = 'Virtual world';
$string['objectpair_grid'] = 'Grid';
$string['objectpair_region'] = 'Region';
$string['objectpair_locationhelp'] = 'The virtual world and grid are determined automatically from the learning station location.';
$string['objectpair_invalidlocation'] = 'Invalid virtual world station location';
$string['objectpair_uuid'] = 'Object UUID';
$string['objectpair_httpsrequired'] = 'HTTPS is required for object credential management';
$string['kiosksecretconfirmreplace'] = 'An existing API secret is configured. Confirm replacement before continuing.';
$string['apikeysavehelp'] = 'Generate and copy a new key before clicking Save changes. A saved key is never replaced merely by viewing this page.';
$string['serviceinvalidcourse'] = 'Invalid course';
$string['servicecoursenotfound'] = 'Course not found';
$string['servicemanualcompletion'] = 'Manual completion';
$string['serviceautomaticcompletion'] = 'Automatic completion using Moodle conditions';
$string['settingsheading'] = 'SLBridge (Simulator Learning Bridge)';
$string['settingsapiendpoint'] = 'API Endpoint URL';
$string['settingsapikey'] = 'API Key';
$string['settingsapikeydesc'] = 'Generate, view, copy, or replace the secure kiosk API key.';
$string['settingsobjectuuid'] = 'Authorized kiosk object UUID';
$string['settingsobjectuuiddesc'] = 'Enter the UUID of the trusted Second Life kiosk object.';
$string['settingskioskplatform'] = 'Authorized kiosk platform';
$string['settingskioskplatformdesc'] = 'Select the virtual world containing the authorized kiosk object.';
$string['settingskioskgrid'] = 'Authorized kiosk grid';
$string['settingskioskgriddesc'] = 'For Second Life use agni. For OpenSimulator enter the grid hostname and optional port, for example grid.example.org:8002.';
$string['wizardmsg_catalogheading'] = 'Moodle Activities and Resources';
$string['wizardmsg_cataloghelp'] = 'Completion-enabled activities and resources in the selected Moodle course. Moodle retains control of completion conditions and course completion.';
$string['wizardmsg_viewcontent'] = 'Select a Moodle course to view its content.';
$string['wizardmsg_completiondisabled'] = 'Activity completion tracking is not enabled for this course.';
$string['wizardmsg_pickerhelp'] = 'Choose one or more attendance sessions, activities, resources, or course completion items.';
$string['wizardmsg_pickitems'] = 'Select Moodle items';
$string['wizardmsg_recordingnotice'] = 'Selecting items does not override Moodle completion conditions. Multi-item recording is not yet enabled.';
$string['wizardmsg_attendancegroup'] = 'Attendance Sessions';
$string['wizardmsg_activitygroup'] = 'Activities and Resources';
$string['wizardmsg_coursegroup'] = 'Course Completion';
$string['wizardmsg_coursecompletion'] = 'Course completion';
$string['wizardmsg_active'] = ' (Active)';
$string['wizardmsg_multirecording'] = 'Multiple Moodle items can be selected, but recording them requires the next SLBridge API implementation.';
$string['wizardmsg_choosecourse'] = 'Select a Moodle course';
$string['wizardmsg_noattendance'] = 'No SLBridge attendance sessions exist yet. You can still prepare a kiosk for avatar linking.';
$string['wizardmsg_courseloadfailed'] = 'Unable to load courses';
$string['wizardmsg_sessionloadfailed'] = 'Unable to load sessions';
$string['wizardmsg_includekey'] = 'Select the option to include your saved API key before preparing a ready-to-use kiosk script. Only do this for an object you own and control.';
$string['wizardmsg_savedkeyrequired'] = 'A valid saved API key is required. Save your key in Moodle first.';
$string['wizardmsg_scriptcopied'] = 'Script copied. Paste it into a new script in the Contents tab of your kiosk object.';
$string['wizardmsg_founditems'] = 'Completion-enabled activities and resources found: {$a}';
$string['wizardmsg_selectedcount'] = 'Moodle items selected: {$a}';
$string['wizardmsg_preparedplatform'] = 'Script prepared for {$a}. Review it, then click Copy Kiosk Script.';
$string['wizardmsg_privatekeywarning'] = 'Warning: the script contains your private API key.';
$string['wizardmsg_addkeyprivately'] = 'Add your API key privately before activating the kiosk.';

$string['apiresponse_activation_failed'] = 'Activation failed';
$string['apiresponse_awaiting_teacher_approval'] = 'Awaiting teacher approval';
$string['apiresponse_invalid_activation_request'] = 'Invalid activation request';
$string['apiresponse_invalid_object_identity'] = 'Invalid object identity';
$string['apiresponse_invalid_pairing_code'] = 'Invalid pairing code';
$string['apiresponse_invalid_request_size'] = 'Invalid request size';
$string['apiresponse_object_activated'] = 'Object activated';
$string['apiresponse_object_identity_mismatch'] = 'Object identity mismatch';
$string['apiresponse_pairing_unavailable'] = 'Pairing unavailable';
$string['apiresponse_service_busy'] = 'Service busy';
$string['apiresponse_station_visit_recorded'] = 'Station visit recorded';
$string['apiresponse_too_many_attempts'] = 'Too many attempts';
$string['apiresponse_too_many_pairing_attempts'] = 'Too many pairing attempts';
$string['apiresponse_unsupported_object_action'] = 'Unsupported object action';
$string['apiresponse_visit_not_eligible'] = 'Visit not eligible';

$string['privacy:metadata:local_slbridge_station'] = 'Shared course learning station configuration.';
$string['privacy:metadata:local_slbridge_object'] = 'Registered virtual world objects and protected authentication credentials.';
$string['privacy:metadata:local_slbridge_pairing'] = 'Temporary requests to register virtual world objects.';
$string['privacy:metadata:stationname'] = 'The configured learning station name.';
$string['privacy:metadata:stationlocation'] = 'The configured virtual world location of a learning station.';
$string['privacy:metadata:coursemoduleid'] = 'The associated Moodle course module identifier.';
$string['privacy:metadata:assessment'] = 'The configured assessment method.';
$string['privacy:metadata:maxgrade'] = 'The configured maximum grade.';
$string['privacy:metadata:enabled'] = 'Whether the configuration or object is enabled.';
$string['privacy:metadata:timecreated'] = 'The record creation time.';
$string['privacy:metadata:timemodified'] = 'The record modification time.';
$string['privacy:metadata:credentialhash'] = 'A protected object credential hash.';
$string['privacy:metadata:credentialenc'] = 'An encrypted object authentication credential.';
$string['privacy:metadata:objectstatus'] = 'The registration status of the virtual world object.';
$string['privacy:metadata:pairingcodehash'] = 'A hashed temporary object pairing code.';
$string['taskcleanupexpiredrequests'] = 'Clean up expired SLBridge requests';

$string['linkerror1'] = 'Avatar linking is busy. Please try again.';
$string['linkerror2'] = 'Invalid or expired challenge';
$string['linkerror3'] = 'Invalid avatar platform or grid';
$string['linkerror4'] = 'This avatar is already linked';
$string['linkpagetitle'] = 'SLBridge Virtual World Avatar Linking';
$string['linksuccessnotice'] = 'Avatar linked successfully.';
$string['linkparagraph7'] = 'Generate a one-time code in Moodle Preferences. Enter it once in your Second Life or OpenSimulator kiosk, then return to Moodle to confirm your avatar. Codes expire after 10 minutes. Once confirmed, your avatar remains linked for future visits. You do not need another code unless the connection is revoked.';
$string['linkparagraph8'] = 'One-time linking code: ';
$string['linkparagraph9'] = 'Pending avatar: ';
$string['mylinkedavatars'] = 'My linked avatars';
$string['linkremainingerror1'] = 'Avatar verification kiosk is no longer authorized.';

$string['clipboardcopied'] = 'Copied successfully.';
$string['clipboardfallback'] = 'The text is selected. Press Command+C on Mac or Ctrl+C on Windows to copy it.';
$string['copycoursekioskscript'] = 'Copy Kiosk Script';
$string['copyavatarlinkcode'] = 'Copy Linking Code';
$string['avatarlinkpurpose'] = 'Connecting your avatar allows Moodle to recognise you when you participate in virtual world learning activities. You do not need a new Moodle account.';
$string['avatarlinksteps'] = '1. Generate your personal linking code below. 2. Click Copy Linking Code. 3. Return to your virtual world viewer, touch the SLBridge kiosk and select Link Avatar. 4. Paste your code and submit it. 5. Return here, check your connection and confirm your avatar.';
$string['avatarlinkcodeinstructions'] = 'Your personal code is ready. Copy it and paste it into the Link Avatar dialog in your virtual world viewer. The code expires after 10 minutes. Never share it with anyone.';
$string['avatarlinkcheck'] = 'Check My Connection';
$string['avatarlinkwaiting'] = 'Waiting for your virtual world kiosk. After submitting your code in the viewer, click Check My Connection below.';
$string['avatarlinkpending'] = 'Your avatar has been received. Confirm the avatar below to complete your connection.';
$string['avatarlinkreturncourse'] = 'Return to Course';
$string['avatarlinkmycourses'] = 'Return to My Courses';
$string['avatarlinkgenerate'] = 'Generate Linking Code';
$string['avatarlinkconfirm'] = 'Confirm My Avatar';
$string['avatarlinkconfirmed'] = 'Your avatar is successfully connected to Moodle. You can now return to your course.';
$string['coursekioskcopyhelp'] = 'Click Copy Kiosk Script. In your virtual world viewer, edit an object you own, open its Contents tab, create a new script and replace its contents with the copied script. Save the script.';
$string['coursekioskpairhelp'] = 'Next, generate a pairing code on this page. Touch your object in the virtual world and select Pair Object. Paste the pairing code. Return to Moodle and confirm the object. Follow the remaining credential and activation instructions.';

$string['kioskactiveconfirmed'] = 'Your learning station kiosk is active.';
$string['kioskreadytoactivate'] = 'Your kiosk is ready for activation';
$string['kioskcredentialready'] = 'Object approved and credential configured. You do not need another pairing code.';
$string['copyconfiguredkiosk'] = 'Copy Configured Kiosk Script';
$string['kioskactivationinstructions'] = 'Replace the entire existing script in your virtual world object with the configured script. Save it, touch the object and select Activate. Then return here and check activation.';
$string['kioskcredentialprivate'] = 'This script contains a private object credential. Keep the script private and do not share it with participants.';
$string['checkkioskactivation'] = 'Check Kiosk Activation';
$string['returnlearningstations'] = 'Return to Learning Stations';

$string['teacherdashboard'] = 'SLBridge Teacher Dashboard';
$string['teacherdashboardintro'] = 'Manage your virtual world learning stations, kiosks and participation from one place.';
$string['dashboardstationcount'] = 'Learning stations';
$string['dashboardactivecount'] = 'Active kiosks';
$string['dashboardpendingcount'] = 'Pending objects';
$string['dashboardstations'] = 'Learning Stations';
$string['dashboardstationshelp'] = 'View and manage your virtual world learning stations.';
$string['dashboardaddstation'] = 'Add Learning Station';
$string['dashboardaddstationhelp'] = 'Create a learning location in Second Life or OpenSimulator.';
$string['dashboardworldsettings'] = 'Virtual World Settings';
$string['dashboardworldsettingshelp'] = 'Choose the virtual worlds supported by this course.';
$string['dashboardattendance'] = 'Attendance Sessions';
$string['dashboardattendancehelp'] = 'Manage course attendance sessions and review attendance records.';
$string['dashboardtestavatar'] = 'Test My Avatar Connection';
$string['dashboardtestavatarhelp'] = 'Connect your own avatar and experience the participant workflow.';
$string['dashboardkiosks'] = 'Learning Station Kiosks';
$string['dashboardstationdisabled'] = 'This learning station is disabled.';
$string['dashboardstationactive'] = 'This learning station has an active kiosk.';
$string['dashboardstationnotactive'] = 'This learning station does not have an active kiosk yet.';
$string['dashboardobjectsummary'] = 'Active kiosks: {$a->active}. Pending objects: {$a->pending}.';
$string['dashboardmanagekiosk'] = 'Manage Kiosk';

$string['updateactivekiosk'] = 'Update Existing Kiosk';
$string['updateactivekioskhelp'] = 'Update your existing kiosk without registering it again. Your current object connection and credential will be preserved.';
$string['prepareupdatedkiosk'] = 'Prepare Updated Kiosk Script';
$string['copyupdatedkiosk'] = 'Copy Updated Kiosk Script';
$string['updatedkioskready'] = 'Your updated script is ready. Copy it and replace the existing script inside your virtual world kiosk. Save the script and touch the kiosk. You do not need to pair or activate it again.';
$string['updatedkioskprivate'] = 'This script contains a private object credential. Do not share it with participants or publish it.';
$string['updatecredentialmissing'] = 'The existing object credential is unavailable.';

$string['prepareconfiguredkiosk'] = 'Prepare Configured Kiosk Script';
