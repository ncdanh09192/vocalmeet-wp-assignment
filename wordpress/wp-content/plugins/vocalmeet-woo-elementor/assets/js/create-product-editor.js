(function($) {
	'use strict';

	/**
	 * Hook into widget panel open event
	 * Adds "Create Product" button when our widget panel is opened
	 */
	elementor.hooks.addAction('panel/open_editor/widget', function(panel, model, view) {
		if (model.get('widgetType') !== 'vocalmeet_create_product') {
			return;
		}

		setTimeout(function() {
			addCreateProductButton(panel, model);
		}, 100);
	});

	/**
	 * Add "Create New Product" button to widget panel
	 */
	function addCreateProductButton(panel, model) {
		// Prevent duplicate buttons
		if ($('.create-product-button-wrapper').length > 0) {
			return;
		}

		var $section = panel.$el.find('.elementor-control-product_section');
		if ($section.length === 0) {
			return;
		}

		var buttonHtml =
			'<div class="create-product-button-wrapper elementor-control" style="margin-top: 15px;">' +
				'<button type="button" class="elementor-button elementor-button-success create-product-btn" style="width: 100%;">' +
					'<i class="eicon-plus-circle"></i> Create New Product' +
				'</button>' +
			'</div>';

		var $info = $section.find('.elementor-control-product_info');
		if ($info.length > 0) {
			$info.after(buttonHtml);
		} else {
			$section.append(buttonHtml);
		}

		$('.create-product-btn').on('click', function(e) {
			e.preventDefault();
			showProductForm(model);
		});
	}

	/**
	 * Display product creation modal
	 */
	function showProductForm(model) {
		$('#create-product-modal').remove();

		var modalHtml = `
			<div id="create-product-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 999999; display: flex; align-items: center; justify-content: center;">
				<div class="modal-content" style="background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
					<h2 style="margin-top: 0; color: #2c3e50;">Create New Product</h2>
					<form id="product-form">
						<div style="margin-bottom: 20px;">
							<label style="display: block; margin-bottom: 8px; font-weight: 600; color: #34495e;">Product Name *</label>
							<input type="text" id="modal-product-name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
						</div>
						<div style="margin-bottom: 20px;">
							<label style="display: block; margin-bottom: 8px; font-weight: 600; color: #34495e;">Product Price ($) *</label>
							<input type="number" id="modal-product-price" step="0.01" min="0.01" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
						</div>
						<div class="modal-message" style="padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none;"></div>
						<div style="display: flex; gap: 10px; justify-content: flex-end;">
							<button type="button" class="cancel-btn" style="padding: 10px 20px; background: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">Cancel</button>
							<button type="submit" class="submit-btn" style="padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">Create Product</button>
						</div>
					</form>
				</div>
			</div>
		`;

		$('body').append(modalHtml);

		// Close modal handlers
		$('#create-product-modal .cancel-btn, #create-product-modal').on('click', function(e) {
			if (e.target === this) {
				$('#create-product-modal').remove();
			}
		});

		// Form submit handler
		$('#product-form').on('submit', function(e) {
			e.preventDefault();
			handleProductCreation(model);
		});
	}

	/**
	 * Handle product creation via AJAX
	 */
	function handleProductCreation(model) {
		var productName = $('#modal-product-name').val().trim();
		var productPrice = $('#modal-product-price').val().trim();

		if (!productName || !productPrice || parseFloat(productPrice) <= 0) {
			showModalMessage('Please fill in all fields correctly.', 'error');
			return;
		}

		var $submitBtn = $('.submit-btn');
		var originalText = $submitBtn.html();
		$submitBtn.prop('disabled', true).html('<i class="eicon-loading eicon-animation-spin"></i> Creating...');
		$('.cancel-btn').prop('disabled', true);

		$.ajax({
			url: vocalmeetData.ajaxUrl,
			type: 'POST',
			data: {
				action: 'vocalmeet_elementor_create_product',
				nonce: vocalmeetData.nonce,
				product_name: productName,
				product_price: productPrice
			},
			success: function(response) {
				if (response.success) {
					updateWidgetWithProduct(model, response.data);
					showModalMessage('Product created successfully!', 'success');

					setTimeout(function() {
						$('#create-product-modal').remove();
					}, 1500);
				} else {
					showModalMessage('Error: ' + (response.data || 'Unknown error'), 'error');
					$submitBtn.prop('disabled', false).html(originalText);
					$('.cancel-btn').prop('disabled', false);
				}
			},
			error: function() {
				showModalMessage('Failed to create product. Please try again.', 'error');
				$submitBtn.prop('disabled', false).html(originalText);
				$('.cancel-btn').prop('disabled', false);
			}
		});
	}

	/**
	 * Update widget settings with product data and auto-save
	 */
	function updateWidgetWithProduct(model, productData) {
		model.setSetting('product_id', productData.product_id);
		model.setSetting('product_name', productData.product_name);
		model.setSetting('product_price', productData.product_price);

		elementor.saver.setFlagEditorChange(true);
		elementor.saver.saveEditor({
			status: 'publish',
			onSuccess: function() {
				setTimeout(function() {
					elementor.reloadPreview();
				}, 500);
			}
		});
	}

	/**
	 * Show message in modal
	 */
	function showModalMessage(message, type) {
		var $msg = $('.modal-message');
		$msg.removeClass('success error')
			.addClass(type)
			.css({
				'display': 'block',
				'background-color': type === 'success' ? '#d4edda' : '#f8d7da',
				'border': '1px solid ' + (type === 'success' ? '#c3e6cb' : '#f5c6cb'),
				'color': type === 'success' ? '#155724' : '#721c24'
			})
			.text(message);
	}

})(jQuery);
