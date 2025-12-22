/**
 * Popup Handler for Creating Products
 */

(function($) {
    'use strict';

    var currentWidgetModel = null;

    // Listen for popup open event
    $(document).on('vocalmeet:open-popup', function(e, data) {
        console.log('Popup open event received', data);
        currentWidgetModel = data.model;
        openPopup();
    });

    // Create popup HTML if it doesn't exist
    function createPopupHTML() {
        if ($('#vocalmeet-product-popup').length > 0) {
            return;
        }

        var popupHtml = '<div id="vocalmeet-product-popup" class="vocalmeet-popup-overlay">' +
            '<div class="vocalmeet-popup-content">' +
            '<button class="vocalmeet-popup-close">&times;</button>' +
            '<h2>Create New Product</h2>' +
            '<div class="vocalmeet-popup-message"></div>' +
            '<form id="vocalmeet-product-form" class="vocalmeet-popup-form">' +
            '<div class="form-group">' +
            '<label for="product_name">Product Name <span style="color: red;">*</span></label>' +
            '<input type="text" id="product_name" name="product_name" required>' +
            '</div>' +
            '<div class="form-group">' +
            '<label for="product_price">Product Price ($) <span style="color: red;">*</span></label>' +
            '<input type="number" id="product_price" name="product_price" step="0.01" min="0" required>' +
            '</div>' +
            '<button type="submit">Create Product</button>' +
            '</form>' +
            '</div>' +
            '</div>';

        $('body').append(popupHtml);

        // Bind events
        bindPopupEvents();
    }

    function bindPopupEvents() {
        // Close button
        $('.vocalmeet-popup-close').on('click', closePopup);

        // Click outside to close
        $('#vocalmeet-product-popup').on('click', function(e) {
            if ($(e.target).is('.vocalmeet-popup-overlay')) {
                closePopup();
            }
        });

        // ESC key to close
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#vocalmeet-product-popup').hasClass('active')) {
                closePopup();
            }
        });

        // Form submit
        $('#vocalmeet-product-form').on('submit', handleFormSubmit);
    }

    function openPopup() {
        createPopupHTML();
        
        // Reset form
        $('#vocalmeet-product-form')[0].reset();
        $('.vocalmeet-popup-message').removeClass('active success error').text('');

        // Show popup
        $('#vocalmeet-product-popup').addClass('active');
    }

    function closePopup() {
        $('#vocalmeet-product-popup').removeClass('active');
        currentWidgetModel = null;
    }

    function showMessage(message, type) {
        $('.vocalmeet-popup-message')
            .removeClass('success error')
            .addClass('active ' + type)
            .text(message);
    }

    function handleFormSubmit(e) {
        e.preventDefault();

        var $form = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        var productName = $('#product_name').val().trim();
        var productPrice = $('#product_price').val().trim();

        // Validate
        if (!productName || !productPrice) {
            showMessage('Please fill in all required fields.', 'error');
            return;
        }

        if (parseFloat(productPrice) <= 0) {
            showMessage('Price must be greater than 0.', 'error');
            return;
        }

        // Disable submit button
        $submitBtn.prop('disabled', true).text('Creating...');

        // AJAX request
        $.ajax({
            url: vocalmeetData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'vocalmeet_create_product',
                nonce: vocalmeetData.nonce,
                product_name: productName,
                product_price: productPrice
            },
            success: function(response) {
                console.log('AJAX response:', response);

                if (response.success) {
                    showMessage('Product created successfully!', 'success');

                    // Update widget model with product data
                    if (currentWidgetModel) {
                        currentWidgetModel.setSetting('product_id', response.data.product_id);
                        currentWidgetModel.setSetting('product_name', productName);
                        currentWidgetModel.setSetting('product_price', productPrice);
                        
                        console.log('Widget settings updated');
                    }

                    // Close popup after 1.5 seconds
                    setTimeout(function() {
                        closePopup();
                        $submitBtn.prop('disabled', false).text('Create Product');
                    }, 1500);
                } else {
                    showMessage(response.data || 'Failed to create product.', 'error');
                    $submitBtn.prop('disabled', false).text('Create Product');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
                showMessage('An error occurred. Please try again.', 'error');
                $submitBtn.prop('disabled', false).text('Create Product');
            }
        });
    }

})(jQuery);
