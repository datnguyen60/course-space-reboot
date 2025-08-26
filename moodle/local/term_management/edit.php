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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Term Management - Edit/Add term page.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('lib.php');
require_once('classes/form/term_form.php');

// Parameters.
$id = optional_param('id', 0, PARAM_INT);

// Check access.
require_login();
$context = context_system::instance();
require_capability('local/term_management:manage', $context);

// Get term if editing.
$term = null;
if ($id) {
    $term = local_term_management_get_term($id);
    if (!$term) {
        throw new moodle_exception('error_term_not_found', 'local_term_management');
    }
}

// Set up page.
$baseurl = new moodle_url('/local/term_management/index.php');
$PAGE->set_url('/local/term_management/edit.php', array('id' => $id));
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');

if ($term) {
    $title = get_string('edit_term', 'local_term_management');
    $heading = get_string('edit_term', 'local_term_management') . ': ' . format_string($term->name);
} else {
    $title = get_string('add_term', 'local_term_management');
    $heading = get_string('add_term', 'local_term_management');
}

$PAGE->set_title($title);
$PAGE->set_heading($heading);

// Breadcrumbs.
$PAGE->navbar->add(get_string('termmanagement', 'local_term_management'), $baseurl);
$PAGE->navbar->add($title);

// Initialize form.
$formdata = array('term' => $term);
$mform = new local_term_management_term_form(null, $formdata);

// Handle form submission.
if ($mform->is_cancelled()) {
    redirect($baseurl);
} else if ($data = $mform->get_data()) {
    if ($term) {
        // Update existing term.
        $data->id = $term->id;
        if (local_term_management_update_term($data)) {
            redirect($baseurl, get_string('term_updated', 'local_term_management'), null, 
                    \core\output\notification::NOTIFY_SUCCESS);
        } else {
            throw new moodle_exception('Failed to update term');
        }
    } else {
        // Create new term.
        if (local_term_management_create_term($data)) {
            redirect($baseurl, get_string('term_created', 'local_term_management'), null, 
                    \core\output\notification::NOTIFY_SUCCESS);
        } else {
            throw new moodle_exception('Failed to create term');
        }
    }
}

// Set form data if editing.
if ($term) {
    $mform->set_data($term);
}

echo $OUTPUT->header();

// echo $OUTPUT->heading($heading);

$mform->display();

echo $OUTPUT->footer();
