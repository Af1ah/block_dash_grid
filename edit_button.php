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
 * Add/edit navigation button for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = optional_param('id', 0, PARAM_INT);

require_login();
$context = context_system::instance();
require_capability('block/dash_grid:manage', $context);

$PAGE->set_url(new moodle_url('/blocks/dash_grid/edit_button.php', ['id' => $id]));
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');

if ($id) {
    $button = $DB->get_record('block_dash_grid_buttons', ['id' => $id], '*', MUST_EXIST);
    $PAGE->set_title(get_string('editbutton', 'block_dash_grid'));
    $PAGE->set_heading(get_string('editbutton', 'block_dash_grid'));
} else {
    $button = new stdClass();
    $button->id = 0;
    $PAGE->set_title(get_string('addbutton', 'block_dash_grid'));
    $PAGE->set_heading(get_string('addbutton', 'block_dash_grid'));
}

$form = new \block_dash_grid\form\button_form();

// Set existing data.
if ($id) {
    $formdata = clone $button;
    // Decode roles JSON for the form.
    if (!empty($button->roles)) {
        $formdata->roles = json_decode($button->roles, true);
    }
    // Set color mode.
    $formdata->colormode = empty($button->bgcolor) ? 'default' : 'custom';
    $form->set_data($formdata);
}

if ($form->is_cancelled()) {
    redirect(new moodle_url('/blocks/dash_grid/manage.php'));
} else if ($data = $form->get_data()) {
    $record = new stdClass();
    $record->name = $data->name;
    $record->url = $data->url;
    $record->icon = $data->icon;
    $record->roles = !empty($data->roles) ? json_encode($data->roles) : null;
    $record->iconcolor = $data->iconcolor ?: '#333333';
    $record->sortorder = (int)$data->sortorder;
    $record->enabled = (int)$data->enabled;
    $record->timemodified = time();

    // Handle color mode.
    if ($data->colormode === 'custom' && !empty($data->bgcolor)) {
        $record->bgcolor = $data->bgcolor;
    } else {
        $record->bgcolor = null; // Will use auto-assigned color.
    }

    if ($data->id) {
        $record->id = $data->id;
        $DB->update_record('block_dash_grid_buttons', $record);
    } else {
        $record->timecreated = time();
        $DB->insert_record('block_dash_grid_buttons', $record);
    }

    redirect(
        new moodle_url('/blocks/dash_grid/manage.php'),
        get_string('buttonsaved', 'block_dash_grid'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading($id ? get_string('editbutton', 'block_dash_grid') : get_string('addbutton', 'block_dash_grid'));
$form->display();
echo $OUTPUT->footer();
