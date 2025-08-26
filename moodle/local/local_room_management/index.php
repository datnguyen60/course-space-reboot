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
 * Room management main page.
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
$search = optional_param('search', '', PARAM_TEXT);
$status = optional_param('status', 'all', PARAM_ALPHA);
$room_type = optional_param('room_type', 'all', PARAM_ALPHA);
$location = optional_param('location', 'all', PARAM_TEXT);
$equipment = optional_param('equipment', '', PARAM_TEXT);
$min_capacity = optional_param('min_capacity', '', PARAM_INT);
$max_capacity = optional_param('max_capacity', '', PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 25, PARAM_INT);
$sort = optional_param('sort', 'room_name', PARAM_ALPHA);
$dir = optional_param('dir', 'ASC', PARAM_ALPHA);
$action = optional_param('action', '', PARAM_ALPHA);
$selected = optional_param_array('selected', array(), PARAM_INT);

// Handle bulk actions
if ($action && !empty($selected) && confirm_sesskey()) {
    if (has_capability('local/room_management:manage', $context)) {
        $updated = 0;
        $deleted = 0;
        
        switch ($action) {
            case 'activate':
                $updated = local_room_management_bulk_update_status($selected, 'active');
                if ($updated > 0) {
                    redirect($PAGE->url, get_string('rooms_updated', 'local_room_management', $updated), 
                             null, \core\output\notification::NOTIFY_SUCCESS);
                }
                break;
                
            case 'deactivate':
                $updated = local_room_management_bulk_update_status($selected, 'inactive');
                if ($updated > 0) {
                    redirect($PAGE->url, get_string('rooms_updated', 'local_room_management', $updated), 
                             null, \core\output\notification::NOTIFY_SUCCESS);
                }
                break;
                
            case 'maintenance':
                $updated = local_room_management_bulk_update_status($selected, 'maintenance');
                if ($updated > 0) {
                    redirect($PAGE->url, get_string('rooms_updated', 'local_room_management', $updated), 
                             null, \core\output\notification::NOTIFY_SUCCESS);
                }
                break;
                
            case 'delete':
                if (has_capability('local/room_management:delete', $context)) {
                    $deleted = local_room_management_bulk_delete_rooms($selected);
                    if ($deleted > 0) {
                        redirect($PAGE->url, get_string('rooms_deleted', 'local_room_management', $deleted), 
                                 null, \core\output\notification::NOTIFY_SUCCESS);
                    }
                }
                break;
        }
    }
}

