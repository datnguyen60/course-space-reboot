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
 * Database upgrade script for Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

function xmldb_local_term_management_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    // Upgrade to version 2025082502 - Add duration_months field to terms table
    if ($oldversion < 2025082502) {
        
        // Define field duration_months to be added to local_term_management_terms
        $table = new xmldb_table('local_term_management_terms');
        $field = new xmldb_field('duration_months', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '3', 'startdate');
        
        // Conditionally launch add field duration_months
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        
        // Update existing records to have duration_months = 3 as default
        $DB->execute("UPDATE {local_term_management_terms} SET duration_months = 3 WHERE duration_months IS NULL OR duration_months = 0");
        
        // For existing records, recalculate enddate based on startdate + duration_months
        $terms = $DB->get_records('local_term_management_terms');
        foreach ($terms as $term) {
            if (!empty($term->startdate) && !empty($term->duration_months)) {
                $newenddate = strtotime("+{$term->duration_months} months", $term->startdate);
                $DB->set_field('local_term_management_terms', 'enddate', $newenddate, array('id' => $term->id));
            }
        }

        // Term management savepoint reached
        upgrade_plugin_savepoint(true, 2025082502, 'local', 'term_management');
    }

    // Upgrade to version 2025082503 - Create templates table
    if ($oldversion < 2025082503) {
        
        // Define table local_term_management_templates to be created
        $table = new xmldb_table('local_term_management_templates');

        // Adding fields to table local_term_management_templates
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('start_month', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('start_day', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('duration_months', XMLDB_TYPE_NUMBER, '4,1', null, XMLDB_NOTNULL, null, null);
        $table->add_field('terms_per_year', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '2');
        $table->add_field('name_pattern', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('code_pattern', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, null);
        $table->add_field('isactive', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1');
        $table->add_field('sortorder', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('createdby', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('modifiedby', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);

        // Adding keys to table local_term_management_templates
        $table->add_key('primary', XMLDB_KEY_PRIMARY, array('id'));
        $table->add_key('createdby', XMLDB_KEY_FOREIGN, array('createdby'), 'user', array('id'));
        $table->add_key('modifiedby', XMLDB_KEY_FOREIGN, array('modifiedby'), 'user', array('id'));

        // Adding indexes to table local_term_management_templates
        $table->add_index('isactive', XMLDB_INDEX_NOTUNIQUE, array('isactive'));
        $table->add_index('sortorder', XMLDB_INDEX_NOTUNIQUE, array('sortorder'));

        // Conditionally launch create table for local_term_management_templates
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Term management savepoint reached
        upgrade_plugin_savepoint(true, 2025082503, 'local', 'term_management');
    }

    // Upgrade to version 2025082504 - Update templates table structure
    if ($oldversion < 2025082504) {
        
        $table = new xmldb_table('local_term_management_templates');

        // Drop duration_months field and add end_month, end_day
        $field = new xmldb_field('duration_months');
        if ($dbman->field_exists($table, $field)) {
            $dbman->drop_field($table, $field);
        }

        // Add end_month field
        $field = new xmldb_field('end_month', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null, 'start_day');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Add end_day field
        $field = new xmldb_field('end_day', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null, 'end_month');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Add term_name field for single term templates
        $field = new xmldb_field('term_name', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'terms_per_year');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Make name_pattern and code_pattern nullable (for single term templates)
        $field = new xmldb_field('name_pattern', XMLDB_TYPE_CHAR, '100', null, null, null, null);
        $dbman->change_field_notnull($table, $field);

        $field = new xmldb_field('code_pattern', XMLDB_TYPE_CHAR, '50', null, null, null, null);
        $dbman->change_field_notnull($table, $field);

        // Term management savepoint reached
        upgrade_plugin_savepoint(true, 2025082504, 'local', 'term_management');
    }

    return true;
}
