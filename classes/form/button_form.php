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
 * Button edit form for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_dash_grid\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for adding/editing navigation buttons.
 */
class button_form extends \moodleform {

    /** @var array Default colors. */
    const DEFAULT_COLORS = [
        '#E3F2FD' => 'color1',
        '#E8F5E9' => 'color2',
        '#FFF3E0' => 'color3',
        '#F3E5F5' => 'color4',
        '#FCE4EC' => 'color5',
        '#E0F2F1' => 'color6',
        '#FFFDE7' => 'color7',
        '#FFEBEE' => 'color8',
        '#E8EAF6' => 'color9',
        '#E0F7FA' => 'color10',
    ];

    /**
     * Form definition.
     */
    public function definition() {
        global $DB, $PAGE;

        $mform = $this->_form;

        // Hidden ID field for editing.
        $mform->addElement('hidden', 'id', 0);
        $mform->setType('id', PARAM_INT);

        // Button name.
        $mform->addElement('text', 'name', get_string('buttonname', 'block_dash_grid'), ['size' => '50']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('errornamerequired', 'block_dash_grid'), 'required', null, 'client');
        $mform->addHelpButton('name', 'buttonname', 'block_dash_grid');

        // Button URL.
        $mform->addElement('text', 'url', get_string('buttonurl', 'block_dash_grid'), ['size' => '50']);
        $mform->setType('url', PARAM_RAW);
        $mform->addRule('url', get_string('errorurlrequired', 'block_dash_grid'), 'required', null, 'client');
        $mform->addHelpButton('url', 'buttonurl', 'block_dash_grid');

        // Icon picker.
        $mform->addElement('text', 'icon', get_string('buttonicon', 'block_dash_grid'), [
            'size' => '30',
            'id' => 'id_icon_input',
            'data-icon-picker' => '1',
            'autocomplete' => 'off',
        ]);
        $mform->setType('icon', PARAM_TEXT);
        $mform->setDefault('icon', 'fa-link');
        $mform->addHelpButton('icon', 'buttonicon', 'block_dash_grid');

        // Role restrictions.
        $roles = $DB->get_records('role', [], 'sortorder ASC', 'id, shortname, name');
        $roleoptions = [];
        foreach ($roles as $role) {
            $roleoptions[$role->id] = role_get_name($role);
        }
        $select = $mform->addElement('select', 'roles', get_string('buttonroles', 'block_dash_grid'), $roleoptions);
        $select->setMultiple(true);
        $mform->addHelpButton('roles', 'buttonroles', 'block_dash_grid');

        // Color mode selection.
        $mform->addElement('header', 'colorheader', get_string('buttonbgcolor', 'block_dash_grid'));

        $colormodeoptions = [
            'default' => get_string('usedefaultcolor', 'block_dash_grid'),
            'custom' => get_string('usecustomcolor', 'block_dash_grid'),
        ];
        $mform->addElement('select', 'colormode', get_string('buttonbgcolor', 'block_dash_grid'), $colormodeoptions);
        $mform->setDefault('colormode', 'default');

        // Custom background color.
        $mform->addElement('text', 'bgcolor', get_string('buttonbgcolor', 'block_dash_grid'), [
            'size' => '10',
            'id' => 'id_bgcolor',
            'data-color-picker' => 'bg',
        ]);
        $mform->setType('bgcolor', PARAM_TEXT);
        $mform->hideIf('bgcolor', 'colormode', 'eq', 'default');

        // Icon color.
        $mform->addElement('text', 'iconcolor', get_string('buttoniconcolor', 'block_dash_grid'), [
            'size' => '10',
            'id' => 'id_iconcolor',
            'data-color-picker' => 'icon',
        ]);
        $mform->setType('iconcolor', PARAM_TEXT);
        $mform->setDefault('iconcolor', '#333333');
        $mform->addHelpButton('iconcolor', 'buttoniconcolor', 'block_dash_grid');

        // Sort order.
        $mform->addElement('text', 'sortorder', get_string('sortorder', 'block_dash_grid'), ['size' => '5']);
        $mform->setType('sortorder', PARAM_INT);
        $mform->setDefault('sortorder', 0);

        // Enabled.
        $mform->addElement('advcheckbox', 'enabled', get_string('enabled', 'block_dash_grid'));
        $mform->setDefault('enabled', 1);
        $mform->addHelpButton('enabled', 'enabled', 'block_dash_grid');

        $this->add_action_buttons();

        // Load icon picker JS.
        $PAGE->requires->js_call_amd('block_dash_grid/icon_picker', 'init');
    }

    /**
     * Validate form data.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        // Validate URL format - must start with /.
        if (!empty($data['url']) && strpos($data['url'], '/') !== 0) {
            $errors['url'] = get_string('errorinvalidurl', 'block_dash_grid');
        }

        // Validate hex colors.
        if (!empty($data['bgcolor']) && !preg_match('/^#[0-9A-Fa-f]{6}$/', $data['bgcolor'])) {
            $errors['bgcolor'] = 'Invalid color format. Use hex format like #FFFFFF';
        }

        if (!empty($data['iconcolor']) && !preg_match('/^#[0-9A-Fa-f]{6}$/', $data['iconcolor'])) {
            $errors['iconcolor'] = 'Invalid color format. Use hex format like #333333';
        }

        return $errors;
    }
}
