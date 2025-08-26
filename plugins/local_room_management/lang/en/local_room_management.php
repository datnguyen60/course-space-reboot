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
 * Language file for local_room_management plugin.
 *
 * @package    local_room_management
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Room Management';
$string['room_management'] = 'Room Management';
$string['manage_rooms'] = 'Manage Rooms';

// Navigation
$string['rooms'] = 'Rooms';
$string['add_room'] = 'Add New Room';
$string['edit_room'] = 'Edit Room';
$string['delete_room'] = 'Delete Room';
$string['view_room'] = 'View Room Details';

// Form fields
$string['room_name'] = 'Room Name';
$string['room_code'] = 'Room Code';
$string['capacity'] = 'Capacity';
$string['location'] = 'Location';
$string['equipment'] = 'Equipment';
$string['description'] = 'Description';
$string['status'] = 'Status';

// Status options
$string['status_active'] = 'Active';
$string['status_maintenance'] = 'Under Maintenance';
$string['status_inactive'] = 'Inactive';

// Equipment types
$string['equipment_projector'] = 'Projector';
$string['equipment_computer'] = 'Computer';
$string['equipment_whiteboard'] = 'Whiteboard';
$string['equipment_audio_system'] = 'Audio System';
$string['equipment_air_conditioning'] = 'Air Conditioning';
$string['equipment_wifi'] = 'WiFi';

// Actions
$string['add'] = 'Add';
$string['edit'] = 'Edit';
$string['delete'] = 'Delete';
$string['save'] = 'Save';
$string['cancel'] = 'Cancel';
$string['search'] = 'Search';
$string['filter'] = 'Filter';
$string['clear'] = 'Clear';
$string['bulk_actions'] = 'Bulk Actions';
$string['select_all'] = 'Select All';
$string['select_none'] = 'Select None';

// Bulk operations
$string['bulk_activate'] = 'Activate Selected';
$string['bulk_deactivate'] = 'Deactivate Selected';
$string['bulk_maintenance'] = 'Set to Maintenance';
$string['bulk_delete'] = 'Delete Selected';

// Search and filter
$string['search_rooms'] = 'Search rooms...';
$string['filter_by_status'] = 'Filter by Status';
$string['filter_by_capacity'] = 'Filter by Capacity';
$string['filter_by_equipment'] = 'Filter by Equipment';
$string['filter_by_location'] = 'Filter by Location';
$string['show_all'] = 'Show All';
$string['per_page'] = 'Per Page';

// Table headers
$string['room_code'] = 'Code';
$string['room_name'] = 'Name';
$string['capacity'] = 'Capacity';
$string['location'] = 'Location';
$string['equipment_count'] = 'Equipment';
$string['status'] = 'Status';
$string['actions'] = 'Actions';

// Messages
$string['room_created'] = 'Room created successfully';
$string['room_updated'] = 'Room updated successfully';
$string['room_deleted'] = 'Room deleted successfully';
$string['rooms_updated'] = '{$a} rooms updated successfully';
$string['rooms_deleted'] = '{$a} rooms deleted successfully';
$string['no_rooms_found'] = 'No rooms found';
$string['no_rooms_selected'] = 'No rooms selected';

// Validation
$string['error_room_name_required'] = 'Room name is required';
$string['error_room_code_required'] = 'Room code is required';
$string['error_room_code_exists'] = 'Room code already exists';
$string['error_capacity_required'] = 'Capacity is required';
$string['error_capacity_positive'] = 'Capacity must be positive number';
$string['error_location_required'] = 'Location is required';

// Confirmations
$string['confirm_delete_room'] = 'Are you sure you want to delete this room?';
$string['confirm_delete_rooms'] = 'Are you sure you want to delete {$a} selected rooms?';
$string['confirm_bulk_action'] = 'Are you sure you want to perform this action on {$a} selected rooms?';

// Availability
$string['check_availability'] = 'Check Availability';
$string['room_available'] = 'Available';
$string['room_occupied'] = 'Occupied';
$string['booking_details'] = 'Booking Details';

// Capabilities
$string['room_management:view'] = 'View rooms';
$string['room_management:manage'] = 'Manage rooms';
$string['room_management:delete'] = 'Delete rooms';

// Pagination info
$string['showing_results'] = 'Showing {$a->start} to {$a->end} of {$a->total} results';
$string['no_results'] = 'No results found';

// Equipment details
$string['equipment_details'] = 'Equipment Details';
$string['equipment_list'] = 'Equipment List';
$string['add_equipment'] = 'Add Equipment';
$string['remove_equipment'] = 'Remove Equipment';

// Room booking
$string['room_bookings'] = 'Room Bookings';
$string['current_bookings'] = 'Current Bookings';
$string['upcoming_bookings'] = 'Upcoming Bookings';
$string['book_room'] = 'Book Room';
$string['booking_history'] = 'Booking History';
