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
 * Library functions for local_room_management plugin.
 *
 * @package    local_room_management
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Add room management links to the admin menu.
 *
 * @param navigation_node $nav The navigation node to extend
 * @param stdClass $course The course to extend
 * @param context $context The course context
 */
function local_room_management_extends_navigation(navigation_node $nav, $course, $context) {
    global $PAGE;

    if (has_capability('local/room_management:view', context_system::instance())) {
        $url = new moodle_url('/local/room_management/index.php');
        $nav->add(get_string('manage_rooms', 'local_room_management'), $url, 
                  navigation_node::TYPE_CUSTOM, null, 'local_room_management');
    }
}

/**
 * Extend the site administration navigation.
 *
 * @param navigation_node $nav The navigation node to extend
 */
function local_room_management_extends_settings_navigation(settings_navigation $nav) {
    if (has_capability('local/room_management:manage', context_system::instance())) {
        $branch = $nav->get('root')->add(get_string('room_management', 'local_room_management'), 
                                         null, navigation_node::TYPE_CONTAINER);
        
        $branch->add(get_string('manage_rooms', 'local_room_management'), 
                     new moodle_url('/local/room_management/index.php'), 
                     navigation_node::TYPE_SETTING);
        
        $branch->add(get_string('add_room', 'local_room_management'), 
                     new moodle_url('/local/room_management/edit.php'), 
                     navigation_node::TYPE_SETTING);
        
        $branch->add(get_string('room_bookings', 'local_room_management'), 
                     new moodle_url('/local/room_management/bookings.php'), 
                     navigation_node::TYPE_SETTING);
    }
}

// =============================================================================
// ROOM MANAGEMENT FUNCTIONS
// =============================================================================

/**
 * Create a new room.
 *
 * @param stdClass $data Room data
 * @return int|false Room ID on success, false on failure
 */
function local_room_management_create_room($data) {
    global $DB, $USER;

    $data->created_by = $USER->id;
    $data->modified_by = $USER->id;
    $data->time_created = time();
    $data->time_modified = time();

    // Validate required fields
    if (empty($data->room_name) || empty($data->room_code)) {
        return false;
    }

    // Check for duplicate room code
    if ($DB->record_exists('local_room_management_rooms', array('room_code' => $data->room_code))) {
        return false;
    }

    // Set defaults
    if (!isset($data->capacity)) {
        $data->capacity = 30;
    }
    if (!isset($data->status)) {
        $data->status = 'active';
    }
    if (!isset($data->room_type)) {
        $data->room_type = 'classroom';
    }

    // Convert equipment array to JSON
    if (isset($data->equipment) && is_array($data->equipment)) {
        $data->equipment = json_encode($data->equipment);
    }

    // Convert features array to JSON  
    if (isset($data->features) && is_array($data->features)) {
        $data->features = json_encode($data->features);
    }

    return $DB->insert_record('local_room_management_rooms', $data);
}

/**
 * Update an existing room.
 *
 * @param stdClass $data Room data including ID
 * @return bool Success status
 */
function local_room_management_update_room($data) {
    global $DB, $USER;

    if (empty($data->id)) {
        return false;
    }

    $data->modified_by = $USER->id;
    $data->time_modified = time();

    // Check for duplicate room code (excluding current record)
    $existing = $DB->get_record('local_room_management_rooms', array('room_code' => $data->room_code));
    if ($existing && $existing->id != $data->id) {
        return false;
    }

    // Convert equipment array to JSON
    if (isset($data->equipment) && is_array($data->equipment)) {
        $data->equipment = json_encode($data->equipment);
    }

    // Convert features array to JSON
    if (isset($data->features) && is_array($data->features)) {
        $data->features = json_encode($data->features);
    }

    return $DB->update_record('local_room_management_rooms', $data);
}

/**
 * Delete a room.
 *
 * @param int $roomid Room ID
 * @return bool Success status
 */
function local_room_management_delete_room($roomid) {
    global $DB;

    // Check if room has active bookings
    $active_bookings = $DB->count_records_select('local_room_management_bookings', 
        'room_id = ? AND status != ? AND booking_date >= ?', 
        array($roomid, 'cancelled', date('Y-m-d')));

    if ($active_bookings > 0) {
        return false; // Cannot delete room with active bookings
    }

    return $DB->delete_records('local_room_management_rooms', array('id' => $roomid));
}

