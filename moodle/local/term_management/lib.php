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
 * Library functions for the Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Extends navigation to add Term Management link.
 *
 * @param global_navigation $navigation
 */
function local_term_management_extend_navigation(global_navigation $navigation) {
    global $PAGE;
    
    if (has_capability('local/term_management:view', context_system::instance())) {
        $node = $navigation->add(
            get_string('termmanagement', 'local_term_management'),
            new moodle_url('/local/term_management/index.php'),
            navigation_node::TYPE_CUSTOM,
            null,
            'term_management',
            new pix_icon('i/calendar', 'Terms')
        );
        $node->showinflatnavigation = true;
    }
}

/**
 * Add links to admin menu.
 */
function local_term_management_extend_settings_navigation($settingsnav, $context) {
    global $PAGE;
    
    if (has_capability('local/term_management:manage', context_system::instance()) && 
        $settingsnav->find('siteadministration', navigation_node::TYPE_SITE_ADMIN)) {
        
        $node = $settingsnav->find('siteadministration', navigation_node::TYPE_SITE_ADMIN);
        if ($node) {
            $termnode = $node->add(
                get_string('termmanagement', 'local_term_management'),
                new moodle_url('/local/term_management/index.php'),
                navigation_node::TYPE_SETTING
            );
        }
    }
}

/**
 * Get all terms.
 *
 * @param array $conditions Optional conditions
 * @param string $sort Optional sort order
 * @return array Array of term objects
 */
function local_term_management_get_terms($conditions = array(), $sort = 'sortorder ASC, startdate ASC') {
    global $DB;
    return $DB->get_records('local_term_management_terms', $conditions, $sort);
}

/**
 * Get terms with search, filtering, sorting and pagination support.
 *
 * @param string $search Search term
 * @param string $status Status filter
 * @param int $page Page number (0-based)
 * @param int $perpage Items per page
 * @param string $sort Sort field
 * @param string $dir Sort direction (asc/desc)
 * @param string $datefrom Date from filter
 * @param string $dateto Date to filter
 * @return array Array containing 'terms' and 'totalcount'
 */
function local_term_management_get_terms_paginated($search = '', $status = '', $page = 0, $perpage = 25, $sort = 'startdate', $dir = 'desc', $datefrom = '', $dateto = '') {
    global $DB;
    
    $params = array();
    $conditions = array();
    
    // Search conditions
    if (!empty($search)) {
        $conditions[] = '(' . $DB->sql_like('name', ':search1', false) . 
                       ' OR ' . $DB->sql_like('code', ':search2', false) . 
                       ' OR ' . $DB->sql_like('description', ':search3', false) . ')';
        $params['search1'] = '%' . $search . '%';
        $params['search2'] = '%' . $search . '%';
        $params['search3'] = '%' . $search . '%';
    }
    
    // Status filter
    if (!empty($status)) {
        $conditions[] = 'status = :status';
        $params['status'] = $status;
    }
    
    // Date range filters
    if (!empty($datefrom)) {
        $datefromts = strtotime($datefrom);
        if ($datefromts !== false) {
            $conditions[] = 'startdate >= :datefrom';
            $params['datefrom'] = $datefromts;
        }
    }
    
    if (!empty($dateto)) {
        $datetots = strtotime($dateto . ' 23:59:59');
        if ($datetots !== false) {
            $conditions[] = 'startdate <= :dateto';
            $params['dateto'] = $datetots;
        }
    }
    
    $searchsql = '';
    if (!empty($conditions)) {
        $searchsql = ' WHERE ' . implode(' AND ', $conditions);
    }
    
    // Validate sort field and direction
    $allowedsorts = array('name', 'code', 'startdate', 'enddate', 'status', 'sortorder');
    if (!in_array($sort, $allowedsorts)) {
        $sort = 'startdate';
    }
    $dir = (strtolower($dir) === 'asc') ? 'ASC' : 'DESC';
    
    // Build ORDER BY - prioritize sortorder if specified, then the selected sort
    $ordersql = '';
    if ($sort === 'sortorder') {
        $ordersql = "ORDER BY sortorder {$dir}, startdate DESC";
    } else {
        $ordersql = "ORDER BY {$sort} {$dir}, sortorder ASC";
    }
    
    // Get total count
    $countsql = "SELECT COUNT(*) FROM {local_term_management_terms}" . $searchsql;
    $totalcount = $DB->count_records_sql($countsql, $params);
    
    // Get records
    $sql = "SELECT * FROM {local_term_management_terms}" . $searchsql . " " . $ordersql;
    $terms = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
    
    return array(
        'terms' => $terms,
        'totalcount' => $totalcount
    );
}

