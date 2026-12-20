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
 * SLBridge source file (link.php).
 *
 * @package    local_slbridge
 * @copyright  2026 Nellie Deutsch
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once(__DIR__ . '/clipboard.php');

$courseid = optional_param('courseid', 0, PARAM_INT);
$returncourse = null;

if ($courseid > 1) {
    $returncourse = $DB->get_record(
        'course',
        ['id' => $courseid]
    );
}
if (!isloggedin() || isguestuser()) {
    $loginreturnurl = new moodle_url('/local/slbridge/link.php');

    if ($returncourse) {
        $loginreturnurl->param('courseid', $returncourse->id);
    }

    $SESSION->wantsurl = $loginreturnurl->out(false);

    redirect(new moodle_url('/login/index.php'));
}

require_login();

if ($returncourse &&
    !can_access_course($returncourse, $USER)) {
    $returncourse = null;
}

$linkurl = new moodle_url('/local/slbridge/link.php');

if ($returncourse) {
    $linkurl->param('courseid', $returncourse->id);
}

$PAGE->set_url($linkurl);
$PAGE->set_cacheable(false);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_title(get_string('linkpagetitle', 'local_slbridge'));
$PAGE->set_heading(get_string('linkpagetitle', 'local_slbridge'));
$now = time();
$notice = '';
$code = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    optional_param('generate', 0, PARAM_BOOL)) {
 require_sesskey();
 $DB->delete_records('local_slbridge_chal', ['userid'=>$USER->id]);
 $code = strtoupper(bin2hex(random_bytes(6)));
 $DB->insert_record('local_slbridge_chal', (object)['userid'=>$USER->id,'codehash'=>hash('sha256',$code),'expiresat'=>$now+600,'usedat'=>0,'grid'=>'','avataruuid'=>'','avatarname'=>'','objectuuid'=>'']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    optional_param('confirm', 0, PARAM_BOOL)) {
 require_sesskey();
 $challengeid = required_param('challengeid', PARAM_INT);
 $lockfactory = \core\lock\lock_config::get_lock_factory('local_slbridge');
 $lock = $lockfactory->get_lock('avatar_link_confirmation', 10);
 if (!$lock) {
  throw new \moodle_exception('linkerror1', 'local_slbridge');
 }
 try {
 $transaction = $DB->start_delegated_transaction();
 $challenge = $DB->get_record('local_slbridge_chal', ['id'=>$challengeid,'userid'=>$USER->id], '*', MUST_EXIST);
 if ($challenge->expiresat < time() || $challenge->usedat || !local_slbridge_uuid_valid($challenge->avataruuid)) {
  throw new \moodle_exception('linkerror2', 'local_slbridge');
 }
 try {
  [$validplatform, $validgrid] =
      \local_slbridge\platform::normalize(
          (string)$challenge->platform,
          (string)$challenge->grid
      );
 } catch (\Throwable $e) {
  throw new \moodle_exception('linkerror3', 'local_slbridge');
 }
 $challenge->platform = $validplatform;
 $challenge->grid = $validgrid;

 // Revalidate the trusted kiosk before confirmation.

 $legacy = \local_slbridge\avatar_kiosk::legacy_matches(
     $challenge->objectuuid,
     $validplatform,
     $validgrid
 );

 if (!$legacy) {
     $kiosk = \local_slbridge\avatar_kiosk::registered(
         $challenge->objectuuid,
         $validplatform,
         $validgrid
     );

     if (!$kiosk ||
         !\local_slbridge\avatar_kiosk::eligible(
             $kiosk,
             (int)$USER->id
         )) {
         throw new \moodle_exception('linkremainingerror1', 'local_slbridge');
     }
 }

if ($DB->record_exists('local_slbridge_link', ['avataruuid'=>$challenge->avataruuid,'platform'=>$challenge->platform,'grid'=>$challenge->grid,'revokedat'=>0])) {
  throw new \moodle_exception('linkerror4', 'local_slbridge');
 }
 // Preserve existing verified avatar connections.
 $DB->insert_record('local_slbridge_link',(object)['userid'=>$USER->id,'avataruuid'=>$challenge->avataruuid,'avatarname'=>$challenge->avatarname,'platform'=>$challenge->platform,'grid'=>$challenge->grid,'verifiedat'=>time(),'revokedat'=>0]);
 $DB->set_field('local_slbridge_chal','usedat',time(),['id'=>$challengeid]);
 $transaction->allow_commit();
 $notice = get_string('avatarlinkconfirmed', 'local_slbridge');
 } finally {
  $lock->release();
 }
}

$PAGE->requires->js_call_amd(
    'local_slbridge/clipboard',
    'init'
);

echo $OUTPUT->header();
echo html_writer::tag(
    'p',
    get_string('avatarlinkpurpose', 'local_slbridge')
);

echo $OUTPUT->notification(
    get_string('avatarlinksteps', 'local_slbridge'),
    'info'
);
if ($notice) { echo $OUTPUT->notification($notice, 'success'); }
$links = $DB->get_records(
    'local_slbridge_link',
    [
        'userid' => $USER->id,
        'revokedat' => 0
    ],
    'id DESC'
);

if ($links) {
    echo html_writer::tag('h3', get_string('mylinkedavatars', 'local_slbridge'));

    foreach ($links as $link) {
        $platform = $link->platform === 'secondlife'
            ? get_string('worldsecondlife', 'local_slbridge')
            : ($link->platform === 'opensim'
                ? get_string('worldopensim', 'local_slbridge')
                : get_string('legacyconnection', 'local_slbridge'));

        $description = $link->avatarname .
            ' (' . $link->avataruuid . ')' .
            ' | ' . $platform .
            ' | ' . get_string('linkgridlabel', 'local_slbridge') . ' ' . $link->grid;

        echo html_writer::tag('p', s($description));
    }
}

if ($code) {
    echo $OUTPUT->notification(
        get_string('avatarlinkcodeinstructions', 'local_slbridge'),
        'info'
    );

    echo local_slbridge_clipboard(
        'slbridge-personal-code',
        $code,
        get_string('copyavatarlinkcode', 'local_slbridge')
    );
}

echo html_writer::start_tag('form', [
    'method' => 'post',
    'action' => $linkurl->out(false),
    'class' => 'mb-3',
]);

echo html_writer::empty_tag('input', [
    'type' => 'hidden',
    'name' => 'sesskey',
    'value' => sesskey(),
]);

echo html_writer::tag(
    'button',
    get_string('avatarlinkgenerate', 'local_slbridge'),
    [
        'type' => 'submit',
        'name' => 'generate',
        'value' => 1,
        'class' => 'btn btn-primary',
    ]
);

echo html_writer::end_tag('form');

$pending = $DB->get_records_select('local_slbridge_chal','userid = :uid AND usedat = 0 AND expiresat >= :now AND avataruuid <> :empty',['uid'=>$USER->id,'now'=>time(),'empty'=>''], 'id DESC');
if ($pending) {
    echo $OUTPUT->notification(
        get_string('avatarlinkpending', 'local_slbridge'),
        'success'
    );
} else if (!$notice && $DB->record_exists_select(
    'local_slbridge_chal',
    'userid = :uid AND usedat = 0 AND expiresat >= :now',
    ['uid' => $USER->id, 'now' => time()]
)) {
    echo $OUTPUT->notification(
        get_string('avatarlinkwaiting', 'local_slbridge'),
        'info'
    );
}

foreach ($pending as $ch) {
 $pendingdescription = $ch->avatarname .
     ' (' . $ch->avataruuid . ')' .
     ' | ' . get_string('linkplatformlabel', 'local_slbridge') . ' ' . get_string(
         ['secondlife' => 'worldsecondlife', 'opensim' => 'worldopensim'][$ch->platform] ?? 'legacyconnection', 'local_slbridge'
     ) .
     ' | ' . get_string('linkgridlabel', 'local_slbridge') . ' ' . $ch->grid;

 echo html_writer::tag(
     'p',
     get_string('linkparagraph9', 'local_slbridge') . s($pendingdescription)
 );
 echo '<form method="post"><input type="hidden" name="sesskey" value="'.s(sesskey()).'"><input type="hidden" name="challengeid" value="'.(int)$ch->id.'"><button class="btn btn-success" type="submit" name="confirm" value="1">'.s(get_string('avatarlinkconfirm', 'local_slbridge')).'</button></form>';
}
echo html_writer::start_div('d-flex flex-wrap gap-2 mt-4');

echo html_writer::link(
    $linkurl,
    get_string('avatarlinkcheck', 'local_slbridge'),
    ['class' => 'btn btn-primary']
);

if ($returncourse) {
    $returnurl = new moodle_url(
        '/course/view.php',
        ['id' => $returncourse->id]
    );
    $returnlabel = get_string(
        'avatarlinkreturncourse',
        'local_slbridge'
    );
} else {
    $returnurl = new moodle_url('/my/courses.php');
    $returnlabel = get_string(
        'avatarlinkmycourses',
        'local_slbridge'
    );
}

echo html_writer::link(
    $returnurl,
    $returnlabel,
    ['class' => 'btn btn-secondary']
);

echo html_writer::end_div();

echo $OUTPUT->footer();
