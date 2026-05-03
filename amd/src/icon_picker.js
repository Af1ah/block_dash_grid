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
 * Icon picker module for block_dash_grid.
 *
 * @module     block_dash_grid/icon_picker
 * @copyright  2026 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Common Font Awesome icons used in Moodle.
const ICONS = [
    'fa-home', 'fa-book', 'fa-graduation-cap', 'fa-calendar', 'fa-users',
    'fa-user', 'fa-cog', 'fa-cogs', 'fa-envelope', 'fa-bell',
    'fa-clipboard', 'fa-file', 'fa-file-text', 'fa-folder', 'fa-folder-open',
    'fa-clock-o', 'fa-check', 'fa-check-circle', 'fa-times', 'fa-times-circle',
    'fa-plus', 'fa-plus-circle', 'fa-minus', 'fa-minus-circle', 'fa-edit',
    'fa-pencil', 'fa-trash', 'fa-download', 'fa-upload', 'fa-search',
    'fa-question', 'fa-question-circle', 'fa-info', 'fa-info-circle', 'fa-exclamation',
    'fa-exclamation-circle', 'fa-exclamation-triangle', 'fa-star', 'fa-star-o', 'fa-heart',
    'fa-thumbs-up', 'fa-thumbs-down', 'fa-comment', 'fa-comments', 'fa-share',
    'fa-link', 'fa-external-link', 'fa-sign-in', 'fa-sign-out', 'fa-lock',
    'fa-unlock', 'fa-key', 'fa-shield', 'fa-globe', 'fa-map-marker',
    'fa-flag', 'fa-bookmark', 'fa-tag', 'fa-tags', 'fa-trophy',
    'fa-certificate', 'fa-bar-chart', 'fa-pie-chart', 'fa-line-chart', 'fa-table',
    'fa-list', 'fa-list-ul', 'fa-list-ol', 'fa-th', 'fa-th-large',
    'fa-th-list', 'fa-tasks', 'fa-filter', 'fa-sort', 'fa-refresh',
    'fa-sync', 'fa-play', 'fa-pause', 'fa-stop', 'fa-forward',
    'fa-backward', 'fa-video-camera', 'fa-camera', 'fa-image', 'fa-music',
    'fa-headphones', 'fa-microphone', 'fa-volume-up', 'fa-volume-down', 'fa-code',
    'fa-terminal', 'fa-database', 'fa-cloud', 'fa-cloud-upload', 'fa-cloud-download',
    'fa-wifi', 'fa-bluetooth', 'fa-laptop', 'fa-desktop', 'fa-tablet',
    'fa-mobile', 'fa-print', 'fa-fax', 'fa-paperclip', 'fa-scissors',
    'fa-copy', 'fa-paste', 'fa-save', 'fa-undo', 'fa-redo',
    'fa-bullhorn', 'fa-rss', 'fa-paper-plane', 'fa-rocket', 'fa-lightbulb-o',
    'fa-puzzle-piece', 'fa-magic', 'fa-wrench', 'fa-hammer', 'fa-flask',
    'fa-sitemap', 'fa-building', 'fa-university', 'fa-hospital-o', 'fa-ambulance',
    'fa-medkit', 'fa-stethoscope', 'fa-heartbeat', 'fa-wheelchair', 'fa-user-md',
    'fa-graduation-cap', 'fa-mortar-board', 'fa-pencil-square-o', 'fa-language', 'fa-book',
    'fa-newspaper-o', 'fa-calculator', 'fa-percent', 'fa-money', 'fa-credit-card',
    'fa-shopping-cart', 'fa-shopping-bag', 'fa-gift', 'fa-birthday-cake', 'fa-cutlery',
    'fa-coffee', 'fa-beer', 'fa-glass', 'fa-tree', 'fa-leaf',
    'fa-sun-o', 'fa-moon-o', 'fa-cloud', 'fa-bolt', 'fa-umbrella',
    'fa-fire', 'fa-tint', 'fa-anchor', 'fa-ship', 'fa-plane',
    'fa-car', 'fa-bus', 'fa-bicycle', 'fa-motorcycle', 'fa-subway',
    'fa-train', 'fa-truck', 'fa-taxi', 'fa-road', 'fa-map',
    'fa-compass', 'fa-location-arrow', 'fa-street-view', 'fa-binoculars', 'fa-eye',
    'fa-eye-slash', 'fa-hand-o-right', 'fa-hand-o-left', 'fa-hand-o-up', 'fa-hand-o-down',
    'fa-thumbs-o-up', 'fa-thumbs-o-down', 'fa-hand-peace-o', 'fa-hand-pointer-o', 'fa-hand-rock-o',
    'fa-hand-paper-o', 'fa-hand-scissors-o', 'fa-hand-lizard-o', 'fa-hand-spock-o', 'fa-smile-o',
    'fa-frown-o', 'fa-meh-o', 'fa-user-circle', 'fa-user-circle-o', 'fa-user-plus',
    'fa-user-times', 'fa-users', 'fa-group', 'fa-address-book', 'fa-address-card',
    'fa-id-badge', 'fa-id-card', 'fa-vcard', 'fa-handshake-o', 'fa-bath',
    'fa-podcast', 'fa-window-maximize', 'fa-window-minimize', 'fa-window-restore', 'fa-window-close',
];