// Set up page
$PAGE->set_url('/local/room_management/index.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('manage_rooms', 'local_room_management'));
$PAGE->set_heading(get_string('manage_rooms', 'local_room_management'));
$PAGE->set_pagelayout('admin');

// Add CSS
$PAGE->requires->css('/local/room_management/styles.css');

// Prepare filters
$filters = array();
if ($status !== 'all') $filters['status'] = $status;
if ($room_type !== 'all') $filters['room_type'] = $room_type;
if ($location !== 'all') $filters['location'] = $location;
if (!empty($equipment)) $filters['equipment'] = $equipment;
if (!empty($min_capacity)) $filters['min_capacity'] = $min_capacity;
if (!empty($max_capacity)) $filters['max_capacity'] = $max_capacity;

// Get rooms data
$result = local_room_management_get_rooms_paginated($search, $filters, $page, $perpage, $sort, $dir);
$rooms = $result['rooms'];
$total = $result['total'];

// Calculate pagination
$start_item = $page * $perpage + 1;
$end_item = min(($page + 1) * $perpage, $total);

// Get filter options
$status_options = array_merge(array('all' => get_string('show_all', 'local_room_management')), 
                             local_room_management_get_status_options());
$room_type_options = array_merge(array('all' => get_string('show_all', 'local_room_management')), 
                                local_room_management_get_room_types());
$location_options = array_merge(array('all' => get_string('show_all', 'local_room_management')), 
                               local_room_management_get_locations());
$equipment_types = local_room_management_get_equipment_types();

// Output starts here
echo $OUTPUT->header();

// Page header with action buttons
echo '<div class="room-management-header">';
echo '<div class="header-actions">';
if (has_capability('local/room_management:manage', $context)) {
    echo '<a href="edit.php" class="btn btn-primary">';
    echo '<i class="fa fa-plus"></i> ' . get_string('add_room', 'local_room_management');
    echo '</a>';
}
echo '<a href="bookings.php" class="btn btn-secondary">';
echo '<i class="fa fa-calendar"></i> ' . get_string('room_bookings', 'local_room_management');
echo '</a>';
echo '<a href="availability.php" class="btn btn-info">';
echo '<i class="fa fa-search"></i> ' . get_string('check_availability', 'local_room_management');
echo '</a>';
echo '</div>';
echo '</div>';

// Search and filter form
echo '<form method="get" class="room-search-form">';
echo '<div class="search-filters-container">';

// Search input
echo '<div class="search-group">';
echo '<input type="text" name="search" value="' . s($search) . '" placeholder="' . 
     get_string('search_rooms', 'local_room_management') . '" class="form-control search-input">';
echo '</div>';

// Filters row 1
echo '<div class="filters-row">';
echo '<select name="status" class="form-control filter-select">';
foreach ($status_options as $value => $label) {
    $selected_attr = ($status === $value) ? 'selected' : '';
    echo '<option value="' . $value . '" ' . $selected_attr . '>' . $label . '</option>';
}
echo '</select>';

echo '<select name="room_type" class="form-control filter-select">';
foreach ($room_type_options as $value => $label) {
    $selected_attr = ($room_type === $value) ? 'selected' : '';
    echo '<option value="' . $value . '" ' . $selected_attr . '>' . $label . '</option>';
}
echo '</select>';

echo '<select name="location" class="form-control filter-select">';
foreach ($location_options as $value => $label) {
    $selected_attr = ($location === $value) ? 'selected' : '';
    echo '<option value="' . $value . '" ' . $selected_attr . '>' . $label . '</option>';
}
echo '</select>';
echo '</div>';

// Filters row 2  
echo '<div class="filters-row">';
echo '<select name="equipment" class="form-control filter-select">';
echo '<option value="">' . get_string('filter_by_equipment', 'local_room_management') . '</option>';
foreach ($equipment_types as $value => $label) {
    $selected_attr = ($equipment === $value) ? 'selected' : '';
    echo '<option value="' . $value . '" ' . $selected_attr . '>' . $label . '</option>';
}
echo '</select>';

echo '<input type="number" name="min_capacity" value="' . s($min_capacity) . '" 
      placeholder="Min capacity" class="form-control capacity-input" min="1">';
echo '<input type="number" name="max_capacity" value="' . s($max_capacity) . '" 
      placeholder="Max capacity" class="form-control capacity-input" min="1">';

echo '<select name="perpage" class="form-control perpage-select">';
$perpage_options = array(10, 25, 50, 100);
foreach ($perpage_options as $option) {
    $selected_attr = ($perpage == $option) ? 'selected' : '';
    echo '<option value="' . $option . '" ' . $selected_attr . '>' . $option . ' ' . get_string('per_page', 'local_room_management') . '</option>';
}
echo '</select>';
echo '</div>';

// Action buttons
echo '<div class="search-actions">';
echo '<button type="submit" class="btn btn-primary">';
echo '<i class="fa fa-search"></i> ' . get_string('filter', 'local_room_management');
echo '</button>';
echo '<a href="' . $PAGE->url->out(false, array()) . '" class="btn btn-secondary">';
echo '<i class="fa fa-refresh"></i> ' . get_string('clear', 'local_room_management');
echo '</a>';
echo '</div>';

// Hidden fields to preserve sorting
echo '<input type="hidden" name="sort" value="' . s($sort) . '">';
echo '<input type="hidden" name="dir" value="' . s($dir) . '">';
echo '<input type="hidden" name="page" value="' . $page . '">';

echo '</div>'; // search-filters-container
echo '</form>';

// Bulk actions form
if (has_capability('local/room_management:manage', $context) && !empty($rooms)) {
    echo '<form method="post" id="bulk-actions-form">';
    echo '<input type="hidden" name="sesskey" value="' . sesskey() . '">';
    
    echo '<div class="bulk-actions-container">';
    echo '<div class="bulk-select">';
    echo '<input type="checkbox" id="select-all" class="select-all-checkbox">';
    echo '<label for="select-all">' . get_string('select_all', 'local_room_management') . '</label>';
    echo '</div>';
    
    echo '<div class="bulk-actions">';
    echo '<select name="action" class="form-control bulk-action-select">';
    echo '<option value="">' . get_string('bulk_actions', 'local_room_management') . '</option>';
    echo '<option value="activate">' . get_string('bulk_activate', 'local_room_management') . '</option>';
    echo '<option value="deactivate">' . get_string('bulk_deactivate', 'local_room_management') . '</option>';
    echo '<option value="maintenance">' . get_string('bulk_maintenance', 'local_room_management') . '</option>';
    if (has_capability('local/room_management:delete', $context)) {
        echo '<option value="delete">' . get_string('bulk_delete', 'local_room_management') . '</option>';
    }
    echo '</select>';
    echo '<button type="submit" class="btn btn-primary bulk-apply-btn" disabled>';
    echo get_string('apply', 'core');
    echo '</button>';
    echo '</div>';
    echo '</div>';
}

// Results info
if ($total > 0) {
    echo '<div class="results-info">';
    echo get_string('showing_results', 'local_room_management', array(
        'start' => $start_item,
        'end' => $end_item, 
        'total' => $total
    ));
    echo '</div>';
}

// Rooms table
if (!empty($rooms)) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-striped rooms-table">';
    echo '<thead>';
    echo '<tr>';
    
    if (has_capability('local/room_management:manage', $context)) {
        echo '<th width="30"><input type="checkbox" class="select-all-header"></th>';
    }
    
    // Sortable headers
    $headers = array(
        'room_code' => get_string('room_code', 'local_room_management'),
        'room_name' => get_string('room_name', 'local_room_management'),
        'capacity' => get_string('capacity', 'local_room_management'),
        'location' => get_string('location', 'local_room_management'),
        'room_type' => 'Type',
        'status' => get_string('status', 'local_room_management')
    );
    
    foreach ($headers as $field => $label) {
        $url_params = array(
            'search' => $search,
            'status' => $status,
            'room_type' => $room_type,
            'location' => $location,
            'equipment' => $equipment,
            'min_capacity' => $min_capacity,
            'max_capacity' => $max_capacity,
            'perpage' => $perpage,
            'page' => 0, // Reset to first page when sorting
            'sort' => $field,
            'dir' => ($sort === $field && $dir === 'ASC') ? 'DESC' : 'ASC'
        );
        
        $sort_url = new moodle_url($PAGE->url, $url_params);
        
        echo '<th class="sortable-header">';
        echo '<a href="' . $sort_url . '">';
        echo $label;
        
        if ($sort === $field) {
            $arrow = ($dir === 'ASC') ? '▲' : '▼';
            echo ' <span class="sort-arrow">' . $arrow . '</span>';
        }
        echo '</a>';
        echo '</th>';
    }
    
    echo '<th width="150">' . get_string('actions', 'local_room_management') . '</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    foreach ($rooms as $room) {
        echo '<tr>';
        
        if (has_capability('local/room_management:manage', $context)) {
            echo '<td><input type="checkbox" name="selected[]" value="' . $room->id . '" class="room-checkbox"></td>';
        }
        
        echo '<td><strong>' . s($room->room_code) . '</strong></td>';
        echo '<td>' . s($room->room_name) . '</td>';
        echo '<td>' . $room->capacity . '</td>';
        echo '<td>' . s($room->location) . '</td>';
        echo '<td>' . ucfirst($room->room_type) . '</td>';
        
        // Status badge
        echo '<td>';
        $status_class = 'badge-secondary';
        if ($room->status === 'active') $status_class = 'badge-success';
        else if ($room->status === 'maintenance') $status_class = 'badge-warning';
        else if ($room->status === 'inactive') $status_class = 'badge-danger';
        
        echo '<span class="badge ' . $status_class . '">';
        echo get_string('status_' . $room->status, 'local_room_management');
        echo '</span>';
        echo '</td>';
        
        // Actions
        echo '<td class="actions-column">';
        echo '<a href="view.php?id=' . $room->id . '" class="btn btn-sm btn-info" title="' . get_string('view_room', 'local_room_management') . '">';
        echo '<i class="fa fa-eye"></i>';
        echo '</a> ';
        
        if (has_capability('local/room_management:manage', $context)) {
            echo '<a href="edit.php?id=' . $room->id . '" class="btn btn-sm btn-primary" title="' . get_string('edit', 'local_room_management') . '">';
            echo '<i class="fa fa-edit"></i>';
            echo '</a> ';
        }
        
        if (has_capability('local/room_management:delete', $context)) {
            echo '<a href="delete.php?id=' . $room->id . '" class="btn btn-sm btn-danger" title="' . get_string('delete', 'local_room_management') . '" ';
            echo 'onclick="return confirm(\'' . get_string('confirm_delete_room', 'local_room_management') . '\')">';
            echo '<i class="fa fa-trash"></i>';
            echo '</a>';
        }
        echo '</td>';
        
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    
    if (has_capability('local/room_management:manage', $context)) {
        echo '</form>'; // Close bulk actions form
    }
    
} else {
    echo '<div class="alert alert-info text-center">';
    echo get_string('no_rooms_found', 'local_room_management');
    echo '</div>';
}

