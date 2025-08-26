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
 * English language strings for Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Term Management';
$string['plugindesc'] = 'Manage academic terms for training center';
$string['term_management'] = 'Term Management';  // For backward compatibility

// Navigation
$string['termmanagement'] = 'Term Management';
$string['termlist'] = 'Terms List';
$string['addterm'] = 'Add New Term';
$string['editterm'] = 'Edit Term';
$string['templatemanagement'] = 'Template Management';
$string['templatelist'] = 'Templates List';
$string['addtemplate'] = 'Add New Template';
$string['edittemplate'] = 'Edit Template';
$string['generateterms'] = 'Generate Terms from Template';

// Form fields
$string['termname'] = 'Term Name';
$string['termcode'] = 'Term Code';
$string['description'] = 'Description';
$string['startdate'] = 'Start Date';
$string['duration_months'] = 'Duration (months)';
$string['enddate'] = 'End Date';
$string['enddate_calculated'] = 'End Date (auto-calculated)';
$string['isactive'] = 'Active';
$string['sortorder'] = 'Sort Order';
$string['duration'] = 'Duration';

// Actions
$string['edit'] = 'Edit';
$string['delete'] = 'Delete';
$string['view'] = 'View';
$string['back'] = 'Back';
$string['save'] = 'Save';
$string['cancel'] = 'Cancel';

// Messages
$string['termcreated'] = 'Term created successfully';
$string['termupdated'] = 'Term updated successfully';
$string['termdeleted'] = 'Term deleted successfully';
$string['noterms'] = 'No terms have been created yet';

// Errors
$string['error:termnotfound'] = 'Term not found';
$string['error:cannotcreateterm'] = 'Cannot create term';
$string['error:cannotupdateterm'] = 'Cannot update term';
$string['error:cannotdeleteterm'] = 'Cannot delete term';
$string['error:invaliddata'] = 'Invalid data';
$string['error:duplicatecode'] = 'Term code already exists';
$string['error:invalidduration'] = 'Duration must be between 1 and 12 months';
$string['error:cannotdeletetemplate'] = 'Cannot delete template';
$string['error:cannotcreatetemplate'] = 'Cannot create template';
$string['error:cannotupdatetemplate'] = 'Cannot update template';
$string['error:templatenotfound'] = 'Template not found';

// Status
$string['active'] = 'Active';
$string['inactive'] = 'Inactive';

// Confirmations
$string['confirmdelete'] = 'Are you sure you want to delete this term?';

// Settings
$string['settings'] = 'Settings';
$string['default_duration'] = 'Default Duration (months)';
$string['default_duration_desc'] = 'Default duration for new terms (1-12 months)';

// Privacy
$string['privacy:metadata'] = 'The Term Management plugin does not store any personal data.';

// Help text
$string['duration_help'] = 'Select term duration from 1 to 12 months. End date will be calculated automatically.';
$string['enddate_help'] = 'End date is calculated automatically based on start date and term duration.';

// Template management
$string['templateinfo'] = 'Template Information';
$string['templatename'] = 'Template Name';
$string['scheduleconfig'] = 'Schedule Configuration';
$string['startmonth'] = 'Start Month';
$string['startday'] = 'Start Day';
$string['endmonth'] = 'End Month';
$string['endday'] = 'End Day';
$string['termsperyear'] = 'Terms per Year';
$string['termper'] = 'term(s) per year';
$string['namingconfig'] = 'Naming Configuration';
$string['termname_single'] = 'Term Name (for single term)';
$string['namepattern'] = 'Name Pattern (for multiple terms)';
$string['codepattern'] = 'Code Pattern (for multiple terms)';
$string['namepattern_help'] = 'Use placeholders: {start_month} (8,1,2...), {year} (2025), {number} (1,2,3...)';
$string['codepattern_help'] = 'Use placeholders: {start_month} (8,1,2...), {year} (25), {number} (1,2,3...)';
$string['templatecreated'] = 'Template created successfully';
$string['templateupdated'] = 'Template updated successfully';
$string['templatedeleted'] = 'Template deleted successfully';
$string['notemplates'] = 'No templates have been created yet';
$string['error:invalidday'] = 'Invalid day for selected month';
$string['error:invalidnamepattern'] = 'Name pattern must contain at least one placeholder: {start_month}, {year}, or {number}';
$string['error:invalidcodepattern'] = 'Code pattern must contain at least one placeholder: {start_month}, {year}, or {number}';

