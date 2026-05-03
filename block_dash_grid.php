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
 * Block dash_grid main class.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Quick Navigation Grid block class.
 */
class block_dash_grid extends block_base {

    /** @var array Default colors for auto-assignment (soft, accessible colors). */
    const DEFAULT_COLORS = [
        '#E3F2FD', // Soft Blue
        '#E8F5E9', // Soft Green
        '#FFF3E0', // Soft Orange
        '#F3E5F5', // Soft Purple
        '#FCE4EC', // Soft Pink
        '#E0F2F1', // Soft Teal
        '#FFFDE7', // Soft Yellow
        '#FFEBEE', // Soft Red
        '#E8EAF6', // Soft Indigo
        '#E0F7FA', // Soft Cyan
    ];

    /**
     * Initialize block.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_dash_grid');
    }

    /**
     * Allow multiple instances.
     *
     * @return bool
     */
    public function instance_allow_multiple() {
        return false;
    }

    /**
     * Allow configuration.
     *
     * @return bool
     */
    public function instance_allow_config() {
        return false;
    }

    /**
     * Where can this block be displayed.
     *
     * @return array
     */
    public function applicable_formats() {
        return [
            'my' => true,
            'site-index' => true,
            'course-view' => false,
            'mod' => false,
        ];
    }

    /**
     * Has global config.
     *
     * @return bool
     */
    public function has_config() {
        return true;
    }

    /**
     * Get block content.
     *
     * @return stdClass|null
     */
    public function get_content() {
        global $USER, $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        $buttons = $this->get_visible_buttons();

        if (empty($buttons)) {
            return $this->content;
        }

        $grid = new \block_dash_grid\output\grid($buttons);
        $renderer = $this->page->get_renderer('block_dash_grid');
        $this->content->text = $renderer->render($grid);

        return $this->content;
    }

    /**
     * Get buttons visible to the current user.
     *
     * @return array
     */
    protected function get_visible_buttons(): array {
        global $DB, $USER;

        $buttons = $DB->get_records('block_dash_grid_buttons', ['enabled' => 1], 'sortorder ASC');

        if (empty($buttons)) {
            return [];
        }

        $userroles = $this->get_user_role_ids();
        $visiblebuttons = [];
        $colorindex = 0;

        foreach ($buttons as $button) {
            // Check role restrictions.
            if (!empty($button->roles)) {
                $allowedroles = json_decode($button->roles, true);
                if (!empty($allowedroles) && empty(array_intersect($userroles, $allowedroles))) {
                    continue;
                }
            }

            // Auto-assign color if not set.
            if (empty($button->bgcolor)) {
                $button->bgcolor = self::DEFAULT_COLORS[$colorindex % count(self::DEFAULT_COLORS)];
                $colorindex++;
            }

            $visiblebuttons[] = $button;
        }

        return $visiblebuttons;
    }

    /**
     * Get all role IDs assigned to the current user.
     *
     * @return array
     */
    protected function get_user_role_ids(): array {
        global $USER, $DB;

        $sql = "SELECT DISTINCT ra.roleid
                  FROM {role_assignments} ra
                 WHERE ra.userid = :userid";
        $roles = $DB->get_records_sql($sql, ['userid' => $USER->id]);

        return array_keys($roles);
    }
}
