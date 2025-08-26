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
 * View room details page for local_room_management plugin.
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
require_capability('local/room_management:view', $context);

// Get parameters
$id = required_param('id', PARAM_INT);

// Get room data
$room = local_room_management_get_room($id);
if (!$room) {
    print_error('Room not found');
}

// Set up page
$PAGE->set_url('/local/room_management/view.php', array('id' => $id));
$PAGE->set_context($context);
$PAGE->set_title(get_string('view_room', 'local_room_management'));
$PAGE->set_heading($room->room_name . ' (' . $room->room_code . ')');
$PAGE->set_pagelayout('admin');

// Add CSS
$PAGE->requires->css('/local/room_management/styles.css');

// Navigation breadcrumb
$PAGE->navbar->add(get_string('manage_rooms', 'local_room_management'), 
                  new moodle_url('/local/room_management/index.php'));
$PAGE->navbar->add(get_string('view_room', 'local_room_management'));

// Get user info for created/modified
$created_user = $DB->get_record('user', array('id' => $room->created_by), 'id, firstname, lastname');
$modified_user = $DB->get_record('user', array('id' => $room->modified_by), 'id, firstname, lastname');

// Get recent bookings for this room
$recent_bookings = $DB->get_records_sql(
    "SELECT b.*, u.firstname, u.lastname, u.email 
     FROM {local_room_management_bookings} b
     JOIN {user} u ON b.booked_by = u.id
     WHERE b.room_id = ? 
     ORDER BY b.booking_date DESC, b.start_time DESC 
     LIMIT 10", 
    array($id)
);

// Output starts here
echo $OUTPUT->header();

// Action buttons
echo '<div class="room-view-actions mb-3">';
echo '<div class="btn-group" role="group">';
echo '<a href="' . new moodle_url('/local/room_management/index.php') . '" class="btn btn-secondary">';
echo '<i class="fa fa-arrow-left"></i> ' . get_string('back');
echo '</a>';

if (has_capability('local/room_management:manage', $context)) {
    echo '<a href="' . new moodle_url('/local/room_management/edit.php', array('id' => $id)) . '" class="btn btn-primary">';
    echo '<i class="fa fa-edit"></i> ' . get_string('edit');
    echo '</a>';
}

if (has_capability('local/room_management:book', $context)) {
    echo '<a href="' . new moodle_url('/local/room_management/book.php', array('room_id' => $id)) . '" class="btn btn-success">';
    echo '<i class="fa fa-calendar-plus"></i> ' . get_string('book_room', 'local_room_management');
    echo '</a>';
}

echo '<a href="' . new moodle_url('/local/room_management/availability.php', array('room_id' => $id)) . '" class="btn btn-info">';
echo '<i class="fa fa-search"></i> ' . get_string('check_availability', 'local_room_management');
echo '</a>';
echo '</div>';
echo '</div>';

// Room details card
echo '<div class="row">';
echo '<div class="col-md-8">';

echo '<div class="card room-details-card">';
echo '<div class="card-header">';
echo '<h3 class="mb-0">';
echo '<i class="fa fa-door-open"></i> ' . s($room->room_name);
echo '</h3>';
echo '</div>';
echo '<div class="card-body">';

// Basic information
echo '<div class="row">';
echo '<div class="col-md-6">';
echo '<dl class="row">';
echo '<dt class="col-sm-4">' . get_string('room_code', 'local_room_management') . ':</dt>';
echo '<dd class="col-sm-8"><strong>' . s($room->room_code) . '</strong></dd>';

echo '<dt class="col-sm-4">' . get_string('capacity', 'local_room_management') . ':</dt>';
echo '<dd class="col-sm-8">' . $room->capacity . ' people</dd>';

echo '<dt class="col-sm-4">' . get_string('location', 'local_room_management') . ':</dt>';
echo '<dd class="col-sm-8">' . s($room->location ?: '-') . '</dd>';

if ($room->floor) {
    echo '<dt class="col-sm-4">Floor:</dt>';
    echo '<dd class="col-sm-8">' . $room->floor . '</dd>';
}

