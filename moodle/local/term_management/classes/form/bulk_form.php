<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bulk term creation form for Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once("$CFG->libdir/formslib.php");

class local_term_management_bulk_form extends moodleform {

    protected function definition() {
        $mform = $this->_form;

        // Basic configuration
        $mform->addElement('header', 'bulkconfig', get_string('bulkcreation', 'local_term_management'));

        // Year
        $currentyear = date('Y');
        $years = array();
        for ($i = $currentyear - 1; $i <= $currentyear + 5; $i++) {
            $years[$i] = $i;
        }
        $mform->addElement('select', 'year', get_string('year', 'local_term_management'), $years);
        $mform->setDefault('year', $currentyear);

        // Start day of month (for all selected months)
        $days = array();
        for ($i = 1; $i <= 31; $i++) {
            $days[$i] = $i;
        }
        $mform->addElement('select', 'start_day', get_string('startday', 'local_term_management'), $days);
        $mform->setDefault('start_day', 1);

        // Duration in months
        $durations = array();
        for ($i = 1; $i <= 6; $i++) {
            $durations[$i] = $i . ' ' . get_string('months', 'moodle');
        }
        $mform->addElement('select', 'duration_months', get_string('duration_months', 'local_term_management'), $durations);
        $mform->setDefault('duration_months', 1);

        // Month selection (multiple select with checkboxes)
        $mform->addElement('header', 'monthselection', get_string('month_selection', 'local_term_management'));
        
        $months = array(
            1 => 'Tháng 1 (January)',
            2 => 'Tháng 2 (February)', 
            3 => 'Tháng 3 (March)',
            4 => 'Tháng 4 (April)',
            5 => 'Tháng 5 (May)',
            6 => 'Tháng 6 (June)',
            7 => 'Tháng 7 (July)',
            8 => 'Tháng 8 (August)',
            9 => 'Tháng 9 (September)',
            10 => 'Tháng 10 (October)',
            11 => 'Tháng 11 (November)',
            12 => 'Tháng 12 (December)'
        );
        
        // Add checkboxes for each month
        foreach ($months as $monthnum => $monthname) {
            $mform->addElement('checkbox', 'month_' . $monthnum, $monthname);
        }
        
        // Quick preset buttons
        $presetbuttons = html_writer::tag('div', 
            html_writer::tag('button', get_string('select_school_year', 'local_term_management'), 
                array('type' => 'button', 'onclick' => 'selectSchoolYear()', 'class' => 'btn btn-sm btn-secondary mr-2')) .
            html_writer::tag('button', get_string('select_all_months', 'local_term_management'), 
                array('type' => 'button', 'onclick' => 'selectAllMonths()', 'class' => 'btn btn-sm btn-secondary mr-2')) .
            html_writer::tag('button', get_string('clear_selection', 'local_term_management'), 
                array('type' => 'button', 'onclick' => 'clearSelection()', 'class' => 'btn btn-sm btn-secondary')),
            array('class' => 'mb-3')
        );
        $mform->addElement('static', 'presets', get_string('quick_presets', 'local_term_management'), $presetbuttons);

        // Default to school year (exclude summer months)
        $mform->setDefault('month_1', 1);
        $mform->setDefault('month_2', 1);
        $mform->setDefault('month_3', 1);
        $mform->setDefault('month_4', 1);
        $mform->setDefault('month_5', 1);
        $mform->setDefault('month_10', 1);
        $mform->setDefault('month_11', 1);
        $mform->setDefault('month_12', 1);

        // Naming patterns
        $mform->addElement('header', 'namingpatterns', get_string('namingpatterns', 'local_term_management'));

        $mform->addElement('text', 'name_pattern', get_string('namepattern', 'local_term_management'), array('size' => 50));
        $mform->setType('name_pattern', PARAM_TEXT);
        $mform->addRule('name_pattern', get_string('required'), 'required', null, 'client');
        $mform->setDefault('name_pattern', 'Kỳ T{month} {year}');
        $mform->addHelpButton('name_pattern', 'namepattern_bulk', 'local_term_management');

        $mform->addElement('text', 'code_pattern', get_string('codepattern', 'local_term_management'), array('size' => 30));
        $mform->setType('code_pattern', PARAM_TEXT);
        $mform->addRule('code_pattern', get_string('required'), 'required', null, 'client');
        $mform->setDefault('code_pattern', 'T{month}_{year}_{time_short}');
        $mform->addHelpButton('code_pattern', 'codepattern_bulk', 'local_term_management');

        // Preview checkbox
        $mform->addElement('checkbox', 'preview', get_string('preview_before_create', 'local_term_management'));
        $mform->setDefault('preview', 1);

        // Hidden fields
        $mform->addElement('hidden', 'confirmed');
        $mform->setType('confirmed', PARAM_INT);

        // Add JavaScript for preset functions
        $mform->addElement('html', '
            <script>
            function selectSchoolYear() {
                // Clear all months first
                clearSelection();
                // Select school year months (1-5, 10-12)
                var schoolMonths = [1, 2, 3, 4, 5, 10, 11, 12];
                schoolMonths.forEach(function(month) {
                    var checkbox = document.getElementById("id_month_" + month);
                    if (checkbox) checkbox.checked = true;
                });
            }
            
            function selectAllMonths() {
                for (var i = 1; i <= 12; i++) {
                    var checkbox = document.getElementById("id_month_" + i);
                    if (checkbox) checkbox.checked = true;
                }
            }
            
            function clearSelection() {
                for (var i = 1; i <= 12; i++) {
                    var checkbox = document.getElementById("id_month_" + i);
                    if (checkbox) checkbox.checked = false;
                }
            }
            </script>
        ');

        // Buttons
        $this->add_action_buttons(true, get_string('create_terms', 'local_term_management'));
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        // Check if at least one month is selected
        $selectedmonths = array();
        for ($i = 1; $i <= 12; $i++) {
            if (!empty($data['month_' . $i])) {
                $selectedmonths[] = $i;
            }
        }
        
        if (empty($selectedmonths)) {
            $errors['month_1'] = get_string('error_no_months_selected', 'local_term_management');
        }

        // Validate start day for selected months
        if (!empty($data['start_day']) && !empty($selectedmonths)) {
            foreach ($selectedmonths as $month) {
                $maxdays = date('t', mktime(0, 0, 0, $month, 1, $data['year']));
                if ($data['start_day'] > $maxdays) {
                    $errors['start_day'] = get_string('error_invalid_day_for_month', 'local_term_management', array('month' => $month, 'day' => $data['start_day']));
                    break;
                }
            }
        }

        // Validate patterns contain required placeholders
        if (!empty($data['name_pattern']) && !preg_match('/\{(month|year|number)\}/', $data['name_pattern'])) {
            $errors['name_pattern'] = get_string('error:invalidnamepattern_bulk', 'local_term_management');
        }

        if (!empty($data['code_pattern']) && !preg_match('/\{(month|year|number)\}/', $data['code_pattern'])) {
            $errors['code_pattern'] = get_string('error:invalidcodepattern_bulk', 'local_term_management');
        }

        return $errors;
    }
}