// Pagination
if ($total > $perpage) {
    $total_pages = ceil($total / $perpage);
    $base_url = new moodle_url($PAGE->url, array(
        'search' => $search,
        'status' => $status,
        'room_type' => $room_type,
        'location' => $location,
        'equipment' => $equipment,
        'min_capacity' => $min_capacity,
        'max_capacity' => $max_capacity,
        'perpage' => $perpage,
        'sort' => $sort,
        'dir' => $dir
    ));
    
    echo '<nav aria-label="Pagination">';
    echo '<ul class="pagination justify-content-center">';
    
    // Previous button
    if ($page > 0) {
        $prev_url = new moodle_url($base_url, array('page' => $page - 1));
        echo '<li class="page-item">';
        echo '<a class="page-link" href="' . $prev_url . '">&laquo; ' . get_string('previous') . '</a>';
        echo '</li>';
    }
    
    // Page numbers
    $start_page = max(0, $page - 2);
    $end_page = min($total_pages - 1, $page + 2);
    
    if ($start_page > 0) {
        $first_url = new moodle_url($base_url, array('page' => 0));
        echo '<li class="page-item">';
        echo '<a class="page-link" href="' . $first_url . '">1</a>';
        echo '</li>';
        if ($start_page > 1) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        $page_url = new moodle_url($base_url, array('page' => $i));
        $active_class = ($i === $page) ? 'active' : '';
        echo '<li class="page-item ' . $active_class . '">';
        echo '<a class="page-link" href="' . $page_url . '">' . ($i + 1) . '</a>';
        echo '</li>';
    }
    
    if ($end_page < $total_pages - 1) {
        if ($end_page < $total_pages - 2) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $last_url = new moodle_url($base_url, array('page' => $total_pages - 1));
        echo '<li class="page-item">';
        echo '<a class="page-link" href="' . $last_url . '">' . $total_pages . '</a>';
        echo '</li>';
    }
    
    // Next button
    if ($page < $total_pages - 1) {
        $next_url = new moodle_url($base_url, array('page' => $page + 1));
        echo '<li class="page-item">';
        echo '<a class="page-link" href="' . $next_url . '">' . get_string('next') . ' &raquo;</a>';
        echo '</li>';
    }
    
    echo '</ul>';
    echo '</nav>';
}

