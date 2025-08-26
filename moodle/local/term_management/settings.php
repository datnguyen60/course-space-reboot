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
 * Settings for the Term Management plugin.
 *
 * @package    local_term_management
 * @copyright  2025 Teaching Center
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($hassiteconfig) {

    // Add a new category under Site Administration.
    $ADMIN->add('root', new admin_category('local_term_management_category', 
                                          get_string('termmanagement', 'local_term_management')));

    // Add the main terms management page.
    $ADMIN->add('local_term_management_category', 
                new admin_externalpage('local_term_management_manage',
                                      get_string('termlist', 'local_term_management'),
                                      new moodle_url('/local/term_management/index.php'),
                                      'local/term_management:manage'));

    // Add settings page.
    $settings = new admin_settingpage('local_term_management_settings', 
                                    get_string('settings'));

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configtext('local_term_management/default_duration',
                                                   get_string('default_duration', 'local_term_management'),
                                                   get_string('default_duration_desc', 'local_term_management'),
                                                   1, PARAM_INT));
    }

    $ADMIN->add('local_term_management_category', $settings);
}
