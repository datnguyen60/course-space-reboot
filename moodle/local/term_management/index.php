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
 * Term Management - Main page.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('lib.php');

// Check access.
require_login();
$context = context_system::instance();
require_capability('local/term_management:view', $context);

// Set up page.
$PAGE->set_url('/local/term_management/index.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('manage_terms', 'local_term_management'));
$PAGE->set_heading(get_string('termmanagement', 'local_term_management'));
$PAGE->set_pagelayout('admin');

// Set up breadcrumb navigation
$PAGE->navbar->ignore_active();
$PAGE->navbar->add(get_string('administrationsite'), new moodle_url('/admin/search.php'));
$PAGE->navbar->add(get_string('termmanagement', 'local_term_management'), new moodle_url('/local/term_management/index.php'));
$PAGE->navbar->add(get_string('manage_terms', 'local_term_management'));

// Add CSS.
$PAGE->requires->css('/local/term_management/styles.css');

// Get search and pagination parameters
$search = optional_param('search', '', PARAM_TEXT);
$status = optional_param('status', '', PARAM_ALPHA);
$sort = optional_param('sort', 'startdate', PARAM_ALPHA);
$dir = optional_param('dir', 'desc', PARAM_ALPHA);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 25, PARAM_INT);
$datefrom = optional_param('datefrom', '', PARAM_TEXT);
$dateto = optional_param('dateto', '', PARAM_TEXT);

// Handle bulk actions
$bulkaction = optional_param('bulkaction', '', PARAM_ALPHA);
$selectedterms = optional_param_array('selectedterms', array(), PARAM_INT);

if ($bulkaction && !empty($selectedterms) && has_capability('local/term_management:manage', $context)) {
    require_sesskey();
    
    $processed = 0;
    foreach ($selectedterms as $termid) {
        if ($bulkaction === 'delete') {
            if (local_term_management_delete_term($termid)) {
                $processed++;
            }
        } else if (in_array($bulkaction, ['draft', 'active', 'inactive', 'completed'])) {
            // Bulk status update
            $updatedata = new stdClass();
            $updatedata->id = $termid;
            $updatedata->status = $bulkaction;
            if (local_term_management_update_term($updatedata)) {
                $processed++;
            }
        }
    }
    
    if ($bulkaction === 'delete') {
        $message = get_string('bulk_deleted_success', 'local_term_management', $processed);
    } else {
        $message = get_string('bulk_status_updated', 'local_term_management', $processed);
    }
    
    redirect($PAGE->url, $message, null, \core\output\notification::NOTIFY_SUCCESS);
}

// Handle actions.
$action = optional_param('action', '', PARAM_ALPHA);
$id = optional_param('id', 0, PARAM_INT);

if ($action === 'delete' && $id && has_capability('local/term_management:manage', $context)) {
    require_sesskey();
    
    if (local_term_management_delete_term($id)) {
        redirect($PAGE->url, get_string('term_deleted', 'local_term_management'), null, \core\output\notification::NOTIFY_SUCCESS);
    } else {
        redirect($PAGE->url, get_string('error_cannot_delete', 'local_term_management'), null, \core\output\notification::NOTIFY_ERROR);
    }
}

// Get all terms and update auto status
// local_term_management_update_auto_status(); // Removed: Let admins manually control status
$termsdata = local_term_management_get_terms_paginated($search, $status, $page, $perpage, $sort, $dir, $datefrom, $dateto);
$terms = $termsdata['terms'];
$totalcount = $termsdata['totalcount'];

echo $OUTPUT->header();

// Add search and filter form
echo html_writer::start_div('mb-3');
echo html_writer::start_tag('form', array('method' => 'get', 'action' => $PAGE->url, 'class' => 'form-inline'));

// Search input
echo html_writer::label(get_string('search', 'moodle'), 'search', false, array('class' => 'sr-only'));
echo html_writer::empty_tag('input', array(
    'type' => 'text',
    'name' => 'search',
    'id' => 'search', 
    'value' => s($search),
    'placeholder' => get_string('search_terms', 'local_term_management'),
    'class' => 'form-control mr-2',
    'style' => 'width: 200px;'
));

