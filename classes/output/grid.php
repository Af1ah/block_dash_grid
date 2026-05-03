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
 * Grid renderable for block_dash_grid.
 *
 * @package    block_dash_grid
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_dash_grid\output;

defined('MOODLE_INTERNAL') || die();

use renderable;
use renderer_base;
use templatable;

/**
 * Grid output class.
 */
class grid implements renderable, templatable {

    /** @var array Buttons to display. */
    protected array $buttons;

    /**
     * Constructor.
     *
     * @param array $buttons Array of button objects.
     */
    public function __construct(array $buttons) {
        $this->buttons = $buttons;
    }

    /**
     * Export data for template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        global $CFG;

        $items = [];

        foreach ($this->buttons as $button) {
            $url = $button->url;
            // Prepend wwwroot if URL starts with /.
            if (strpos($url, '/') === 0) {
                $url = $CFG->wwwroot . $url;
            }

            $items[] = [
                'id' => $button->id,
                'name' => format_string($button->name),
                'url' => $url,
                'icon' => $button->icon,
                'bgcolor' => $button->bgcolor,
                'iconcolor' => $button->iconcolor ?: '#333333',
            ];
        }

        return [
            'hasbuttons' => !empty($items),
            'buttons' => $items,
        ];
    }
}
