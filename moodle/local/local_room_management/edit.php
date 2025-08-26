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
 * Add/Edit room page for local_room_management plugin.
 *
 * @package    local_room_management
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/local/room_management/lib.php');
require_once($CFG->dirroot . '/local/room_management/classes/form/room_form.php');

// Check login and capabilities
require_login();
$context = context_system::instance();
require_capability('local/room_management:manage', $context);

// Get parameters
$id = optional_param('id', 0, PARAM_INT);

// Set up page
$PAGE->set_url('/local/room_management/edit.php', array('id' => $id));
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');

// Add CSS
$PAGE->requires->css('/local/room_management/styles.css');

// Initialize variables
$room = null;
$heading = get_string('add_room', 'local_room_management');

if ($id) {
    // Editing existing room
    $room = local_room_management_get_room($id);
    if (!$room) {
        print_error('Room not found');
    }
    $heading = get_string('edit_room', 'local_room_management');
}

$PAGE->set_title($heading);
$PAGE->set_heading($heading);

// Navigation breadcrumb
$PAGE->navbar->add(get_string('manage_rooms', 'local_room_management'), 
                  new moodle_url('/local/room_management/index.php'));
$PAGE->navbar->add($heading);

// Initialize form
$form = new room_form();

// Set form data for editing
if ($room) {
    $form->set_data($room);
}

// Handle form submission
if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/room_management/index.php'));
    
} else if ($data = $form->get_data()) {
    
    if ($id) {
        // Update existing room
        $data->id = $id;
        $success = local_room_management_update_room($data);
        
        if ($success) {
            redirect(new moodle_url('/local/room_management/index.php'), 
                    get_string('room_updated', 'local_room_management'), 
                    null, \core\output\notification::NOTIFY_SUCCESS);
        } else {
            redirect(new moodle_url('/local/room_management/edit.php', array('id' => $id)), 
                    'Error updating room. Please check if room code already exists.', 
                    null, \core\output\notification::NOTIFY_ERROR);
        }
        
    } else {
        // Create new room
        $new_id = local_room_management_create_room($data);
        
        if ($new_id) {
            redirect(new moodle_url('/local/room_management/index.php'), 
                    get_string('room_created', 'local_room_management'), 
                    null, \core\output\notification::NOTIFY_SUCCESS);
        } else {
            redirect(new moodle_url('/local/room_management/edit.php'), 
                    'Error creating room. Please check if room code already exists.', 
                    null, \core\output\notification::NOTIFY_ERROR);
        }
    }
}

// Output starts here
echo $OUTPUT->header();

// Page header
echo '<div class="room-edit-header">';
echo '<div class="d-flex justify-content-between align-items-center">';
echo '<h2>' . $heading . '</h2>';
echo '<a href="' . new moodle_url('/local/room_management/index.php') . '" class="btn btn-secondary">';
echo '<i class="fa fa-arrow-left"></i> ' . get_string('back');
echo '</a>';
echo '</div>';
echo '</div>';

// Form container
echo '<div class="room-form-container">';
echo '<div class="card">';
echo '<div class="card-body">';

// Display form
$form->display();

echo '</div>'; // card-body
echo '</div>'; // card
echo '</div>'; // container

// Add custom CSS for form styling
echo '<style>
.room-edit-header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #dee2e6;
}

.room-form-container {
    max-width: 800px;
    margin: 0 auto;
}

.card {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-body {
    padding: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}

.form-control {
    border-radius: 4px;
    border: 1px solid #ced4da;
    padding: 8px 12px;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    outline: none;
}

.form-check {
    padding-left: 1.25rem;
    margin-bottom: 8px;
}

.form-check-input {
    margin-left: -1.25rem;
    margin-top: 4px;
}

.form-check-label {
    color: #495057;
    cursor: pointer;
}

.btn-group {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #dee2e6;
}

.btn {
    border-radius: 4px;
    padding: 8px 16px;
    font-weight: 500;
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.text-danger {
    color: #dc3545 !important;
    font-size: 14px;
    margin-top: 5px;
}

fieldset {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 20px;
}

fieldset legend {
    font-size: 16px;
    font-weight: 600;
    color: #495057;
    width: auto;
    padding: 0 10px;
    margin-bottom: 0;
    border: none;
}

@media (max-width: 768px) {
    .room-form-container {
        margin: 0 10px;
    }
    
    .card-body {
        padding: 15px;
    }
    
    .room-edit-header .d-flex {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    
    .room-edit-header h2 {
        margin-bottom: 0;
        text-align: center;
    }
}
</style>';

echo $OUTPUT->footer();