/**
 * Get a specific term.
 *
 * @param int $id Term ID
 * @return object|false Term object or false if not found
 */
function local_term_management_get_term($id) {
    global $DB;
    return $DB->get_record('local_term_management_terms', array('id' => $id));
}

/**
 * Create a new term.
 *
 * @param object $data Term data
 * @return int Term ID
 */
function local_term_management_create_term($data) {
    global $DB, $USER;
    
    $data->createdby = $USER->id;
    $data->modifiedby = $USER->id;
    $data->timecreated = time();
    $data->timemodified = time();
    
    // Calculate end date from start date + duration
    if (!empty($data->duration_months)) {
        $data->enddate = strtotime("+{$data->duration_months} months", $data->startdate);
    }
    
    if (empty($data->sortorder)) {
        $data->sortorder = local_term_management_get_next_sortorder();
    }
    
    return $DB->insert_record('local_term_management_terms', $data);
}

/**
 * Update an existing term.
 *
 * @param object $data Term data (must include id)
 * @return bool Success
 */
function local_term_management_update_term($data) {
    global $DB, $USER;
    
    $data->modifiedby = $USER->id;
    $data->timemodified = time();
    
    // Recalculate end date if duration changed
    if (!empty($data->duration_months)) {
        $data->enddate = strtotime("+{$data->duration_months} months", $data->startdate);
    }
    
    return $DB->update_record('local_term_management_terms', $data);
}

/**
 * Delete a term.
 *
 * @param int $id Term ID
 * @return bool Success
 */
function local_term_management_delete_term($id) {
    global $DB;
    return $DB->delete_records('local_term_management_terms', array('id' => $id));
}

/**
 * Get the next sort order for terms.
 *
 * @return int Next sort order
 */
function local_term_management_get_next_sortorder() {
    global $DB;
    
    $max = $DB->get_field_sql('SELECT MAX(sortorder) FROM {local_term_management_terms}');
    return $max + 10;
}

/**
 * Format term duration for display.
 *
 * @param int $startdate Start timestamp
 * @param int $enddate End timestamp
 * @return string Formatted duration
 */
function local_term_management_format_duration($startdate, $enddate) {
    return userdate($startdate, get_string('strftimedatefullshort')) . ' - ' . 
           userdate($enddate, get_string('strftimedatefullshort'));
}

/**
 * Get status options for terms.
 *
 * @return array Array of status options
 */
function local_term_management_get_status_options() {
    return array(
        'draft' => get_string('draft', 'local_term_management'),
        'active' => get_string('active', 'local_term_management'),
        'inactive' => get_string('inactive', 'local_term_management'),
        'completed' => get_string('completed', 'local_term_management')
    );
}

/**
 * Generate multiple terms based on bulk creation data.
 *
 * @param object $data Form data from bulk creation
 * @return array Array of generated term data
 */
function local_term_management_generate_bulk_terms($data) {
    $terms = array();
    
    // Get selected months
    $selectedmonths = array();
    for ($i = 1; $i <= 12; $i++) {
        if (!empty($data->{'month_' . $i})) {
            $selectedmonths[] = $i;
        }
    }
    
    if (empty($selectedmonths)) {
        return $terms; // No months selected
    }
    
    $startday = $data->start_day;
    $year = $data->year;
    $durationmonths = $data->duration_months;
    $namepattern = $data->name_pattern;
    $codepattern = $data->code_pattern;
    
    // Sort months to create terms in chronological order
    sort($selectedmonths);
    
    $termnumber = 1;
    foreach ($selectedmonths as $month) {
        $startdate = mktime(0, 0, 0, $month, $startday, $year);
        $enddate = strtotime("+{$durationmonths} months", $startdate) - 1; // End of last day
        
        // Generate name and code using patterns
        $timestamp = time(); // Add timestamp for uniqueness
        $termname = local_term_management_apply_pattern($namepattern, $month, $year, $termnumber, $timestamp);
        $termcode = local_term_management_apply_pattern($codepattern, $month, $year, $termnumber, $timestamp);
        
        // Check for duplicates and handle intelligently
        $termname = local_term_management_ensure_unique_name($termname, $month, $year, $termnumber);
        $termcode = local_term_management_ensure_unique_code($termcode, $month, $year, $termnumber);
        
        $term = new stdClass();
        $term->name = $termname;
        $term->code = $termcode;
        $term->description = get_string('bulk_generated_term', 'local_term_management');
        $term->startdate = $startdate;
        $term->enddate = $enddate;
        $term->duration_months = $durationmonths;
        $term->status = 'draft';
        
        $terms[] = $term;
        $termnumber++;
    }
    
    return $terms;
}

