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
 * SLBridge source file (sessions.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


require_once(__DIR__ . '/../../config.php');
$courseid = required_param('courseid', PARAM_INT);
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
require_capability('local/slbridge:manage',$context);
$PAGE->set_url(new moodle_url('/local/slbridge/sessions.php',['courseid'=>$courseid]));
$PAGE->set_context($context);
$PAGE->set_title(get_string('sessionpagetitle', 'local_slbridge'));
$PAGE->set_heading(get_string('sessionpageheading', 'local_slbridge', format_string($course->fullname)));
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    optional_param('create', 0, PARAM_BOOL)) {
 require_sesskey();
 $title = required_param('title',PARAM_TEXT);
 $starts = required_param('starts',PARAM_INT);
 $ends = required_param('ends',PARAM_INT);
 $region = optional_param('region','',PARAM_TEXT);
 if ($starts >= $ends || $ends - $starts > 86400 || $ends < time()) { throw new moodle_exception('invalidsessiontimes', 'local_slbridge'); }
 $DB->insert_record('local_slbridge_session',(object)['courseid'=>$courseid,'teacherid'=>$USER->id,'title'=>$title,'starts'=>$starts,'ends'=>$ends,'region'=>$region]);
 redirect(new moodle_url('/local/slbridge/sessions.php',['courseid'=>$courseid]));
}
echo $OUTPUT->header();
echo html_writer::tag('p',get_string('sessioninstructions', 'local_slbridge'));
echo '<form method="post"><input type="hidden" name="courseid" value="'.(int)$courseid.'"><input type="hidden" name="sesskey" value="'.s(sesskey()).'"><input type="hidden" name="create" value="1">';
echo s(get_string('sessiontitle', 'local_slbridge')) . ' <input name="title" required maxlength="255"> ' . s(get_string('sessionstart', 'local_slbridge')) . ' <input type="number" name="starts" value="'.(time()-60).'" required> ' . s(get_string('sessionend', 'local_slbridge')) . ' <input type="number" name="ends" value="'.(time()+3600).'" required> ' . s(get_string('sessionregionoptional', 'local_slbridge')) . ' <input name="region"><button type="submit">' . s(get_string('sessioncreate', 'local_slbridge')) . '</button></form>';
foreach ($DB->get_records('local_slbridge_session',['courseid'=>$courseid],'id DESC') as $session) {
 echo html_writer::tag('h3',s(get_string('sessionlisttitle', 'local_slbridge', (object)[
     'title' => $session->title, 'id' => (int)$session->id])));
 echo html_writer::tag('p',s(get_string('sessionlistdetails', 'local_slbridge', (object)[
     'start' => userdate($session->starts), 'end' => userdate($session->ends),
     'region' => $session->region])));
 $rows = $DB->get_records('local_slbridge_attend',['sessionid'=>$session->id]);
 foreach ($rows as $a) { $user = core_user::get_user($a->userid); echo html_writer::tag('p',s(fullname($user)).' | '.userdate($a->firstseen)); }
}
echo $OUTPUT->footer();