// JavaScript for bulk actions
if (has_capability('local/room_management:manage', $context)) {
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectAllHeader = document.querySelector(".select-all-header");
        const selectAll = document.getElementById("select-all");
        const roomCheckboxes = document.querySelectorAll(".room-checkbox");
        const bulkActionSelect = document.querySelector(".bulk-action-select");
        const bulkApplyBtn = document.querySelector(".bulk-apply-btn");
        const bulkForm = document.getElementById("bulk-actions-form");
        
        // Handle select all functionality
        function handleSelectAll(checkbox) {
            roomCheckboxes.forEach(cb => cb.checked = checkbox.checked);
            updateBulkActionsState();
        }
        
        if (selectAllHeader) {
            selectAllHeader.addEventListener("change", function() {
                handleSelectAll(this);
            });
        }
        
        if (selectAll) {
            selectAll.addEventListener("change", function() {
                handleSelectAll(this);
            });
        }
        
        // Handle individual checkbox changes
        roomCheckboxes.forEach(checkbox => {
            checkbox.addEventListener("change", updateBulkActionsState);
        });
        
        // Update bulk actions state
        function updateBulkActionsState() {
            const checkedBoxes = document.querySelectorAll(".room-checkbox:checked");
            const hasSelection = checkedBoxes.length > 0;
            
            if (bulkApplyBtn) {
                bulkApplyBtn.disabled = !hasSelection || !bulkActionSelect.value;
            }
            
            // Update select all checkboxes
            const allChecked = roomCheckboxes.length > 0 && checkedBoxes.length === roomCheckboxes.length;
            const someChecked = checkedBoxes.length > 0;
            
            if (selectAllHeader) {
                selectAllHeader.checked = allChecked;
                selectAllHeader.indeterminate = someChecked && !allChecked;
            }
            
            if (selectAll) {
                selectAll.checked = allChecked;
                selectAll.indeterminate = someChecked && !allChecked;
            }
        }
        
        // Handle bulk action selection
        if (bulkActionSelect) {
            bulkActionSelect.addEventListener("change", function() {
                const checkedBoxes = document.querySelectorAll(".room-checkbox:checked");
                if (bulkApplyBtn) {
                    bulkApplyBtn.disabled = !this.value || checkedBoxes.length === 0;
                }
            });
        }
        
        // Handle form submission
        if (bulkForm) {
            bulkForm.addEventListener("submit", function(e) {
                const checkedBoxes = document.querySelectorAll(".room-checkbox:checked");
                const action = bulkActionSelect.value;
                
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    alert("' . get_string('no_rooms_selected', 'local_room_management') . '");
                    return false;
                }
                
                if (!action) {
                    e.preventDefault();
                    alert("Please select an action to perform.");
                    return false;
                }
                
                // Confirmation for delete action
                if (action === "delete") {
                    const confirmMsg = "' . get_string('confirm_delete_rooms', 'local_room_management', 'PLACEHOLDER') . '";
                    const finalMsg = confirmMsg.replace("PLACEHOLDER", checkedBoxes.length);
                    
                    if (!confirm(finalMsg)) {
                        e.preventDefault();
                        return false;
                    }
                } else {
                    // Confirmation for other bulk actions
                    const confirmMsg = "' . get_string('confirm_bulk_action', 'local_room_management', 'PLACEHOLDER') . '";
                    const finalMsg = confirmMsg.replace("PLACEHOLDER", checkedBoxes.length);
                    
                    if (!confirm(finalMsg)) {
                        e.preventDefault();
                        return false;
                    }
                }
                
                return true;
            });
        }
        
        // Initialize state
        updateBulkActionsState();
    });
    </script>';
}

echo $OUTPUT->footer();
