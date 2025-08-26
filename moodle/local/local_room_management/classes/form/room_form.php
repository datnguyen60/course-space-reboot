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
 * Room form class for local_room_management plugin.
 *
 * @package    local_room_management
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class room_form extends moodleform {

    protected function definition() {
        $mform = $this->_form;
        
        // Room basic information
        $mform->addElement('header', 'roominfo', get_string('room_management', 'local_room_management'));
        
        // Room code (required)
        $mform->addElement('text', 'room_code', get_string('room_code', 'local_room_management'), 
                          array('size' => 20, 'maxlength' => 20));
        $mform->setType('room_code', PARAM_ALPHANUMEXT);
        $mform->addRule('room_code', get_string('error_room_code_required', 'local_room_management'), 'required', null, 'client');
        $mform->addHelpButton('room_code', 'room_code', 'local_room_management');
        
        // Room name (required)
        $mform->addElement('text', 'room_name', get_string('room_name', 'local_room_management'), 
                          array('size' => 50, 'maxlength' => 255));
        $mform->setType('room_name', PARAM_TEXT);
        $mform->addRule('room_name', get_string('error_room_name_required', 'local_room_management'), 'required', null, 'client');
        
        // Capacity (required)
        $mform->addElement('text', 'capacity', get_string('capacity', 'local_room_management'), 
                          array('size' => 10, 'maxlength' => 3));
        $mform->setType('capacity', PARAM_INT);
        $mform->addRule('capacity', get_string('error_capacity_required', 'local_room_management'), 'required', null, 'client');
        $mform->addRule('capacity', get_string('error_capacity_positive', 'local_room_management'), 'numeric', null, 'client');
        $mform->setDefault('capacity', 30);
        
        // Location
        $mform->addElement('text', 'location', get_string('location', 'local_room_management'), 
                          array('size' => 50, 'maxlength' => 255));
        $mform->setType('location', PARAM_TEXT);
        
        // Floor
        $mform->addElement('text', 'floor', 'Floor', array('size' => 5, 'maxlength' => 3));
        $mform->setType('floor', PARAM_INT);
        
        // Room type
        $room_types = local_room_management_get_room_types();
        $mform->addElement('select', 'room_type', 'Room Type', $room_types);
        $mform->setDefault('room_type', 'classroom');
        
        // Status
        $status_options = local_room_management_get_status_options();
        $mform->addElement('select', 'status', get_string('status', 'local_room_management'), $status_options);
        $mform->setDefault('status', 'active');
        
        // Equipment section
        $mform->addElement('header', 'equipment_header', get_string('equipment', 'local_room_management'));
        
        $equipment_types = local_room_management_get_equipment_types();
        $equipment_options = array();
        foreach ($equipment_types as $key => $label) {
            $equipment_options[] = $mform->createElement('checkbox', $key, '', $label);
        }
        $mform->addGroup($equipment_options, 'equipment', get_string('equipment', 'local_room_management'), '<br/>', false);
        
        // Description
        $mform->addElement('textarea', 'description', get_string('description', 'local_room_management'), 
                          array('rows' => 4, 'cols' => 50));
        $mform->setType('description', PARAM_TEXT);
        
        // Booking notes
        $mform->addElement('textarea', 'booking_notes', get_string('booking_notes', 'local_room_management'), 
                          array('rows' => 3, 'cols' => 50));
        $mform->setType('booking_notes', PARAM_TEXT);
        
        // Hidden fields
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);
        
        // Action buttons
        $this->add_action_buttons();
    }

    public function validation($data, $files) {
        global $DB;
        
        $errors = parent::validation($data, $files);
        
        // Check for duplicate room code
        $conditions = array('room_code' => $data['room_code']);
        if (!empty($data['id'])) {
            // Exclude current record when editing
            $existing = $DB->get_record('local_room_management_rooms', $conditions);
            if ($existing && $existing->id != $data['id']) {
                $errors['room_code'] = get_string('error_room_code_exists', 'local_room_management');
            }
        } else {
            // Check for new record
            if ($DB->record_exists('local_room_management_rooms', $conditions)) {
                $errors['room_code'] = get_string('error_room_code_exists', 'local_room_management');
            }
        }
        
        // Validate capacity
        if (!empty($data['capacity'])) {
            if (!is_numeric($data['capacity']) || $data['capacity'] <= 0) {
                $errors['capacity'] = get_string('error_capacity_positive', 'local_room_management');
            }
        }
        
        return $errors;
    }

    public function set_data($data) {
        if (is_object($data)) {
            // Handle equipment array
            if (!empty($data->equipment)) {
                if (is_string($data->equipment)) {
                    $equipment_array = json_decode($data->equipment, true);
                    if (is_array($equipment_array)) {
                        foreach ($equipment_array as $equipment) {
                            $data->{'equipment[' . $equipment . ']'} = 1;
                        }
                    }
                }
            }
        }
        
        parent::set_data($data);
    }

    public function get_data() {
        $data = parent::get_data();
        
        if ($data) {
            // Process equipment checkboxes
            $equipment_array = array();
            if (!empty($data->equipment)) {
                foreach ($data->equipment as $key => $value) {
                    if (!empty($value)) {
                        $equipment_array[] = $key;
                    }
                }
            }
            $data->equipment = $equipment_array;
        }
        
        return $data;
    }
}