// Status filter
$statusoptions = array(
    '' => get_string('all_statuses', 'local_term_management'),
    'draft' => get_string('draft', 'local_term_management'),
    'active' => get_string('active', 'local_term_management'),
    'inactive' => get_string('inactive', 'local_term_management'),
    'completed' => get_string('completed', 'local_term_management')
);
echo html_writer::select($statusoptions, 'status', $status, false, array('class' => 'form-control mr-2'));

// Date from filter
echo html_writer::empty_tag('input', array(
    'type' => 'date',
    'name' => 'datefrom',
    'value' => $datefrom,
    'placeholder' => get_string('date_from', 'local_term_management'),
    'class' => 'form-control mr-2',
    'title' => get_string('date_from', 'local_term_management')
));

// Date to filter
echo html_writer::empty_tag('input', array(
    'type' => 'date',
    'name' => 'dateto',
    'value' => $dateto,
    'placeholder' => get_string('date_to', 'local_term_management'),
    'class' => 'form-control mr-2',
    'title' => get_string('date_to', 'local_term_management')
));

// Per page selector
$perpageoptions = array(10 => 10, 25 => 25, 50 => 50, 100 => 100);
echo html_writer::select($perpageoptions, 'perpage', $perpage, false, array('class' => 'form-control mr-2'));

// Hidden inputs to preserve sort
echo html_writer::empty_tag('input', array('type' => 'hidden', 'name' => 'sort', 'value' => $sort));
echo html_writer::empty_tag('input', array('type' => 'hidden', 'name' => 'dir', 'value' => $dir));

echo html_writer::empty_tag('input', array('type' => 'submit', 'value' => get_string('filter', 'moodle'), 'class' => 'btn btn-outline-primary mr-2'));

if (!empty($search) || !empty($status) || !empty($datefrom) || !empty($dateto)) {
    $clearurl = new moodle_url($PAGE->url);
    echo html_writer::link($clearurl, get_string('clear', 'moodle'), array('class' => 'btn btn-outline-secondary'));
}
echo html_writer::end_tag('form');
echo html_writer::end_div();

// echo $OUTPUT->heading(get_string('manage_terms', 'local_term_management'));

// Add term and bulk create buttons.
if (has_capability('local/term_management:manage', $context)) {
    echo html_writer::start_div('mb-3');
    
    $addurl = new moodle_url('/local/term_management/edit.php');
    echo html_writer::link($addurl, get_string('add_term', 'local_term_management'), 
                          array('class' => 'btn btn-primary mr-2'));
    
    $bulkurl = new moodle_url('/local/term_management/bulk_create.php');
    echo html_writer::link($bulkurl, get_string('bulk_create_terms', 'local_term_management'), 
                          array('class' => 'btn btn-secondary'));
    
    echo html_writer::end_div();
}

