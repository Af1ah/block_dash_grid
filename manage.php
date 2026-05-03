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
 * Manage navigation buttons for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/tablelib.php');

$delete = optional_param('delete', 0, PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

require_login();
$context = context_system::instance();
require_capability('block/dash_grid:manage', $context);

$PAGE->set_url(new moodle_url('/blocks/dash_grid/manage.php'));
$PAGE->set_context($context);
$PAGE->set_title(get_string('managebuttons', 'block_dash_grid'));
$PAGE->set_heading(get_string('managebuttons', 'block_dash_grid'));
$PAGE->set_pagelayout('admin');

// Handle delete action.
if ($delete && confirm_sesskey()) {
    if ($confirm) {
        $DB->delete_records('block_dash_grid_buttons', ['id' => $delete]);
        redirect(
            new moodle_url('/blocks/dash_grid/manage.php'),
            get_string('buttondeleted', 'block_dash_grid'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else {
        echo $OUTPUT->header();
        echo $OUTPUT->heading(get_string('deletebutton', 'block_dash_grid'));
        echo $OUTPUT->confirm(
            get_string('deleteconfirm', 'block_dash_grid'),
            new moodle_url('/blocks/dash_grid/manage.php', ['delete' => $delete, 'confirm' => 1, 'sesskey' => sesskey()]),
            new moodle_url('/blocks/dash_grid/manage.php')
        );
        echo $OUTPUT->footer();
        exit;
    }
}

// Default colors for display.
$defaultcolors = [
    '#E3F2FD', '#E8F5E9', '#FFF3E0', '#F3E5F5', '#FCE4EC',
    '#E0F2F1', '#FFFDE7', '#FFEBEE', '#E8EAF6', '#E0F7FA',
];

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managebuttons', 'block_dash_grid'));

// Add button link.
echo html_writer::start_div('mb-3');
echo html_writer::link(
    new moodle_url('/blocks/dash_grid/edit_button.php'),
    get_string('addbutton', 'block_dash_grid'),
    ['class' => 'btn btn-primary']
);
echo html_writer::end_div();

// Fetch all buttons.
$buttons = $DB->get_records('block_dash_grid_buttons', [], 'sortorder ASC');

if (empty($buttons)) {
    echo $OUTPUT->notification(get_string('nobuttons', 'block_dash_grid'), 'info');
} else {
    // Build table.
    $table = new html_table();
    $table->head = [
        get_string('sortorder', 'block_dash_grid'),
        get_string('buttonicon', 'block_dash_grid'),
        get_string('buttonname', 'block_dash_grid'),
        get_string('buttonurl', 'block_dash_grid'),
        get_string('buttonroles', 'block_dash_grid'),
        get_string('buttonbgcolor', 'block_dash_grid'),
        get_string('enabled', 'block_dash_grid'),
        '',
    ];
    $table->attributes['class'] = 'table table-striped dash-grid-manage-table';

    $colorindex = 0;
    foreach ($buttons as $button) {
        // Determine display color.
        $displaycolor = $button->bgcolor;
        if (empty($displaycolor)) {
            $displaycolor = $defaultcolors[$colorindex % count($defaultcolors)];
            $colorindex++;
        }

        // Get role names.
        $rolenames = get_string('allroles', 'block_dash_grid');
        if (!empty($button->roles)) {
            $roleids = json_decode($button->roles, true);
            if (!empty($roleids)) {
                $roles = $DB->get_records_list('role', 'id', $roleids, '', 'id, shortname, name');
                $names = [];
                foreach ($roles as $role) {
                    $names[] = role_get_name($role);
                }
                $rolenames = implode(', ', $names);
            }
        }

        // Build actions.
        $editurl = new moodle_url('/blocks/dash_grid/edit_button.php', ['id' => $button->id]);
        $deleteurl = new moodle_url('/blocks/dash_grid/manage.php', ['delete' => $button->id, 'sesskey' => sesskey()]);

        $actions = html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), ['class' => 'mr-2']);
        $actions .= html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')));

        $enabledicon = $button->enabled ?
            $OUTPUT->pix_icon('t/check', get_string('yes')) :
            $OUTPUT->pix_icon('t/block', get_string('no'));

        $table->data[] = [
            $button->sortorder,
            html_writer::tag('i', '', ['class' => 'fa ' . $button->icon . ' icon-preview']),
            format_string($button->name),
            s($button->url),
            $rolenames,
            html_writer::tag('span', '', ['class' => 'color-swatch', 'style' => 'background-color: ' . $displaycolor]),
            $enabledicon,
            $actions,
        ];
    }

    echo html_writer::table($table);
}

echo $OUTPUT->footer();
