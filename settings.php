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
 * Settings for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Add external page under Appearance category.
    $ADMIN->add(
        'appearance',
        new admin_externalpage(
            'block_dash_grid_manage',
            get_string('pluginname', 'block_dash_grid'),
            new moodle_url('/blocks/dash_grid/manage.php'),
            'block/dash_grid:manage'
        )
    );

    // Add link in block settings as well.
    $settings->add(new admin_setting_heading(
        'block_dash_grid/manageheading',
        get_string('managebuttons', 'block_dash_grid'),
        html_writer::link(
            new moodle_url('/blocks/dash_grid/manage.php'),
            get_string('managebuttons', 'block_dash_grid'),
            ['class' => 'btn btn-primary']
        )
    ));
}