/**
 * Initialize icon picker.
 */
export const init = () => {
    const input = document.querySelector('[data-icon-picker="1"]');
    if (!input) {
        return;
    }

    // Create dropdown container.
    const container = document.createElement('div');
    container.className = 'icon-picker-container';
    input.parentNode.insertBefore(container, input);
    container.appendChild(input);

    // Create dropdown.
    const dropdown = document.createElement('div');
    dropdown.className = 'icon-picker-dropdown';
    container.appendChild(dropdown);

    // Create preview element.
    const preview = document.createElement('div');
    preview.className = 'icon-picker-selected';
    container.appendChild(preview);

    /**
     * Update preview.
     */
    const updatePreview = () => {
        const icon = input.value || 'fa-link';
        preview.innerHTML = `<i class="fa ${icon}"></i> <span>${icon}</span>`;
    };

    /**
     * Filter and render icons.
     *
     * @param {string} filter Search filter.
     */
    const renderIcons = (filter = '') => {
        const filterLower = filter.toLowerCase();
        const filteredIcons = ICONS.filter(icon => icon.toLowerCase().includes(filterLower));

        dropdown.innerHTML = filteredIcons.slice(0, 50).map(icon => `
            <div class="icon-picker-item" data-icon="${icon}">
                <i class="fa ${icon}"></i>
                <span class="icon-name">${icon}</span>
            </div>
        `).join('');
    };

    // Event: Focus on input shows dropdown.
    input.addEventListener('focus', () => {
        renderIcons(input.value);
        dropdown.classList.add('show');
    });

    // Event: Input filters icons.
    input.addEventListener('input', () => {
        renderIcons(input.value);
    });

    // Event: Click on icon selects it.
    dropdown.addEventListener('click', (e) => {
        const item = e.target.closest('.icon-picker-item');
        if (item) {
            input.value = item.dataset.icon;
            updatePreview();
            dropdown.classList.remove('show');
        }
    });

    // Event: Click outside closes dropdown.
    document.addEventListener('click', (e) => {
        if (!container.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });

    // Event: Keyboard navigation.
    input.addEventListener('keydown', (e) => {
        const items = dropdown.querySelectorAll('.icon-picker-item');
        const active = dropdown.querySelector('.icon-picker-item:hover');
        let index = Array.from(items).indexOf(active);

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            index = Math.min(index + 1, items.length - 1);
            items[index]?.scrollIntoView({block: 'nearest'});
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            index = Math.max(index - 1, 0);
            items[index]?.scrollIntoView({block: 'nearest'});
        } else if (e.key === 'Enter' && items[index]) {
            e.preventDefault();
            input.value = items[index].dataset.icon;
            updatePreview();
            dropdown.classList.remove('show');
        } else if (e.key === 'Escape') {
            dropdown.classList.remove('show');
        }
    });

    // Initialize preview.
    updatePreview();
};
