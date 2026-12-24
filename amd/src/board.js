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
 * Puts drawing boards in circuit questions and in their editing form.
 *
 * @module     qtype_ngspice/board
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['filter_ngspice/viewer'], function(Viewer) {
    return {
        question: (id, workerUrl) => {
            const root = document.getElementById(id);
            const input = root.querySelector('input[type=hidden]');
            const options = JSON.parse(root.dataset.options);
            options.onChange = (text) => {
                if (input) {
                    // The quiz watches hidden fields by itself and saves the answer.
                    input.value = text;
                }
            };
            return Viewer.mount(root.querySelector('[data-region=board]'), workerUrl, options);
        },
        form: (workerUrl) => {
            ['startdrawing', 'solution'].forEach((name) => {
                const area = document.getElementById('id_' + name);
                const place = document.createElement('div');
                area.after(place);
                area.hidden = true;
                area.style.display = 'none';
                const mount = (target) => Viewer.mount(target, workerUrl, {
                    original: area.value,
                    saved: '',
                    share: true,
                    onChange: (text) => {
                        area.value = text;
                        area.dispatchEvent(new Event('change', {bubbles: true}));
                    },
                });
                const holder = document.createElement('div');
                holder.style.width = '100%';
                holder.append(place);
                area.after(holder);
                if (name === 'solution') {
                    // Most solutions begin as the starting circuit.
                    const copy = document.createElement('button');
                    copy.type = 'button';
                    copy.className = 'btn btn-secondary btn-sm mb-2';
                    copy.textContent = area.dataset.copy;
                    copy.addEventListener('click', () => {
                        area.value = document.getElementById('id_startdrawing').value;
                        const fresh = document.createElement('div');
                        holder.replaceChildren(copy, fresh);
                        mount(fresh);
                    });
                    holder.prepend(copy);
                }
                mount(place);
            });
        },
    };
});