if (empty($terms)) {
    if (!empty($search)) {
        echo $OUTPUT->notification(get_string('no_terms_found', 'local_term_management'), 'info');
    } else {
        echo $OUTPUT->notification(get_string('no_terms', 'local_term_management'), 'info');
    }
} else {
    // Bulk operations form
    echo html_writer::start_tag('form', array('method' => 'post', 'action' => $PAGE->url, 'id' => 'bulk-terms-form'));
    echo html_writer::empty_tag('input', array('type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()));
    
    // Bulk operations toolbar
    if (has_capability('local/term_management:manage', $context)) {
        echo html_writer::start_div('bulk-operations mb-3 p-3 border rounded');
        echo html_writer::tag('strong', get_string('bulk_operations', 'local_term_management') . ': ');
        
        // Select all/none buttons
        echo html_writer::tag('button', get_string('select_all', 'local_term_management'), 
                            array('type' => 'button', 'onclick' => 'toggleAllCheckboxes(true)', 'class' => 'btn btn-sm btn-outline-secondary mr-1'));
        echo html_writer::tag('button', get_string('select_none', 'local_term_management'), 
                            array('type' => 'button', 'onclick' => 'toggleAllCheckboxes(false)', 'class' => 'btn btn-sm btn-outline-secondary mr-3'));
        
        // Bulk actions dropdown
        $bulkactions = array(
            '' => get_string('choose', 'moodle'),
            'active' => get_string('set_status_active', 'local_term_management'),
            'inactive' => get_string('set_status_inactive', 'local_term_management'),
            'completed' => get_string('set_status_completed', 'local_term_management'),
            'draft' => get_string('set_status_draft', 'local_term_management'),
            'delete' => get_string('delete_selected', 'local_term_management')
        );
        
        echo html_writer::select($bulkactions, 'bulkaction', '', false, array('class' => 'mr-2'));
        echo html_writer::tag('button', get_string('apply', 'local_term_management'), 
                            array('type' => 'submit', 'class' => 'btn btn-primary btn-sm',
                                  'onclick' => 'return confirmBulkAction()'));
        echo html_writer::end_div();
    }
    
    // Create table with sortable headers.
    $table = new html_table();
    $table->head = array();
    
    if (has_capability('local/term_management:manage', $context)) {
        $table->head[] = html_writer::checkbox('selectall', 1, false, '', array('id' => 'selectall', 'onclick' => 'toggleAllCheckboxes(this.checked)'));
    }
    
    // Helper function to create sortable header
    $create_sort_header = function($field, $text) use ($PAGE, $search, $status, $datefrom, $dateto, $perpage, $sort, $dir) {
        global $OUTPUT;
        $newdir = ($sort === $field && $dir === 'asc') ? 'desc' : 'asc';
        $url = new moodle_url($PAGE->url, array(
            'sort' => $field,
            'dir' => $newdir,
            'search' => $search,
            'status' => $status,
            'datefrom' => $datefrom,
            'dateto' => $dateto,
            'perpage' => $perpage
        ));
        
        $icon = '';
        if ($sort === $field) {
            // Use small CSS triangles - modern and clean
            $triangleclass = ($dir === 'asc') ? 'triangle-up' : 'triangle-down';
            $icon = ' <span class="sort-triangle ' . $triangleclass . '"></span>';
        }
        
        return html_writer::link($url, $text . $icon, array('class' => 'sortable-header'));
    };
    
    $table->head = array_merge($table->head, array(
        $create_sort_header('name', get_string('name', 'local_term_management')),
        $create_sort_header('code', get_string('code', 'local_term_management')),
        $create_sort_header('startdate', get_string('startdate', 'local_term_management')),
        $create_sort_header('enddate', get_string('enddate', 'local_term_management')),
        $create_sort_header('status', get_string('status', 'local_term_management')),
        get_string('actions', 'local_term_management')
    ));
    $table->attributes['class'] = 'generaltable';

    foreach ($terms as $term) {
        $row = array();
        
        // Checkbox for bulk operations
        if (has_capability('local/term_management:manage', $context)) {
            $row[] = html_writer::checkbox('selectedterms[]', $term->id, false, '', array('class' => 'term-checkbox'));
        }
        
        // Name.
        $row[] = format_string($term->name);
        
        // Code.
        $row[] = html_writer::tag('code', $term->code);
        
        // Start date.
        $row[] = userdate($term->startdate, get_string('strftimedatefullshort'));
        
        // End date.
        $row[] = userdate($term->enddate, get_string('strftimedatefullshort'));
        
        // Status with better styling and expiry indicator
        $statusoptions = array(
            'draft' => get_string('draft', 'local_term_management'),
            'active' => get_string('active', 'local_term_management'),
            'inactive' => get_string('inactive', 'local_term_management'),
            'completed' => get_string('completed', 'local_term_management')
        );
        $statusclass = 'badge badge-';
        $statustext = $statusoptions[$term->status];
        
        // Check if term has expired
        $now = time();
        $isexpired = ($term->enddate < $now && $term->status !== 'completed');
        
        switch($term->status) {
            case 'active': 
                $statusclass .= $isexpired ? 'warning' : 'success'; 
                if ($isexpired) {
                    $statustext .= ' (' . get_string('expired', 'local_term_management') . ')';
                }
                break;
            case 'draft': $statusclass .= 'warning'; break;
            case 'completed': $statusclass .= 'secondary'; break;
            case 'inactive': $statusclass .= 'danger'; break;
            default: $statusclass .= 'secondary';
        }
        
        $row[] = html_writer::tag('span', $statustext, array('class' => $statusclass));
        
        // Actions.
        $actions = array();
        
        if (has_capability('local/term_management:manage', $context)) {
            // Edit.
            $editurl = new moodle_url('/local/term_management/edit.php', array('id' => $term->id));
            $actions[] = html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), 
                                         array('title' => get_string('edit_term', 'local_term_management')));
            
            // Delete.
            $deleteurl = new moodle_url('/local/term_management/index.php', 
                                      array('action' => 'delete', 'id' => $term->id, 'sesskey' => sesskey()));
            $deletelink = html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')), 
                                          array('title' => get_string('delete_term', 'local_term_management'),
                                                'onclick' => 'return confirm("' . get_string('confirm_delete', 'local_term_management') . '")'));
            $actions[] = $deletelink;
        }
        
        $row[] = implode(' ', $actions);
        
        $table->data[] = $row;
    }

    echo html_writer::table($table);
    echo html_writer::end_tag('form');
    
    // Add JavaScript for bulk operations
    echo html_writer::script('
        function toggleAllCheckboxes(checked) {
            var checkboxes = document.querySelectorAll(".term-checkbox");
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = checked;
            });
            document.getElementById("selectall").checked = checked;
        }
        
        function confirmBulkAction() {
            var selected = document.querySelectorAll(".term-checkbox:checked");
            if (selected.length === 0) {
                alert("' . get_string('no_terms_selected', 'local_term_management') . '");
                return false;
            }
            
            var action = document.querySelector("select[name=bulkaction]").value;
            if (!action) {
                alert("' . get_string('select_action', 'local_term_management') . '");
                return false;
            }
            
            if (action === "delete") {
                return confirm("' . get_string('confirm_bulk_delete', 'local_term_management') . '");
            }
            
            return confirm("' . get_string('confirm_bulk_action', 'local_term_management') . '");
        }
    ');
}