// Term generation
$string['generatetermsfromtemplate'] = 'Generate Terms from Template';
$string['selecttemplate'] = 'Select Template';
$string['generateforyear'] = 'Generate for Year';
$string['previewterms'] = 'Preview Generated Terms';
$string['termsgeneratedsuccess'] = '{$a} terms generated successfully';
$string['notermstogenerate'] = 'No terms to generate for selected criteria';
$string['autogeneratedterm'] = 'Auto-generated from template: {$a}';
$string['confirmgeneration'] = 'Confirm Term Generation';
$string['confirmcreate'] = 'Create Terms';

// Additional missing strings
$string['schedule'] = 'Schedule';
$string['naming'] = 'Naming';
$string['months'] = 'months';
$string['manual'] = 'Manual';

// Additional strings
$string['schedule'] = 'Schedule';
$string['naming'] = 'Naming';
$string['manual'] = 'Manual';

// Legacy compatibility strings
$string['manage_terms'] = 'Manage Terms';
$string['add_term'] = 'Add New Term';
$string['edit_term'] = 'Edit Term';
$string['delete_term'] = 'Delete Term';
$string['name'] = 'Name';
$string['code'] = 'Code';
$string['status'] = 'Status';
$string['actions'] = 'Actions';
$string['confirm_delete'] = 'Are you sure you want to delete this term?';
$string['duration'] = 'Duration';
$string['term_management'] = 'Term Management';
$string['draft'] = 'Draft';
$string['completed'] = 'Completed';
$string['no_terms'] = 'No terms found';

// Term form strings
$string['term_name'] = 'Term Name';
$string['term_code'] = 'Term Code';
$string['start_date'] = 'Start Date';
$string['end_date_calculated'] = 'End Date (calculated)';
$string['will_be_calculated'] = 'Will be calculated automatically';
$string['duration_months_help'] = 'Enter duration in months (e.g., 3, 4.5)';
$string['term_name_help'] = 'Enter a descriptive name for this term';
$string['term_code_help'] = 'Enter a unique code for this term (e.g., FALL2025)';

// Error messages
$string['error_name_required'] = 'Term name is required';
$string['error_code_required'] = 'Term code is required';
$string['error_duration_required'] = 'Duration is required';
$string['sortorder'] = 'Sort Order';

// Seasons
$string['spring'] = 'Spring';
$string['summer'] = 'Summer';
$string['autumn'] = 'Autumn';
$string['winter'] = 'Winter';

// Status options
$string['status_draft'] = 'Draft';
$string['status_active'] = 'Active';
$string['status_inactive'] = 'Inactive';
$string['status_completed'] = 'Completed';

// Capabilities
$string['term_management:manage'] = 'Manage terms';
$string['term_management:view'] = 'View terms';