echo '<dt class="col-sm-4">Type:</dt>';
echo '<dd class="col-sm-8">' . ucfirst($room->room_type) . '</dd>';
echo '</dl>';
echo '</div>';

echo '<div class="col-md-6">';
echo '<dl class="row">';
echo '<dt class="col-sm-4">' . get_string('status', 'local_room_management') . ':</dt>';
echo '<dd class="col-sm-8">';
$status_class = 'badge-secondary';
if ($room->status === 'active') $status_class = 'badge-success';
else if ($room->status === 'maintenance') $status_class = 'badge-warning';
else if ($room->status === 'inactive') $status_class = 'badge-danger';

echo '<span class="badge ' . $status_class . '">';
echo get_string('status_' . $room->status, 'local_room_management');
echo '</span>';
echo '</dd>';

echo '<dt class="col-sm-4">Created:</dt>';
echo '<dd class="col-sm-8">' . userdate($room->time_created, '%d %B %Y, %H:%M') . '</dd>';

echo '<dt class="col-sm-4">Created by:</dt>';
echo '<dd class="col-sm-8">' . fullname($created_user) . '</dd>';

echo '<dt class="col-sm-4">Last modified:</dt>';
echo '<dd class="col-sm-8">' . userdate($room->time_modified, '%d %B %Y, %H:%M') . '</dd>';

echo '<dt class="col-sm-4">Modified by:</dt>';
echo '<dd class="col-sm-8">' . fullname($modified_user) . '</dd>';
echo '</dl>';
echo '</div>';
echo '</div>';

// Description
if (!empty($room->description)) {
    echo '<div class="mt-3">';
    echo '<h5>' . get_string('description', 'local_room_management') . '</h5>';
    echo '<p class="text-muted">' . format_text($room->description) . '</p>';
    echo '</div>';
}

// Booking notes
if (!empty($room->booking_notes)) {
    echo '<div class="mt-3">';
    echo '<h5>' . get_string('booking_notes', 'local_room_management') . '</h5>';
    echo '<div class="alert alert-info">';
    echo format_text($room->booking_notes);
    echo '</div>';
    echo '</div>';
}

echo '</div>'; // card-body
echo '</div>'; // card
echo '</div>'; // col-md-8

// Sidebar
echo '<div class="col-md-4">';

// Equipment card
echo '<div class="card mb-3">';
echo '<div class="card-header">';
echo '<h5 class="mb-0">';
echo '<i class="fa fa-tools"></i> ' . get_string('equipment', 'local_room_management');
echo '</h5>';
echo '</div>';
echo '<div class="card-body">';

if (!empty($room->equipment_array) && is_array($room->equipment_array)) {
    $equipment_types = local_room_management_get_equipment_types();
    echo '<div class="equipment-list">';
    foreach ($room->equipment_array as $equipment) {
        $label = isset($equipment_types[$equipment]) ? $equipment_types[$equipment] : ucfirst($equipment);
        echo '<span class="badge badge-light equipment-badge">';
        echo '<i class="fa fa-check-circle text-success"></i> ' . $label;
        echo '</span>';
    }
    echo '</div>';
} else {
    echo '<p class="text-muted">No equipment listed</p>';
}

echo '</div>'; // card-body
echo '</div>'; // card

// Current availability card
echo '<div class="card mb-3">';
echo '<div class="card-header">';
echo '<h5 class="mb-0">';
echo '<i class="fa fa-calendar-check"></i> Current Availability';
echo '</h5>';
echo '</div>';
echo '<div class="card-body">';

// Check if room is available now
$current_date = date('Y-m-d');
$current_time = date('H:i:s');

$current_booking = $DB->get_record_sql(
    "SELECT b.*, u.firstname, u.lastname 
     FROM {local_room_management_bookings} b
     JOIN {user} u ON b.booked_by = u.id
     WHERE b.room_id = ? 
     AND b.booking_date = ? 
     AND b.start_time <= ? 
     AND b.end_time > ?
     AND b.status != 'cancelled'",
    array($id, $current_date, $current_time, $current_time)
);