// Add pagination
if ($totalcount > $perpage) {
    echo html_writer::start_div('mt-3');
    
    // Build pagination URL
    $baseurl = new moodle_url($PAGE->url);
    if (!empty($search)) {
        $baseurl->param('search', $search);
    }
    if (!empty($status)) {
        $baseurl->param('status', $status);
    }
    if (!empty($datefrom)) {
        $baseurl->param('datefrom', $datefrom);
    }
    if (!empty($dateto)) {
        $baseurl->param('dateto', $dateto);
    }
    $baseurl->param('sort', $sort);
    $baseurl->param('dir', $dir);
    $baseurl->param('perpage', $perpage);
    
    echo $OUTPUT->paging_bar($totalcount, $page, $perpage, $baseurl);
    echo html_writer::end_div();
}

// Show results info
if (!empty($search) || !empty($status)) {
    echo html_writer::start_div('mt-2 text-muted');
    if (!empty($search) && !empty($status)) {
        echo get_string('search_status_results_info', 'local_term_management', array(
            'found' => $totalcount,
            'search' => s($search),
            'status' => get_string($status, 'local_term_management')
        ));
    } else if (!empty($search)) {
        echo get_string('search_results_info', 'local_term_management', array(
            'found' => $totalcount,
            'search' => s($search)
        ));
    } else if (!empty($status)) {
        echo get_string('status_results_info', 'local_term_management', array(
            'found' => $totalcount,
            'status' => get_string($status, 'local_term_management')
        ));
    }
    echo html_writer::end_div();
}

echo $OUTPUT->footer();
