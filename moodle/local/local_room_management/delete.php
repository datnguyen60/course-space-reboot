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
 * Delete room page for local_room_management plugin.
 *
 * @package    local_room_management
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/local/room_management/lib.php');

// Check login and capabilities
require_login();
$context = context_system::instance();
require_capability('local/room_management:delete', $context);

// Get parameters
$id = required_param('id', PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

// Get room data
$room = local_room_management_get_room($id);
if (!$room) {
    print_error('Room not found');
}

// Set up page
$PAGE->set_url('/local/room_management/delete.php', array('id' => $id));
$PAGE->set_context($context);
$PAGE->set_title(get_string('delete_room', 'local_room_management'));
$PAGE->set_heading(get_string('delete_room', 'local_room_management'));
$PAGE->set_pagelayout('admin');

// Navigation breadcrumb
$PAGE->navbar->add(get_string('manage_rooms', 'local_room_management'), 
                  new moodle_url('/local/room_management/index.php'));
$PAGE->navbar->add(get_string('delete_room', 'local_room_management'));

// Check for active bookings
$active_bookings = $DB->count_records_select('local_room_management_bookings', 
    'room_id = ? AND status != ? AND booking_date >= ?', 
    array($id, 'cancelled', date('Y-m-d')));

if ($confirm && confirm_sesskey()) {
    if ($active_bookings > 0) {
        redirect(new moodle_url('/local/room_management/index.php'), 
                'Cannot delete room with active bookings.', 
                null, \core\output\notification::NOTIFY_ERROR);
    }
    
    $success = local_room_management_delete_room($id);
    
    if ($success) {
        redirect(new moodle_url('/local/room_management/index.php'), 
                get_string('room_deleted', 'local_room_management'), 
                null, \core\output\notification::NOTIFY_SUCCESS);
    } else {
        redirect(new moodle_url('/local/room_management/index.php'), 
                'Error deleting room.', 
                null, \core\output\notification::NOTIFY_ERROR);
    }
}

// Output starts here
echo $OUTPUT->header();

// Warning if room has active bookings
if ($active_bookings > 0) {
    echo '<div class="alert alert-danger">';
    echo '<h4><i class="fa fa-exclamation-triangle"></i> Cannot Delete Room</h4>';
    echo '<p>This room has <strong>' . $active_bookings . '</strong> active booking(s) and cannot be deleted.</p>';
    echo '<p>Please cancel all active bookings before attempting to delete this room.</p>';
    echo '<div class="mt-3">';
    echo '<a href="' . new moodle_url('/local/room_management/bookings.php', array('room_id' => $id)) . '" class="btn btn-primary">';
    echo '<i class="fa fa-calendar"></i> View Bookings';
    echo '</a>';
    echo '<a href="' . new moodle_url('/local/room_management/index.php') . '" class="btn btn-secondary ml-2">';
    echo '<i class="fa fa-arrow-left"></i> Back to Rooms';
    echo '</a>';
    echo '</div>';
    echo '</div>';
} else {
    // Confirmation dialog
    echo '<div class="card">';
    echo '<div class="card-header bg-danger text-white">';
    echo '<h4 class="mb-0">';
    echo '<i class="fa fa-exclamation-triangle"></i> ' . get_string('delete_room', 'local_room_management');
    echo '</h4>';
    echo '</div>';
    
    echo '<div class="card-body">';
    echo '<p class="lead">Are you sure you want to delete this room?</p>';
    
    // Room details
    echo '<div class="room-details border p-3 mb-3">';
    echo '<h5>Room Details:</h5>';
    echo '<dl class="row">';
    echo '<dt class="col-sm-3">Room Code:</dt>';
    echo '<dd class="col-sm-9"><strong>' . s($room->room_code) . '</strong></dd>';
    
    echo '<dt class="col-sm-3">Room Name:</dt>';
    echo '<dd class="col-sm-9">' . s($room->room_name) . '</dd>';
    
    echo '<dt class="col-sm-3">Capacity:</dt>';
    echo '<dd class="col-sm-9">' . $room->capacity . ' people</dd>';
    
    echo '<dt class="col-sm-3">Location:</dt>';
    echo '<dd class="col-sm-9">' . s($room->location ?: '-') . '</dd>';
    
    echo '<dt class="col-sm-3">Status:</dt>';
    echo '<dd class="col-sm-9">';
    $status_class = 'badge-secondary';
    if ($room->status === 'active') $status_class = 'badge-success';
    else if ($room->status === 'maintenance') $status_class = 'badge-warning';
    else if ($room->status === 'inactive') $status_class = 'badge-danger';
    
    echo '<span class="badge ' . $status_class . '">';
    echo get_string('status_' . $room->status, 'local_room_management');
    echo '</span>';
    echo '</dd>';
    echo '</dl>';
    echo '</div>';
    
    echo '<div class="alert alert-warning">';
    echo '<strong>Warning:</strong> This action cannot be undone. All associated data will be permanently deleted.';
    echo '</div>';
    
    // Confirmation buttons
    echo '<div class="d-flex justify-content-between">';
    echo '<a href="' . new moodle_url('/local/room_management/index.php') . '" class="btn btn-secondary">';
    echo '<i class="fa fa-arrow-left"></i> Cancel';
    echo '</a>';
    
    $delete_url = new moodle_url('/local/room_management/delete.php', 
        array('id' => $id, 'confirm' => 1, 'sesskey' => sesskey()));
    echo '<a href="' . $delete_url . '" class="btn btn-danger">';
    echo '<i class="fa fa-trash"></i> Yes, Delete Room';
    echo '</a>';
    echo '</div>';
    
    echo '</div>'; // card-body
    echo '</div>'; // card
}

// Custom styles
echo '<style>
.room-details {
    background-color: #f8f9fa;
    border-radius: 6px;
}

.card {
    max-width: 600px;
    margin: 20px auto;
}

.btn {
    min-width: 120px;
}

.alert {
    border-radius: 6px;
}

.badge {
    font-size: 12px;
    padding: 4px 8px;
}

@media (max-width: 576px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn {
        width: 100%;
    }
}
</style>';

echo $OUTPUT->footer();