/**
 * Apply pattern to generate term names/codes.
 *
 * @param string $pattern Pattern with placeholders
 * @param int $month Month number
 * @param int $year Year
 * @param int $number Term sequence number
 * @param int $timestamp Unix timestamp for uniqueness
 * @return string Generated string
 */
function local_term_management_apply_pattern($pattern, $month, $year, $number, $timestamp = null) {
    $result = $pattern;
    $result = str_replace('{month}', $month, $result);
    $result = str_replace('{year}', $year, $result);
    $result = str_replace('{number}', $number, $result);
    
    if ($timestamp !== null) {
        // Add timestamp placeholders for uniqueness
        $result = str_replace('{timestamp}', $timestamp, $result);
        $result = str_replace('{time}', date('His', $timestamp), $result); // HHMMSS format: 190911
        $result = str_replace('{time_readable}', date('H-i-s', $timestamp), $result); // HH-MM-SS format: 19-09-11
        $result = str_replace('{time_short}', date('Hi', $timestamp), $result); // HHMM format: 1909
        $result = str_replace('{date}', date('Ymd', $timestamp), $result); // YYYYMMDD format
        $result = str_replace('{datetime}', date('YmdHis', $timestamp), $result); // YYYYMMDDHHMMSS format
    }
    
    return $result;
}

/**
 * Ensure unique term name by appending number if needed.
 *
 * @param string $basename Base name to make unique
 * @param int $month Month for context
 * @param int $year Year for context  
 * @param int $termnumber Term sequence number
 * @return string Unique name
 */
function local_term_management_ensure_unique_name($basename, $month, $year, $termnumber) {
    global $DB;
    
    $finalname = $basename;
    $counter = 1;
    
    while ($DB->record_exists('local_term_management_terms', array('name' => $finalname))) {
        $counter++;
        $finalname = $basename . " ({$counter})";
    }
    
    return $finalname;
}

/**
 * Ensure unique term code by appending suffix if needed.
 *
 * @param string $basecode Base code to make unique
 * @param int $month Month for context
 * @param int $year Year for context
 * @param int $termnumber Term sequence number
 * @return string Unique code
 */
function local_term_management_ensure_unique_code($basecode, $month, $year, $termnumber) {
    global $DB;
    
    $finalcode = $basecode;
    $counter = 1;
    
    while ($DB->record_exists('local_term_management_terms', array('code' => $finalcode))) {
        $counter++;
        $finalcode = $basecode . "_" . str_pad($counter, 2, '0', STR_PAD_LEFT);
    }
    
    return $finalcode;
}

/**
 * Update term statuses based on current date.
 * DISABLED: Let admins manually control status changes.
 * 
 * Previously auto-activated draft terms, but this removes admin control
 * and may not fit real-world scenarios where terms need extensions.
 */
function local_term_management_update_auto_status() {
    // Disabled for manual control
    return;
    
    /*
    global $DB, $USER;
    
    $now = time();
    
    // Only update terms that have started to "active" status (if they were draft)
    // Don't auto-complete terms - let users manually manage this
    $sql = "UPDATE {local_term_management_terms} 
            SET status = 'active', 
                timemodified = ?,
                modifiedby = ?
            WHERE startdate <= ? 
            AND enddate >= ?
            AND status = 'draft'";
    
    $params = array($now, $USER->id, $now, $now);
    $DB->execute($sql, $params);
    */
}
