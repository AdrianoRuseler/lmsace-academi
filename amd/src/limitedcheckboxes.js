define([], function() {
    'use strict';
    return {
        /**
         * Disable the other checkboxes of a setting when the maximum is selected.
         * @param {String} name Name of the setting in the form.
         * @param {Number} max Maximum of selected checkboxes.
         */
        init: function(name, max) {
            var boxes = Array.from(document.querySelectorAll('input[type="checkbox"]')).filter(function(box) {
                return box.name.indexOf(name + '[') === 0;
            });
            var update = function() {
                var full = boxes.filter(function(box) {
                    return box.checked;
                }).length >= max;
                boxes.forEach(function(box) {
                    box.disabled = full && !box.checked;
                });
            };
            boxes.forEach(function(box) {
                box.addEventListener('change', update);
            });
            update();
        }
    };
});
