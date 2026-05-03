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
 * Language strings for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Quick Navigation Grid';
$string['dash_grid:addinstance'] = 'Add a new Quick Navigation Grid block';
$string['dash_grid:myaddinstance'] = 'Add a new Quick Navigation Grid block to Dashboard';
$string['dash_grid:manage'] = 'Manage navigation buttons';

// Settings and management.
$string['managebuttons'] = 'Manage navigation buttons';
$string['addbutton'] = 'Add new button';
$string['editbutton'] = 'Edit button';
$string['deletebutton'] = 'Delete button';
$string['deleteconfirm'] = 'Are you sure you want to delete this button?';
$string['buttonsaved'] = 'Button saved successfully';
$string['buttondeleted'] = 'Button deleted successfully';
$string['nobuttons'] = 'No navigation buttons configured yet.';

// Button form fields.
$string['buttonname'] = 'Button label';
$string['buttonname_help'] = 'Short, clear label for the button (e.g., "Courses", "Attendance")';
$string['buttonurl'] = 'URL / Moodle path';
$string['buttonurl_help'] = 'Internal Moodle path (e.g., /my/courses.php, /course/index.php)';
$string['buttonicon'] = 'Icon';
$string['buttonicon_help'] = 'Select a Font Awesome icon for this button';
$string['buttonroles'] = 'Restrict to roles';
$string['buttonroles_help'] = 'Select roles that can see this button. Leave empty to show to all users.';
$string['buttonbgcolor'] = 'Background color';
$string['buttonbgcolor_help'] = 'Select a background color or choose custom. If not selected, a default color will be assigned automatically.';
$string['buttoniconcolor'] = 'Icon color';
$string['buttoniconcolor_help'] = 'Select the icon color for contrast control.';
$string['sortorder'] = 'Sort order';
$string['usedefaultcolor'] = 'Use default (auto-assign)';
$string['usecustomcolor'] = 'Use custom color';
$string['searchicons'] = 'Search icons...';
$string['selecticon'] = 'Select icon';
$string['allroles'] = 'All roles';
$string['enabled'] = 'Enabled';
$string['enabled_help'] = 'Enable or disable this button';

// Default colors.
$string['color1'] = 'Soft Blue';
$string['color2'] = 'Soft Green';
$string['color3'] = 'Soft Orange';
$string['color4'] = 'Soft Purple';
$string['color5'] = 'Soft Pink';
$string['color6'] = 'Soft Teal';
$string['color7'] = 'Soft Yellow';
$string['color8'] = 'Soft Red';
$string['color9'] = 'Soft Indigo';
$string['color10'] = 'Soft Cyan';

// Validation.
$string['errorinvalidurl'] = 'Please enter a valid internal Moodle URL starting with /';
$string['errornamerequired'] = 'Button name is required';
$string['errorurlrequired'] = 'Button URL is required';

// Privacy.
$string['privacy:metadata'] = 'The Quick Navigation Grid block does not store any personal data.';
