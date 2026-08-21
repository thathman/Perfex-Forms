/**
 * Perfex Form Builder — Public Form JavaScript
 *
 * Client-side validation and interactive features for public forms (classic mode).
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {

        // ─── Star Rating ─────────────────────────────────
        var ratings = document.querySelectorAll('.pf-rating');
        ratings.forEach(function(container) {
            var stars = container.querySelectorAll('.pf-star');
            var input = container.querySelector('input[type=hidden]');

            stars.forEach(function(star) {
                star.addEventListener('click', function() {
                    var val = parseInt(star.getAttribute('data-value'));
                    input.value = val;
                    stars.forEach(function(s) {
                        var sv = parseInt(s.getAttribute('data-value'));
                        s.classList.toggle('pf-star-active', sv <= val);
                    });
                });

                star.addEventListener('mouseenter', function() {
                    var val = parseInt(star.getAttribute('data-value'));
                    stars.forEach(function(s) {
                        var sv = parseInt(s.getAttribute('data-value'));
                        s.style.color = (sv <= val) ? '#ffb800' : '#ddd';
                    });
                });
            });

            container.addEventListener('mouseleave', function() {
                var currentVal = parseInt(input.value) || 0;
                stars.forEach(function(s) {
                    var sv = parseInt(s.getAttribute('data-value'));
                    s.style.color = '';
                    s.classList.toggle('pf-star-active', sv <= currentVal);
                });
            });
        });

        // ─── Client-side Validation ──────────────────────
        var form = document.getElementById('pf-public-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                var errors = [];
                var groups = form.querySelectorAll('.pf-field-group');

                groups.forEach(function(group) {
                    // Remove previous error states
                    group.classList.remove('pf-field-error');

                    var input = group.querySelector('input, textarea, select');
                    if (!input) return;

                    // Required check
                    if (input.hasAttribute('required')) {
                        var value = input.value.trim();

                        // Handle radio/checkbox groups
                        if (input.type === 'radio' || input.type === 'checkbox') {
                            var name = input.name;
                            var checked = group.querySelectorAll('input[name="' + name + '"]:checked, input[name="' + name + '[]"]:checked');
                            if (checked.length === 0) {
                                group.classList.add('pf-field-error');
                                errors.push('Required field');
                            }
                        } else if (value === '') {
                            group.classList.add('pf-field-error');
                            errors.push('Required field');
                        }
                    }

                    // Email validation
                    if (input.type === 'email' && input.value.trim() !== '') {
                        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value.trim())) {
                            group.classList.add('pf-field-error');
                            errors.push('Invalid email');
                        }
                    }
                });

                if (errors.length > 0) {
                    e.preventDefault();
                    // Scroll to first error
                    var firstError = form.querySelector('.pf-field-error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        }

        // ─── File Upload Label ───────────────────────────
        var fileInputs = document.querySelectorAll('.pf-file-input');
        fileInputs.forEach(function(input) {
            input.addEventListener('change', function() {
                var label = input.nextElementSibling;
                if (label && input.files.length > 0) {
                    var span = label.querySelector('span:last-child');
                    if (span) {
                        span.textContent = input.files[0].name;
                    }
                }
            });
        });

    });

})();
