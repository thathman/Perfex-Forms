/**
 * Perfex Form Builder — Builder JavaScript
 *
 * Handles drag-and-drop from palette to canvas, field reordering,
 * property editing, and AJAX save.
 */
(function($) {
    'use strict';

    // ─── State ───────────────────────────────────────────
    var fields = [];          // Array of field objects
    var selectedIndex = -1;   // Currently selected field index
    var isDirty = false;
    var saveTimeout = null;

    // Field type configurations
    var fieldTypes = {
        text:          { icon: 'fa-font',               label: 'Short Text',      hasPlaceholder: true,  hasOptions: false },
        textarea:      { icon: 'fa-align-left',          label: 'Long Text',       hasPlaceholder: true,  hasOptions: false },
        email:         { icon: 'fa-envelope-o',          label: 'Email',           hasPlaceholder: true,  hasOptions: false },
        number:        { icon: 'fa-hashtag',             label: 'Number',          hasPlaceholder: true,  hasOptions: false },
        phone:         { icon: 'fa-phone',               label: 'Phone',           hasPlaceholder: true,  hasOptions: false },
        date:          { icon: 'fa-calendar',            label: 'Date',            hasPlaceholder: false, hasOptions: false },
        time:          { icon: 'fa-clock-o',             label: 'Time',            hasPlaceholder: false, hasOptions: false },
        select:        { icon: 'fa-caret-square-o-down', label: 'Dropdown',        hasPlaceholder: true,  hasOptions: true },
        multi_select:  { icon: 'fa-list-ul',             label: 'Multi Select',    hasPlaceholder: true,  hasOptions: true },
        radio:         { icon: 'fa-dot-circle-o',        label: 'Multiple Choice', hasPlaceholder: false, hasOptions: true },
        checkbox:      { icon: 'fa-check-square-o',      label: 'Checkboxes',      hasPlaceholder: false, hasOptions: true },
        file_upload:   { icon: 'fa-cloud-upload',        label: 'File Upload',     hasPlaceholder: false, hasOptions: false },
        rating:        { icon: 'fa-star',                label: 'Rating',          hasPlaceholder: false, hasOptions: false },
        scale:         { icon: 'fa-sliders',             label: 'Linear Scale',    hasPlaceholder: false, hasOptions: false },
        heading:       { icon: 'fa-header',              label: 'Heading',         hasPlaceholder: false, hasOptions: false },
        section_break: { icon: 'fa-minus',               label: 'Section Break',   hasPlaceholder: false, hasOptions: false }
    };

    // ─── Init ────────────────────────────────────────────
    $(function() {
        // Load existing fields
        if (typeof PF !== 'undefined' && PF.existingFields) {
            fields = PF.existingFields.map(function(f) {
                return {
                    field_type:       f.field_type || 'text',
                    label:            f.label || '',
                    description:      f.description || '',
                    placeholder:      f.placeholder || '',
                    is_required:      parseInt(f.is_required) || 0,
                    options:          f.options || [],
                    validation_rules: f.validation_rules || {},
                    settings:         f.settings || {}
                };
            });
        }

        renderCanvas();
        initDragDrop();
        bindEvents();
    });

    // ─── Drag & Drop ─────────────────────────────────────
    function initDragDrop() {
        // Make palette items draggable
        $('.pf-palette-item').draggable({
            helper: 'clone',
            connectToSortable: '#pf-fields-list',
            revert: 'invalid',
            zIndex: 9999,
            appendTo: 'body',
            start: function(e, ui) {
                // Empty-state block can intercept drops; hide during drag.
                $('#pf-canvas-empty').hide();
                ui.helper.addClass('pf-dragging');
            },
            stop: function() {
                // Restore empty-state only if no real fields exist.
                if (fields.length === 0) {
                    $('#pf-canvas-empty').show();
                }
            }
        });

        // Make canvas sortable
        $('#pf-fields-list').sortable({
            handle: '.pf-field-drag-handle',
            placeholder: 'pf-field-placeholder',
            tolerance: 'pointer',
            receive: function(e, ui) {
                // A new field was dropped from the palette.
                var type = ui.item.data('type') || ui.helper.data('type') || ui.item.attr('data-type') || ui.helper.attr('data-type');
                if (type && fieldTypes[type]) {
                    // Determine drop position from placeholder/item position.
                    var dropIndex = ui.item.index();
                    if (dropIndex < 0 || dropIndex > fields.length) {
                        dropIndex = fields.length;
                    }

                    // Replace temporary sortable item with real field in state.
                    ui.item.remove();
                    var newField = createDefaultField(type);
                    fields.splice(dropIndex, 0, newField);
                    selectedIndex = dropIndex;
                    isDirty = true;
                    renderCanvas();
                    showProperties(selectedIndex);
                    autoSave();
                } else {
                    // Invalid drop artifact cleanup.
                    ui.item.remove();
                    if (fields.length === 0) {
                        $('#pf-canvas-empty').show();
                    }
                }
            },
            update: function(e, ui) {
                // Only handle reorder (not new drops from palette).
                if (!ui.item.data('type') && !ui.item.attr('data-type')) {
                    reorderFromDOM();
                    isDirty = true;
                    autoSave();
                }
            }
        });
    }

    // ─── Create default field ────────────────────────────
    function createDefaultField(type) {
        var field = {
            field_type:       type,
            label:            '',
            description:      '',
            placeholder:      '',
            is_required:      0,
            options:          [],
            validation_rules: {},
            settings:         {}
        };

        // Default options for choice fields
        if (fieldTypes[type].hasOptions) {
            field.options = ['Option 1', 'Option 2', 'Option 3'];
        }

        return field;
    }

    // ─── Render Canvas ───────────────────────────────────
    function renderCanvas() {
        var $list = $('#pf-fields-list');
        $list.empty();

        if (fields.length === 0) {
            $('#pf-canvas-empty').show();
        } else {
            $('#pf-canvas-empty').hide();
        }

        fields.forEach(function(field, index) {
            var config = fieldTypes[field.field_type] || fieldTypes.text;
            var label = field.label || PF.labels.untitled;
            var isSelected = (index === selectedIndex);

            var html = '<div class="pf-field-card ' + (isSelected ? 'pf-field-selected' : '') + '" data-index="' + index + '">';
            html += '  <div class="pf-field-drag-handle"><i class="fa fa-grip-vertical"></i><span class="pf-field-order">' + (index + 1) + '</span></div>';
            html += '  <div class="pf-field-body">';
            html += '    <div class="pf-field-type-badge"><i class="fa ' + config.icon + '"></i> ' + config.label + '</div>';
            html += '    <div class="pf-field-label">' + escapeHtml(label);
            if (field.is_required) {
                html += ' <span class="text-danger">*</span>';
            }
            html += '</div>';

            if (field.description) {
                html += '    <div class="pf-field-desc">' + escapeHtml(field.description) + '</div>';
            }

            // Field preview based on type
            html += '    <div class="pf-field-preview">' + renderFieldPreview(field) + '</div>';

            html += '  </div>';
            html += '  <div class="pf-field-actions">';
            html += '    <button class="btn btn-xs btn-default pf-btn-dup-field" data-index="' + index + '" title="Duplicate"><i class="fa fa-clone"></i></button>';
            html += '    <button class="btn btn-xs btn-danger pf-btn-del-field" data-index="' + index + '" title="Delete"><i class="fa fa-trash"></i></button>';
            html += '  </div>';
            html += '</div>';

            $list.append(html);
        });

        // Re-init sortable if needed
        if ($list.hasClass('ui-sortable')) {
            $list.sortable('refresh');
        }
    }

    // ─── Field Preview ───────────────────────────────────
    function renderFieldPreview(field) {
        var type = field.field_type;
        var ph = field.placeholder || '';

        switch(type) {
            case 'text':
            case 'email':
            case 'phone':
                return '<input type="text" class="form-control input-sm" placeholder="' + escapeHtml(ph || type) + '" disabled>';
            case 'number':
                return '<input type="number" class="form-control input-sm" placeholder="' + escapeHtml(ph || '0') + '" disabled>';
            case 'textarea':
                return '<textarea class="form-control input-sm" rows="2" placeholder="' + escapeHtml(ph) + '" disabled></textarea>';
            case 'date':
                return '<input type="date" class="form-control input-sm" disabled>';
            case 'time':
                return '<input type="time" class="form-control input-sm" disabled>';
            case 'select':
            case 'multi_select':
                var opts = '<select class="form-control input-sm" disabled' + (type === 'multi_select' ? ' multiple' : '') + '>';
                opts += '<option>' + escapeHtml(ph || 'Select...') + '</option>';
                (field.options || []).forEach(function(o) {
                    opts += '<option>' + escapeHtml(o) + '</option>';
                });
                opts += '</select>';
                return opts;
            case 'radio':
                return (field.options || []).map(function(o) {
                    return '<label class="radio-inline"><input type="radio" disabled> ' + escapeHtml(o) + '</label>';
                }).join('');
            case 'checkbox':
                return (field.options || []).map(function(o) {
                    return '<label class="checkbox-inline"><input type="checkbox" disabled> ' + escapeHtml(o) + '</label>';
                }).join('');
            case 'file_upload':
                return '<div class="pf-file-preview"><i class="fa fa-cloud-upload fa-2x"></i><br><small>Click or drag to upload</small></div>';
            case 'rating':
                return '<span class="pf-stars">' + '★'.repeat(5) + '</span>';
            case 'scale':
                var nums = '';
                for (var i = 1; i <= 10; i++) {
                    nums += '<span class="pf-scale-num">' + i + '</span>';
                }
                return '<div class="pf-scale-row">' + nums + '</div>';
            case 'heading':
                return '<div class="pf-heading-preview"><strong>' + escapeHtml(field.label || 'Section Heading') + '</strong></div>';
            case 'section_break':
                return '<hr class="tw-my-1">';
            default:
                return '<input type="text" class="form-control input-sm" disabled>';
        }
    }

    // ─── Properties Panel ────────────────────────────────
    function showProperties(index) {
        if (index < 0 || index >= fields.length) {
            hideProperties();
            return;
        }

        selectedIndex = index;
        var field = fields[index];
        var config = fieldTypes[field.field_type] || fieldTypes.text;

        // Highlight card
        $('.pf-field-card').removeClass('pf-field-selected');
        $('.pf-field-card[data-index="' + index + '"]').addClass('pf-field-selected');

        // Show properties
        $('#pf-props-empty').hide();
        $('#pf-props-content').show();
        $('#pf-props-type-label').html('<i class="fa ' + config.icon + ' tw-mr-1"></i> ' + config.label);

        // Populate fields
        $('#pf-prop-label').val(field.label);
        $('#pf-prop-description').val(field.description);
        $('#pf-prop-placeholder').val(field.placeholder);
        $('#pf-prop-required').prop('checked', field.is_required == 1);

        // Show/hide placeholder
        if (config.hasPlaceholder) {
            $('#pf-prop-placeholder-group').show();
        } else {
            $('#pf-prop-placeholder-group').hide();
        }

        // Show/hide options
        if (config.hasOptions) {
            $('#pf-prop-options-group').show();
            renderOptionsEditor(field.options || []);
        } else {
            $('#pf-prop-options-group').hide();
        }
    }

    function hideProperties() {
        selectedIndex = -1;
        $('#pf-props-empty').show();
        $('#pf-props-content').hide();
        $('.pf-field-card').removeClass('pf-field-selected');
    }

    // ─── Options Editor ──────────────────────────────────
    function renderOptionsEditor(options) {
        var $list = $('#pf-options-list');
        $list.empty();

        options.forEach(function(opt, i) {
            var html = '<div class="pf-option-row" data-option-index="' + i + '">';
            html += '  <i class="fa fa-grip-vertical pf-option-handle tw-mr-1 tw-cursor-move"></i>';
            html += '  <input type="text" class="form-control input-sm pf-option-input" value="' + escapeHtml(opt) + '">';
            html += '  <button class="btn btn-xs btn-link text-danger pf-btn-remove-option tw-ml-1" data-oi="' + i + '"><i class="fa fa-times"></i></button>';
            html += '</div>';
            $list.append(html);
        });

        // Make options sortable
        $list.sortable({
            handle: '.pf-option-handle',
            update: function() {
                syncOptionsFromDOM();
            }
        });
    }

    function syncOptionsFromDOM() {
        if (selectedIndex < 0) return;
        var opts = [];
        $('#pf-options-list .pf-option-input').each(function() {
            opts.push($(this).val());
        });
        fields[selectedIndex].options = opts;
        isDirty = true;
        renderCanvas();
        autoSave();
    }

    // ─── Reorder from DOM ────────────────────────────────
    function reorderFromDOM() {
        var newOrder = [];
        $('#pf-fields-list .pf-field-card').each(function() {
            var idx = parseInt($(this).data('index'));
            if (!isNaN(idx) && fields[idx]) {
                newOrder.push(fields[idx]);
            }
        });
        fields = newOrder;
        renderCanvas();
    }

    // ─── Events ──────────────────────────────────────────
    function bindEvents() {
        // Select a field
        $(document).on('click', '.pf-field-card', function(e) {
            if ($(e.target).closest('.pf-btn-dup-field, .pf-btn-del-field').length) return;
            var idx = parseInt($(this).data('index'));
            showProperties(idx);
        });

        // Click canvas background to deselect
        $(document).on('click', '.pf-canvas', function(e) {
            if ($(e.target).hasClass('pf-canvas') || $(e.target).hasClass('pf-canvas-empty')) {
                hideProperties();
            }
        });

        // Property changes
        $('#pf-prop-label').on('input', function() {
            if (selectedIndex >= 0) {
                fields[selectedIndex].label = $(this).val();
                isDirty = true;
                renderCanvas();
                autoSave();
            }
        });

        $('#pf-prop-description').on('input', function() {
            if (selectedIndex >= 0) {
                fields[selectedIndex].description = $(this).val();
                isDirty = true;
                renderCanvas();
                autoSave();
            }
        });

        $('#pf-prop-placeholder').on('input', function() {
            if (selectedIndex >= 0) {
                fields[selectedIndex].placeholder = $(this).val();
                isDirty = true;
                renderCanvas();
                autoSave();
            }
        });

        $('#pf-prop-required').on('change', function() {
            if (selectedIndex >= 0) {
                fields[selectedIndex].is_required = $(this).is(':checked') ? 1 : 0;
                isDirty = true;
                renderCanvas();
                autoSave();
            }
        });

        // Option input change
        $(document).on('input', '.pf-option-input', function() {
            syncOptionsFromDOM();
        });

        // Add option
        $('#pf-btn-add-option').on('click', function() {
            if (selectedIndex >= 0) {
                if (!fields[selectedIndex].options) fields[selectedIndex].options = [];
                fields[selectedIndex].options.push('Option ' + (fields[selectedIndex].options.length + 1));
                isDirty = true;
                renderOptionsEditor(fields[selectedIndex].options);
                renderCanvas();
                autoSave();
            }
        });

        // Remove option
        $(document).on('click', '.pf-btn-remove-option', function() {
            if (selectedIndex >= 0) {
                var oi = parseInt($(this).data('oi'));
                fields[selectedIndex].options.splice(oi, 1);
                isDirty = true;
                renderOptionsEditor(fields[selectedIndex].options);
                renderCanvas();
                autoSave();
            }
        });

        // Duplicate field (from card)
        $(document).on('click', '.pf-btn-dup-field', function(e) {
            e.stopPropagation();
            var idx = parseInt($(this).data('index'));
            duplicateField(idx);
        });

        // Delete field (from card)
        $(document).on('click', '.pf-btn-del-field', function(e) {
            e.stopPropagation();
            var idx = parseInt($(this).data('index'));
            removeField(idx);
        });

        // Duplicate from properties panel
        $('#pf-btn-duplicate-field').on('click', function() {
            if (selectedIndex >= 0) duplicateField(selectedIndex);
        });

        // Remove from properties panel
        $('#pf-btn-remove-field').on('click', function() {
            if (selectedIndex >= 0) removeField(selectedIndex);
        });

        // Save button
        $('#pf-btn-save').on('click', function() {
            saveFields(true);
        });

        // Title change (save via settings endpoint)
        var titleTimeout;
        $('#pf-form-title').on('input', function() {
            clearTimeout(titleTimeout);
            var title = $(this).val();
            titleTimeout = setTimeout(function() {
                var data = {};
                data[PF.csrfTokenName] = PF.csrfHash;
                data.title = title;
                $.post(PF.saveSettingsUrl, data);
            }, 1000);
        });

        // Double-click palette item to add to end
        $(document).on('dblclick', '.pf-palette-item', function() {
            var type = $(this).data('type');
            if (type && fieldTypes[type]) {
                var newField = createDefaultField(type);
                fields.push(newField);
                selectedIndex = fields.length - 1;
                isDirty = true;
                renderCanvas();
                showProperties(selectedIndex);
                autoSave();

                // Scroll canvas to bottom
                var $canvas = $('.pf-canvas-wrapper');
                $canvas.scrollTop($canvas[0].scrollHeight);
            }
        });
    }

    // ─── Field Actions ───────────────────────────────────
    function duplicateField(index) {
        var clone = JSON.parse(JSON.stringify(fields[index]));
        fields.splice(index + 1, 0, clone);
        selectedIndex = index + 1;
        isDirty = true;
        renderCanvas();
        showProperties(selectedIndex);
        autoSave();
    }

    function removeField(index) {
        fields.splice(index, 1);
        if (selectedIndex === index) {
            hideProperties();
        } else if (selectedIndex > index) {
            selectedIndex--;
        }
        isDirty = true;
        renderCanvas();
        autoSave();
    }

    // ─── Save ────────────────────────────────────────────
    function autoSave() {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(function() {
            saveFields(false);
        }, 2000);
    }

    function saveFields(showAlert) {
        if (!isDirty && !showAlert) return;

        var data = {};
        data[PF.csrfTokenName] = PF.csrfHash;
        data.fields = JSON.stringify(fields);

        $('#pf-btn-save').prop('disabled', true).html('<i class="fa fa-spinner fa-spin tw-mr-1"></i> Saving...');

        $.post(PF.saveFieldsUrl, data, function(response) {
            var res = (typeof response === 'string') ? JSON.parse(response) : response;
            isDirty = false;
            $('#pf-btn-save').prop('disabled', false).html('<i class="fa fa-check tw-mr-1"></i> ' + PF.labels.saved);

            setTimeout(function() {
                $('#pf-btn-save').html('<i class="fa fa-check tw-mr-1"></i> Save Form');
            }, 2000);

            if (showAlert && res.success) {
                alert_float('success', res.message);
            }
        }).fail(function() {
            $('#pf-btn-save').prop('disabled', false).html('<i class="fa fa-check tw-mr-1"></i> Save Form');
            alert_float('danger', 'Error saving form. Please try again.');
        });
    }

    // ─── Helpers ─────────────────────────────────────────
    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

})(jQuery);
