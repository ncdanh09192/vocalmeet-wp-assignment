/**
 * Elementor Editor Scripts
 * Handles widget behavior in the Elementor editor
 */

(function($) {
    'use strict';

    // Add button to widget panel when it opens
    elementor.hooks.addAction('panel/open_editor/widget', function(panel, model, view) {
        // Check if this is our widget
        if (model.get('widgetType') !== 'vocalmeet_create_product') {
            return;
        }

        console.log('VocalMeet widget panel opened');

        // Wait for panel content to be ready
        setTimeout(function() {
            addCreateProductButton(panel, model);
        }, 100);
    });

    function addCreateProductButton(panel, model) {
        // Check if button already exists
        if ($('.vocalmeet-panel-button').length > 0) {
            return;
        }

        // Get the content section
        var $contentSection = panel.$el.find('.elementor-control-content_section');
        
        if ($contentSection.length === 0) {
            console.log('Content section not found');
            return;
        }

        // Create button HTML
        var buttonHtml = '<div class="elementor-control elementor-control-separator vocalmeet-panel-button" style="margin: 15px 0;">' +
            '<div class="elementor-control-content">' +
            '<button type="button" class="vocalmeet-create-product-btn" style="width: 100%; padding: 12px; background-color: #93003c; color: #fff; border: none; border-radius: 3px; cursor: pointer; font-size: 14px; font-weight: 500;">' +
            '<i class="eicon-plus-circle"></i> Create New Product' +
            '</button>' +
            '</div>' +
            '</div>';

        // Insert button after the info text
        var $infoControl = $contentSection.find('.elementor-control-info_text');
        if ($infoControl.length > 0) {
            $infoControl.after(buttonHtml);
        } else {
            $contentSection.append(buttonHtml);
        }

        // Bind click event
        $('.vocalmeet-create-product-btn').off('click').on('click', function(e) {
            e.preventDefault();
            console.log('Create product button clicked');
            
            // Trigger popup with widget model ID
            $(document).trigger('vocalmeet:open-popup', {
                widgetId: model.get('id'),
                model: model
            });
        });

        console.log('Create product button added');
    }

})(jQuery);
