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
 * Term form for adding/editing terms.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once($CFG->libdir.'/formslib.php');

/**
 * Term form class.
 */
class local_term_management_term_form extends moodleform {

    /**
     * Define the form.
     */
    public function definition() {
        $mform = $this->_form;
        $term = $this->_customdata['term'] ?? null;

        // Hidden field for ID (when editing).
        if ($term) {
            $mform->addElement('hidden', 'id');
            $mform->setType('id', PARAM_INT);
        }

        // Term name.
        $mform->addElement('text', 'name', get_string('term_name', 'local_term_management'), 
                          array('size' => 50));
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('error_name_required', 'local_term_management'), 'required', null, 'client');
        $mform->addHelpButton('name', 'term_name', 'local_term_management');

        // Term code.
        $mform->addElement('text', 'code', get_string('term_code', 'local_term_management'), 
                          array('size' => 20));
        $mform->setType('code', PARAM_ALPHANUMEXT);
        $mform->addRule('code', get_string('error_code_required', 'local_term_management'), 'required', null, 'client');
        $mform->addHelpButton('code', 'term_code', 'local_term_management');

        // Description.
        $mform->addElement('textarea', 'description', get_string('description', 'local_term_management'), 
                          array('rows' => 4, 'cols' => 50));
        $mform->setType('description', PARAM_TEXT);

        // Start date.
        $mform->addElement('date_selector', 'startdate', get_string('start_date', 'local_term_management'));
        $mform->addRule('startdate', null, 'required', null, 'client');
        $mform->setDefault('startdate', time());

        // Duration in months (instead of end date).
        $mform->addElement('text', 'duration_months', get_string('duration_months', 'local_term_management'), 
                          array('size' => 10));
        $mform->setType('duration_months', PARAM_INT);
        $mform->addRule('duration_months', get_string('error_duration_required', 'local_term_management'), 'required', null, 'client');
        $mform->setDefault('duration_months', get_config('local_term_management', 'default_duration') ?: 3);
        $mform->addHelpButton('duration_months', 'duration_months', 'local_term_management');

        // End date will be calculated automatically
        $mform->addElement('static', 'enddate_display', get_string('end_date_calculated', 'local_term_management'), 
                          '<span id="calculated_enddate">' . get_string('will_be_calculated', 'local_term_management') . '</span>');

        // Status.
        $statusoptions = local_term_management_get_status_options();
        $mform->addElement('select', 'status', get_string('status', 'local_term_management'), $statusoptions);
        $mform->setDefault('status', 'draft');

        // Sort order.
        $mform->addElement('text', 'sortorder', get_string('sortorder', 'local_term_management'), array('size' => 10));
        $mform->setType('sortorder', PARAM_INT);
        $mform->setDefault('sortorder', local_term_management_get_next_sortorder());

        // Submit buttons.
        $this->add_action_buttons(true, get_string('savechanges'));
    }

    /**
     * Form validation.
     *
     * @param array $data Array of form data
     * @param array $files Array of uploaded files
     * @return array Array of errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        // Check if code is unique.
        $excludeid = isset($data['id']) ? $data['id'] : 0;
        if (!local_term_management_is_code_unique($data['code'], $excludeid)) {
            $errors['code'] = get_string('error_code_exists', 'local_term_management');
        }

        // Validate duration months.
        if (isset($data['duration_months'])) {
            if ($data['duration_months'] < 1) {
                $errors['duration_months'] = get_string('error_duration_invalid', 'local_term_management');
            }
            if ($data['duration_months'] > 12) {
                $errors['duration_months'] = get_string('error_duration_too_long', 'local_term_management');
            }
        }

        return $errors;
    }
}
