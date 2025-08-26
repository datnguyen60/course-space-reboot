<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bulk term creation page for Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('classes/form/bulk_form.php');

// Use admin setup to get automatic breadcrumb
admin_externalpage_setup('local_term_management_manage');

$context = context_system::instance();
require_capability('local/term_management:manage', $context);

$PAGE->set_url('/local/term_management/bulk_create.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('bulkcreation', 'local_term_management'));
$PAGE->set_heading(get_string('bulkcreation', 'local_term_management'));

// Set up breadcrumb navigation BEFORE header
$PAGE->navbar->add(get_string('termmanagement', 'local_term_management'), new moodle_url('/local/term_management/index.php'));
$PAGE->navbar->add(get_string('bulkcreation', 'local_term_management'));

$returnurl = new moodle_url('/local/term_management/index.php');

// Check if this is a confirmation request
$confirmed = optional_param('confirmed', 0, PARAM_INT);

if ($confirmed && confirm_sesskey()) {
    // Get data from URL parameters and reconstruct the data object
    $data = new stdClass();
    $data->year = required_param('year', PARAM_INT);
    $data->start_day = required_param('start_day', PARAM_INT);
    $data->duration_months = required_param('duration_months', PARAM_INT);
    $data->name_pattern = required_param('name_pattern', PARAM_TEXT);
    $data->code_pattern = required_param('code_pattern', PARAM_TEXT);
    
    // Get selected months
    for ($i = 1; $i <= 12; $i++) {
        $monthval = optional_param('month_' . $i, 0, PARAM_INT);
        if ($monthval) {
            $data->{'month_' . $i} = $monthval;
        }
    }
    
    // Generate and create terms
    $generatedterms = local_term_management_generate_bulk_terms($data);
    
    if (!empty($generatedterms)) {
        $created = 0;
        foreach ($generatedterms as $termdata) {
            try {
                local_term_management_create_term($termdata);
                $created++;
            } catch (Exception $e) {
                debugging('Error creating term: ' . $e->getMessage());
            }
        }
        
        $message = get_string('termscreatedsuccess', 'local_term_management', $created);
        redirect($returnurl, $message, null, \core\output\notification::NOTIFY_SUCCESS);
    } else {
        redirect($returnurl, get_string('notermstogenerate', 'local_term_management'), 
                null, \core\output\notification::NOTIFY_ERROR);
    }
}

$form = new local_term_management_bulk_form();

if ($form->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $form->get_data()) {
    
    // Debug: Log what data we received
    error_log('DEBUG: Form data received: ' . print_r($data, true));
    
    // Generate terms based on form data
    $generatedterms = local_term_management_generate_bulk_terms($data);
    
    error_log('DEBUG: Generated terms count: ' . count($generatedterms));
    
    if (empty($generatedterms)) {
        redirect($PAGE->url, get_string('notermstogenerate', 'local_term_management'), 
                null, \core\output\notification::NOTIFY_INFO);
    }
    
    if (!empty($data->preview) && empty($data->confirmed)) {
        // Set up breadcrumb for preview page
        $PAGE->navbar->add(get_string('preview_terms', 'local_term_management'));
        
        // Show preview
        echo $OUTPUT->header();
        
        echo $OUTPUT->heading(get_string('preview_terms', 'local_term_management'), 3);
        
        $table = new html_table();
        $table->head = array(
            get_string('termname', 'local_term_management'),
            get_string('termcode', 'local_term_management'),
            get_string('startdate', 'local_term_management'),
            get_string('enddate', 'local_term_management'),
            get_string('duration_months', 'local_term_management')
        );
        
        foreach ($generatedterms as $term) {
            $table->data[] = array(
                format_string($term->name),
                format_string($term->code),
                userdate($term->startdate, get_string('strftimedatefullshort')),
                userdate($term->enddate, get_string('strftimedatefullshort')),
                $term->duration_months . ' ' . get_string('months', 'moodle')
            );
        }
        
        echo html_writer::table($table);
        
        // Confirmation buttons
        echo $OUTPUT->heading(get_string('confirmcreation', 'local_term_management'), 3);
        
        // Create confirmation URL with all data as parameters
        $confirmurl = new moodle_url($PAGE->url);
        $confirmurl->param('confirmed', 1);
        $confirmurl->param('sesskey', sesskey());
        
        // Add all form data as URL parameters
        foreach ($data as $key => $value) {
            if ($key !== 'confirmed' && $key !== 'preview' && $key !== 'submitbutton') {
                $confirmurl->param($key, $value);
            }
        }
        
        echo html_writer::start_div('form-group mt-3');
        echo $OUTPUT->single_button($confirmurl, get_string('create_terms', 'local_term_management'), 'post', 
                                   array('type' => 'primary'));
        echo html_writer::link($PAGE->url, get_string('back', 'local_term_management'), 
                            array('class' => 'btn btn-secondary btn-lg ml-2'));
        echo html_writer::end_div();
        
        echo $OUTPUT->footer();
        exit;
    } else {
        // Create terms - Add debugging
        error_log('DEBUG: Entering create terms section');
        error_log('DEBUG: Data received: ' . print_r($data, true));
        error_log('DEBUG: Generated terms: ' . print_r($generatedterms, true));
        
        $created = 0;
        foreach ($generatedterms as $termdata) {
            try {
                error_log('DEBUG: Creating term: ' . $termdata->name);
                local_term_management_create_term($termdata);
                $created++;
                error_log('DEBUG: Successfully created term: ' . $termdata->name);
            } catch (Exception $e) {
                error_log('ERROR: Failed to create term: ' . $e->getMessage());
                debugging('Error creating term: ' . $e->getMessage());
            }
        }
        
        error_log('DEBUG: Total created: ' . $created);
        $message = get_string('termscreatedsuccess', 'local_term_management', $created);
        redirect($returnurl, $message, null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();

$form->display();

echo $OUTPUT->footer();
