/**
 * Product Form JavaScript
 * Handles AJAX submission for product creation form
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        const $form = $('#vocalmeet-product-form');
        const $submitBtn = $('#submit-product-btn');
        const $formMessage = $('#form-message');
        const $productInfo = $('#created-product-info');

        // Handle form submission
        $form.on('submit', function(e) {
            e.preventDefault();

            // Clear previous messages
            $formMessage.hide().removeClass('success error');
            $productInfo.hide();

            // Get form data
            const productName = $('#product-name').val().trim();
            const productPrice = $('#product-price').val();
            const nonce = $('[name="vocalmeet_nonce"]').val();

            // Client-side validation
            if (!productName) {
                showMessage('error', 'Product name is required');
                return;
            }

            if (!productPrice || parseFloat(productPrice) < 0) {
                showMessage('error', 'Valid product price is required');
                return;
            }

            // Disable form and show loading state
            $form.addClass('loading');
            $submitBtn.prop('disabled', true).text('Creating...');

            // Prepare data
            const data = {
                action: 'vocalmeet_create_product',
                nonce: nonce,
                product_name: productName,
                product_price: productPrice
            };

            // Make AJAX request
            $.ajax({
                url: vocalmeetFormData.ajaxUrl,
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        showMessage('success', response.data.message);

                        // Show product info
                        displayProductInfo(response.data.product);

                        // Reset form
                        $form[0].reset();
                    } else {
                        // Show error message
                        showMessage('error', response.data.message || 'Failed to create product');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    showMessage('error', 'An error occurred. Please try again.');
                },
                complete: function() {
                    // Re-enable form
                    $form.removeClass('loading');
                    $submitBtn.prop('disabled', false).text('Store Product');
                }
            });
        });

        /**
         * Show message
         */
        function showMessage(type, message) {
            $formMessage
                .removeClass('success error')
                .addClass(type)
                .html(message)
                .fadeIn();

            // Auto-hide success messages after 5 seconds
            if (type === 'success') {
                setTimeout(function() {
                    $formMessage.fadeOut();
                }, 5000);
            }
        }

        /**
         * Display created product info
         */
        function displayProductInfo(product) {
            $('#created-product-id').text(product.id);
            $('#created-product-name').text(product.name);
            $('#created-product-price').text(parseFloat(product.price).toFixed(2));
            $('#view-product-link').attr('href', product.permalink);
            $('#edit-product-link').attr('href', product.edit_url);

            $productInfo.fadeIn();

            // Scroll to product info
            $('html, body').animate({
                scrollTop: $productInfo.offset().top - 100
            }, 500);
        }

        // Input validation on blur
        $('#product-name').on('blur', function() {
            const value = $(this).val().trim();
            if (value.length > 0 && value.length < 3) {
                $(this).css('border-color', '#e74c3c');
            } else {
                $(this).css('border-color', '');
            }
        });

        $('#product-price').on('blur', function() {
            const value = parseFloat($(this).val());
            if (isNaN(value) || value < 0) {
                $(this).css('border-color', '#e74c3c');
            } else {
                $(this).css('border-color', '');
            }
        });

        // Format price input
        $('#product-price').on('change', function() {
            const value = parseFloat($(this).val());
            if (!isNaN(value) && value >= 0) {
                $(this).val(value.toFixed(2));
            }
        });
    });

})(jQuery);