if ($current_booking) {
    echo '<div class="alert alert-warning">';
    echo '<strong>Currently Occupied</strong><br>';
    echo 'Booked by: ' . fullname($current_booking) . '<br>';
    echo 'Until: ' . date('H:i', strtotime($current_booking->end_time));
    if (!empty($current_booking->purpose)) {
        echo '<br>Purpose: ' . s($current_booking->purpose);
    }
    echo '</div>';
} else {
    echo '<div class="alert alert-success">';
    echo '<i class="fa fa-check-circle"></i> Currently Available';
    echo '</div>';
}

echo '</div>'; // card-body
echo '</div>'; // card

// Quick stats card
$today_bookings = $DB->count_records('local_room_management_bookings', 
    array('room_id' => $id, 'booking_date' => $current_date, 'status' => 'confirmed'));

$total_bookings = $DB->count_records('local_room_management_bookings', 
    array('room_id' => $id));

echo '<div class="card">';
echo '<div class="card-header">';
echo '<h5 class="mb-0">';
echo '<i class="fa fa-chart-bar"></i> Quick Stats';
echo '</h5>';
echo '</div>';
echo '<div class="card-body">';

echo '<dl class="row">';
echo '<dt class="col-8">Today\'s bookings:</dt>';
echo '<dd class="col-4"><span class="badge badge-primary">' . $today_bookings . '</span></dd>';

echo '<dt class="col-8">Total bookings:</dt>';
echo '<dd class="col-4"><span class="badge badge-info">' . $total_bookings . '</span></dd>';
echo '</dl>';

echo '</div>'; // card-body
echo '</div>'; // card

echo '</div>'; // col-md-4
echo '</div>'; // row

// Recent bookings section
if (!empty($recent_bookings)) {
    echo '<div class="card mt-4">';
    echo '<div class="card-header">';
    echo '<h5 class="mb-0">';
    echo '<i class="fa fa-history"></i> ' . get_string('booking_history', 'local_room_management');
    echo '</h5>';
    echo '</div>';
    echo '<div class="card-body">';

    echo '<div class="table-responsive">';
    echo '<table class="table table-sm">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Date</th>';
    echo '<th>Time</th>';
    echo '<th>Booked by</th>';
    echo '<th>Purpose</th>';
    echo '<th>Status</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($recent_bookings as $booking) {
        echo '<tr>';
        echo '<td>' . userdate(strtotime($booking->booking_date), '%d %b %Y') . '</td>';
        echo '<td>' . date('H:i', strtotime($booking->start_time)) . ' - ' . 
             date('H:i', strtotime($booking->end_time)) . '</td>';
        echo '<td>' . fullname($booking) . '</td>';
        echo '<td>' . s($booking->purpose ?: '-') . '</td>';
        
        echo '<td>';
        $status_class = 'badge-secondary';
        if ($booking->status === 'confirmed') $status_class = 'badge-success';
        else if ($booking->status === 'cancelled') $status_class = 'badge-danger';
        else if ($booking->status === 'completed') $status_class = 'badge-info';
        
        echo '<span class="badge ' . $status_class . '">';
        echo ucfirst($booking->status);
        echo '</span>';
        echo '</td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';

    if (count($recent_bookings) >= 10) {
        echo '<div class="text-center mt-3">';
        echo '<a href="' . new moodle_url('/local/room_management/bookings.php', array('room_id' => $id)) . '" class="btn btn-sm btn-outline-primary">';
        echo 'View All Bookings';
        echo '</a>';
        echo '</div>';
    }

    echo '</div>'; // card-body
    echo '</div>'; // card
}

// Custom styles
echo '<style>
.room-view-actions {
    border-bottom: 1px solid #dee2e6;
    padding-bottom: 15px;
}

.room-details-card .card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.equipment-badge {
    display: block;
    margin-bottom: 5px;
    text-align: left;
}

.equipment-list {
    max-height: 200px;
    overflow-y: auto;
}

.badge {
    font-size: 12px;
}

.alert {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .room-view-actions .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .room-view-actions .btn {
        margin-bottom: 5px;
    }
}
</style>';

echo $OUTPUT->footer();