// Bulk creation
$string['bulk_create_terms'] = 'Bulk Create Terms';
$string['bulk_creation'] = 'Bulk Term Creation';
$string['bulkcreation'] = 'Bulk Term Creation';
$string['bulk_terms_info'] = 'Bulk Term Creation Information';
$string['month_selection'] = 'Month Selection';
$string['quick_presets'] = 'Quick Presets';
$string['select_school_year'] = 'Select School Year (Exclude Summer)';
$string['select_all_months'] = 'Select All Months';
$string['clear_selection'] = 'Clear Selection';
$string['year'] = 'Year';
$string['start_month'] = 'Start Month';
$string['start_day'] = 'Start Day';
$string['term_count'] = 'Number of Terms';
$string['termcount'] = 'Number of Terms';
$string['name_pattern'] = 'Name Pattern';
$string['namepattern_bulk'] = 'Name Pattern';
$string['namepattern_bulk_help'] = 'Create meaningful term names for students. Use placeholders: {month}, {year}, {number}. For uniqueness, system will auto-append (2), (3) if duplicates found. Examples: "Term {month}/{year}" → "Term 8/2025". Avoid timestamp placeholders in names - use them only in codes if needed.';
$string['codepattern_bulk_help'] = 'Create unique technical codes. Use placeholders: {month}, {year}, {number}, {timestamp}, {time}, {time_short} etc. System will auto-append _01, _02 if duplicates found. Examples: "T{month}_{year}" → "T8_2025" or "T{month}_{year}_{time_short}" → "T8_2025_1909" for guaranteed uniqueness.';
$string['pattern_help'] = 'Names should be student-friendly (avoid timestamps), codes can be technical. Use {month}, {year}, {number} for readable patterns. Timestamp placeholders: {timestamp}, {time}, {time_readable}, {time_short}, {date}, {datetime} - best used in codes only.';
$string['code_pattern'] = 'Code Pattern';
$string['codepattern_bulk'] = 'Code Pattern';
$string['codepattern_bulk_help'] = 'Use placeholders: {month} for month number, {year} for year, {number} for term sequence';
$string['pattern_help'] = 'Use placeholders: {month} for month number, {year} for year, {number} for term sequence';
$string['namingpatterns'] = 'Naming Patterns';
$string['preview_terms'] = 'Preview Terms';
$string['preview_before_create'] = 'Preview Before Create';
$string['confirmcreation'] = 'Confirm Creation';
$string['create_terms'] = 'Create Terms';
$string['bulk_generated_term'] = 'Bulk generated term';
$string['terms_created_successfully'] = '{$a} terms created successfully';
$string['termscreatedsuccess'] = '{$a} terms created successfully';
$string['notermstogenerate'] = 'No terms to generate for selected criteria';
$string['no_preview'] = 'No terms to preview';
$string['error_cannot_delete'] = 'Cannot delete term';
$string['term_deleted'] = 'Term deleted successfully';

// Bulk operations
$string['bulk_operations'] = 'Bulk Operations';
$string['select_all'] = 'Select All';
$string['select_none'] = 'Select None';
$string['set_status_active'] = 'Set Status: Active';
$string['set_status_inactive'] = 'Set Status: Inactive';
$string['set_status_completed'] = 'Set Status: Completed';
$string['set_status_draft'] = 'Set Status: Draft';
$string['delete_selected'] = 'Delete Selected';
$string['apply'] = 'Apply';
$string['no_terms_selected'] = 'Please select at least one term';
$string['select_action'] = 'Please select an action';
$string['confirm_bulk_delete'] = 'Are you sure you want to delete the selected terms?';
$string['confirm_bulk_action'] = 'Are you sure you want to apply this action to selected terms?';
$string['bulk_deleted_success'] = '{$a} terms deleted successfully';
$string['bulk_status_updated'] = '{$a} terms updated successfully';
$string['error_no_months_selected'] = 'Please select at least one month';
$string['error_invalid_day_for_month'] = 'Day {$a->day} is invalid for month {$a->month}';
$string['error:invalidnamepattern_bulk'] = 'Name pattern must contain at least one placeholder: {month}, {year}, or {number}';
$string['error:invalidcodepattern_bulk'] = 'Code pattern must contain at least one placeholder: {month}, {year}, or {number}';
$string['expired'] = 'Expired';

// Search and pagination
$string['search_terms'] = 'Search terms...';
$string['search_results_info'] = 'Found {$a->found} term(s) for "{$a->search}"';
$string['status_results_info'] = 'Found {$a->found} term(s) with status "{$a->status}"';
$string['search_status_results_info'] = 'Found {$a->found} term(s) for "{$a->search}" with status "{$a->status}"';
$string['no_terms_found'] = 'No terms found matching your search criteria';
$string['all_statuses'] = 'All Statuses';
$string['quick_filters'] = 'Quick Filters';
$string['filter'] = 'Filter';
$string['all'] = 'All';
$string['date_from'] = 'Date From';
$string['date_to'] = 'Date To';
$string['sort_by'] = 'Sort By';
$string['sort_direction'] = 'Sort Direction';
$string['ascending'] = 'Ascending';
$string['descending'] = 'Descending';