/**
 * Get a room by ID.
 *
 * @param int $roomid Room ID
 * @return stdClass|false Room object or false if not found
 */
function local_room_management_get_room($roomid) {
    global $DB;

    $room = $DB->get_record('local_room_management_rooms', array('id' => $roomid));
    if ($room) {
        // Decode JSON fields
        if (!empty($room->equipment)) {
            $room->equipment_array = json_decode($room->equipment, true);
        }
        if (!empty($room->features)) {
            $room->features_array = json_decode($room->features, true);
        }
    }

    return $room;
}

/**
 * Get paginated list of rooms with search and filter options.
 *
 * @param string $search Search term
 * @param array $filters Filter criteria
 * @param int $page Page number (0-based)
 * @param int $perpage Items per page
 * @param string $sort Sort field
 * @param string $dir Sort direction (ASC/DESC)
 * @return array Array containing rooms and total count
 */
function local_room_management_get_rooms_paginated($search = '', $filters = array(), $page = 0, $perpage = 25, $sort = 'room_name', $dir = 'ASC') {
    global $DB;

    // Build WHERE clause
    $where_conditions = array();
    $params = array();

    // Search functionality
    if (!empty($search)) {
        $search_fields = array('room_name', 'room_code', 'location', 'description');
        $search_conditions = array();
        foreach ($search_fields as $field) {
            $search_conditions[] = $DB->sql_like($field, ':search' . $field, false);
            $params['search' . $field] = '%' . $search . '%';
        }
        $where_conditions[] = '(' . implode(' OR ', $search_conditions) . ')';
    }

    // Status filter
    if (!empty($filters['status']) && $filters['status'] !== 'all') {
        $where_conditions[] = 'status = :status';
        $params['status'] = $filters['status'];
    }

    // Capacity filter
    if (!empty($filters['min_capacity'])) {
        $where_conditions[] = 'capacity >= :min_capacity';
        $params['min_capacity'] = $filters['min_capacity'];
    }
    if (!empty($filters['max_capacity'])) {
        $where_conditions[] = 'capacity <= :max_capacity';
        $params['max_capacity'] = $filters['max_capacity'];
    }

    // Room type filter
    if (!empty($filters['room_type']) && $filters['room_type'] !== 'all') {
        $where_conditions[] = 'room_type = :room_type';
        $params['room_type'] = $filters['room_type'];
    }

    // Location filter
    if (!empty($filters['location']) && $filters['location'] !== 'all') {
        $where_conditions[] = 'location = :location';
        $params['location'] = $filters['location'];
    }

    // Equipment filter
    if (!empty($filters['equipment'])) {
        $where_conditions[] = $DB->sql_like('equipment', ':equipment', false);
        $params['equipment'] = '%' . $filters['equipment'] . '%';
    }

    // Build final WHERE clause
    $where_sql = '';
    if (!empty($where_conditions)) {
        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
    }

    // Validate and sanitize sort parameters
    $allowed_sort_fields = array('room_code', 'room_name', 'capacity', 'location', 'status', 'room_type', 'time_created', 'time_modified');
    if (!in_array($sort, $allowed_sort_fields)) {
        $sort = 'room_name';
    }
    $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

    // Count total records
    $count_sql = "SELECT COUNT(*) FROM {local_room_management_rooms} $where_sql";
    $total = $DB->count_records_sql($count_sql, $params);

    // Get paginated records
    $sql = "SELECT * FROM {local_room_management_rooms} $where_sql ORDER BY $sort $dir";
    $rooms = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);

    // Process equipment and features for each room
    foreach ($rooms as $room) {
        if (!empty($room->equipment)) {
            $room->equipment_array = json_decode($room->equipment, true) ?: array();
            $room->equipment_count = count($room->equipment_array);
        } else {
            $room->equipment_array = array();
            $room->equipment_count = 0;
        }

        if (!empty($room->features)) {
            $room->features_array = json_decode($room->features, true) ?: array();
        } else {
            $room->features_array = array();
        }
    }

    return array(
        'rooms' => $rooms,
        'total' => $total
    );
}

/**
 * Get all available equipment types.
 *
 * @return array Equipment types
 */
function local_room_management_get_equipment_types() {
    return array(
        'projector' => get_string('equipment_projector', 'local_room_management'),
        'computer' => get_string('equipment_computer', 'local_room_management'),
        'whiteboard' => get_string('equipment_whiteboard', 'local_room_management'),
        'audio_system' => get_string('equipment_audio_system', 'local_room_management'),
        'air_conditioning' => get_string('equipment_air_conditioning', 'local_room_management'),
        'wifi' => get_string('equipment_wifi', 'local_room_management'),
    );
}

/**
 * Get room status options.
 *
 * @return array Status options
 */
function local_room_management_get_status_options() {
    return array(
        'active' => get_string('status_active', 'local_room_management'),
        'maintenance' => get_string('status_maintenance', 'local_room_management'),
        'inactive' => get_string('status_inactive', 'local_room_management'),
    );
}

/**
 * Get room type options.
 *
 * @return array Room type options
 */
function local_room_management_get_room_types() {
    return array(
        'classroom' => 'Classroom',
        'lab' => 'Laboratory',
        'meeting' => 'Meeting Room',
        'exam' => 'Exam Hall',
        'library' => 'Library',
        'office' => 'Office',
        'storage' => 'Storage',
        'other' => 'Other'
    );
}

/**
 * Bulk update room status.
 *
 * @param array $roomids Array of room IDs
 * @param string $status New status
 * @return int Number of updated rooms
 */
function local_room_management_bulk_update_status($roomids, $status) {
    global $DB, $USER;

    if (empty($roomids) || !in_array($status, array_keys(local_room_management_get_status_options()))) {
        return 0;
    }

    $updated = 0;
    foreach ($roomids as $roomid) {
        $data = new stdClass();
        $data->id = $roomid;
        $data->status = $status;
        $data->modified_by = $USER->id;
        $data->time_modified = time();

        if ($DB->update_record('local_room_management_rooms', $data)) {
            $updated++;
        }
    }

    return $updated;
}

/**
 * Bulk delete rooms.
 *
 * @param array $roomids Array of room IDs
 * @return int Number of deleted rooms
 */
function local_room_management_bulk_delete_rooms($roomids) {
    global $DB;

    if (empty($roomids)) {
        return 0;
    }

    $deleted = 0;
    foreach ($roomids as $roomid) {
        // Check for active bookings
        $active_bookings = $DB->count_records_select('local_room_management_bookings', 
            'room_id = ? AND status != ? AND booking_date >= ?', 
            array($roomid, 'cancelled', date('Y-m-d')));

        if ($active_bookings == 0) {
            if ($DB->delete_records('local_room_management_rooms', array('id' => $roomid))) {
                $deleted++;
            }
        }
    }

    return $deleted;
}

/**
 * Get distinct locations from all rooms.
 *
 * @return array Locations
 */
function local_room_management_get_locations() {
    global $DB;

    $sql = "SELECT DISTINCT location FROM {local_room_management_rooms} 
            WHERE location IS NOT NULL AND location != '' 
            ORDER BY location";
    
    $records = $DB->get_fieldset_sql($sql);
    $locations = array();
    
    foreach ($records as $location) {
        $locations[$location] = $location;
    }
    
    return $locations;
}

// =============================================================================
// ROOM BOOKING FUNCTIONS
// =============================================================================

/**
 * Check room availability for given date and time.
 *
 * @param int $roomid Room ID
 * @param string $date Date in Y-m-d format
 * @param string $start_time Start time in H:i:s format
 * @param string $end_time End time in H:i:s format
 * @param int $exclude_booking_id Exclude this booking ID from check
 * @return bool True if available, false if occupied
 */
function local_room_management_check_availability($roomid, $date, $start_time, $end_time, $exclude_booking_id = 0) {
    global $DB;

    $params = array(
        'room_id' => $roomid,
        'booking_date' => $date,
        'status' => 'cancelled',
        'exclude_id' => $exclude_booking_id
    );

    // Check for overlapping bookings
    $sql = "SELECT COUNT(*) FROM {local_room_management_bookings} 
            WHERE room_id = :room_id 
            AND booking_date = :booking_date 
            AND status != :status 
            AND id != :exclude_id
            AND (
                (start_time <= :start_time AND end_time > :start_time) OR
                (start_time < :end_time AND end_time >= :end_time) OR  
                (start_time >= :start_time AND end_time <= :end_time)
            )";

    $params['start_time'] = $start_time;
    $params['end_time'] = $end_time;

    $conflicts = $DB->count_records_sql($sql, $params);
    return $conflicts == 0;
}
