(function ($) {
    'use strict';

    function variantKey($form) {
        var values = [];
        var $color = $form.find('input[name="color"]:checked');
        if ($color.length) values.push($color.val());
        $form.find('input[type="radio"][name^="attribute_id_"]:checked').each(function () {
            values.push($(this).val().replace(/\s+/g, ''));
        });
        return values.join('-');
    }

    function orderedKey($form, overrides) {
        var parts = [];
        var names = [];
        $form.find('input[type="radio"]').each(function () { var n=$(this).attr('name'); if(names.indexOf(n)<0) names.push(n); });
        names.sort(function (a,b) { if(a==='color') return -1; if(b==='color') return 1; return 0; });
        names.forEach(function (name) {
            var value = overrides && Object.prototype.hasOwnProperty.call(overrides, name) ? overrides[name] : $form.find('input[name="'+name+'"]:checked').val();
            if (value) parts.push(name === 'color' ? value : value.replace(/\s+/g, ''));
        });
        return parts.join('-');
    }

    function hasAvailableCombination($form, overrides) {
        var names = [];
        $form.find('input[type="radio"]').each(function () {
            var name = $(this).attr('name');
            if (names.indexOf(name) < 0) names.push(name);
        });
        names.sort(function (a, b) { if (a === 'color') return -1; if (b === 'color') return 1; return 0; });
        var stockMap = $form.data('stock-map') || {};
        var values = $.extend({}, overrides || {});
        function visit(index) {
            if (index >= names.length) return parseInt(stockMap[orderedKey($form, values)], 10) > 0;
            var name = names[index];
            if (Object.prototype.hasOwnProperty.call(values, name)) return visit(index + 1);
            var $checked = $form.find('input[name="' + name + '"]:checked');
            var $options = $checked.length ? $checked : $form.find('input[name="' + name + '"]');
            var found = false;
            $options.each(function () {
                values[name] = $(this).val();
                if (visit(index + 1)) { found = true; return false; }
            });
            delete values[name];
            return found;
        }
        return visit(0);
    }

    function selectFirstAvailable($form) {
        var names = [];
        $form.find('input[type="radio"]').each(function(){var n=$(this).attr('name');if(names.indexOf(n)<0)names.push(n);});
        names.sort(function(a,b){if(a==='color')return -1;if(b==='color')return 1;return 0;});
        var candidates = [{}];
        names.forEach(function(name){
            var next=[];
            candidates.forEach(function(combo){$form.find('input[name="'+name+'"]').each(function(){var copy=$.extend({},combo);copy[name]=$(this).val();next.push(copy);});});
            candidates=next;
        });
        var stockMap=$form.data('stock-map')||{};
        var valid=candidates.find(function(combo){return parseInt(stockMap[orderedKey($form,combo)],10)>0;});
        if(valid) Object.keys(valid).forEach(function(name){
            if (name !== 'color') $form.find('input[name="'+name+'"]').filter(function(){return this.value===valid[name];}).prop('checked',true);
        });
    }

    function syncOptionAvailability($form) {
        var stockMap = $form.data('stock-map') || {};
        var groups = [];
        $form.find('input[type="radio"]').each(function () { var n=$(this).attr('name'); if(groups.indexOf(n)<0) groups.push(n); });
        $form.find('input[type="radio"]').each(function () {
            var $input = $(this), name = $input.attr('name');
            var selected = {}; selected[name] = $input.val();
            var found = hasAvailableCombination($form, selected);
            $input.prop('disabled', !found).closest('label').toggleClass('variant-unavailable', !found);
        });
    }

    function syncColorPresentation($form) {
        var $selected = $form.find('input[name="color"]:checked');
        var $area = $form.find('.product-color-selector');
        var productId = $form.find('[name="id"]').val();
        var $preview = $form.find('.selected-color-card').first();
        if (!$preview.length && productId) $preview = $('#selected-color-card-' + productId);
        var $summary = $form.find('.product-selection-summary').first();
        if (!$summary.length && productId) $summary = $('#product-selection-summary-' + productId);
        $form.find('input[name="color"]').each(function () {
            var checked = this.checked;
            $(this).attr('aria-checked', checked ? 'true' : 'false');
            $(this).closest('.product-color-option').toggleClass('is-selected', checked);
        });
        if (!$selected.length) {
            $area.removeClass('has-warning');
            $area.find('.product-color-error').addClass('d-none');
            $area.find('[name="color_id"]').val('');
            $area.find('.product-color-selected-text').text($area.data('select-label') || 'Select a color');
            $area.find('.product-color-code').addClass('d-none').text('');
            if ($preview.length) {
                $preview.find('.selected-color-card__fill').css({backgroundColor: '', backgroundImage: ''});
                $preview.find('.selected-color-card__empty').removeClass('d-none');
                $preview.find('.selected-color-card__selected').addClass('d-none');
            }
            if ($summary.length) {
                $summary.find('.selection-color-name').text('Color not chosen').addClass('product-selection-summary__warning');
                $summary.find('.selection-color-dot').addClass('d-none');
            }
            return;
        }
        var input = $selected[0];
        var name = input.getAttribute('data-color-name') || input.value;
        var hex = input.getAttribute('data-color-hex') || '#FFFFFF';
        var colorCode = input.getAttribute('data-color-code') || hex;
        var colorId = input.getAttribute('data-color-id') || '';
        var rgb = /^#([0-9a-f]{6})$/i.exec(hex);
        var brightness = rgb ? (parseInt(rgb[1].slice(0, 2), 16) * 299 + parseInt(rgb[1].slice(2, 4), 16) * 587 + parseInt(rgb[1].slice(4, 6), 16) * 114) / 1000 : 255;
        $selected.closest('.product-color-option').find('.color-chip').css('--swatch-check', brightness > 155 ? '#17212b' : '#ffffff');
        $area.removeClass('has-warning');
        $area.find('.product-color-error').addClass('d-none');
        $area.find('[name="color_id"]').val(colorId);
        $area.find('.product-color-selected-text').text(($area.data('selected-prefix') || 'Selected:') + ' ' + name);
        $area.find('.product-color-code').removeClass('d-none').text(colorCode);
        $form.find('.product-color-option.is-hidden').filter(function () {
            return $(this).find('input[name="color"]')[0] === input;
        }).removeClass('is-hidden');
        if ($preview.length) {
            $preview.find('.selected-color-card__fill').css({backgroundColor: hex, backgroundImage: 'none'});
            $preview.find('.selected-color-card__empty').addClass('d-none');
            $preview.find('.selected-color-card__selected').removeClass('d-none').find('.selected-color-card__name').text(name);
            $preview.find('.selected-color-card__selected .selected-color-card__code').text(colorCode);
        }
        if ($summary.length) {
            $summary.find('.selection-color-name').text(name).removeClass('product-selection-summary__warning');
            $summary.find('.selection-color-dot').removeClass('d-none').css('background-color', hex);
        }
    }

    function syncProductSelectionSummary($form) {
        var $summary = $('#product-selection-summary-' + $form.find('[name="id"]').val());
        if (!$summary.length) return;
        var $capacity = $form.find('input[type="radio"][name^="attribute_id_"]:checked').last();
        $summary.find('.selection-capacity').text($capacity.length ? $capacity.val() : '-');
        $summary.find('.selection-quantity').text($form.find('[name="quantity"]').val() || 1);
        var $price = $form.find('.chosen-price');
        $summary.find('.selection-total').html($price.length && $.trim($price.html()) ? $price.html() : '-');
    }

    window.syncProductVariantOptions = syncOptionAvailability;

    function updateVariant($form) {
        if (!$form || !$form.length || !$form.data('variant-url')) return;
        var radios = $form.find('input[type="radio"]');
        var $scope = $form.closest('.ec-detail-panel, .ec-cart-info');
        var $totalPrice = $form.find('.chosen-price-div');
        if (!$totalPrice.length) $totalPrice = $scope.find('.chosen-price-div');
        if (radios.length && radios.filter(':checked').length < new Set(radios.map(function () { return $(this).attr('name'); }).get()).size) {
            $totalPrice.addClass('d-none');
            $scope.find('.variant-range-display').removeClass('d-none');
            $scope.find('.variant-selected-price').addClass('d-none');
            return;
        }
        var quantity = parseInt($form.find('[name="quantity"]').val(), 10) || 1;
        $.ajax({
            type: 'POST', url: $form.data('variant-url'),
            data: $form.serialize() + '&quantity=' + quantity,
            success: function (data) {
                if (quantity > data.max_limit && data.max_limit > 0) {
                    $form.find('[name="quantity"]').val(data.max_limit);
                    updateVariant($form);
                    return;
                }
                $totalPrice.removeClass('d-none');
                $form.find('.chosen-price').html(data.price);
                $scope.find('.variant-range-display').addClass('d-none');
                $scope.find('.variant-selected-price').removeClass('d-none').html(data.unit_price || data.price);
                $form.find('.available-quantity').html(data.quantity);
                $form.find('[name="quantity"]').attr('max', data.max_limit).prop('max', data.max_limit);
                var unavailable = parseInt(data.in_stock, 10) === 0;
                $scope.find('.ec-purchase-actions .add-to-cart, .ec-purchase-actions .buy-now').prop('disabled', unavailable).toggleClass('disabled', unavailable);
                $form.data('variant-id', data.variant_id || data.variation);
                $form.data('variant-id', data.variant_id);
                syncProductSelectionSummary($form);
            }
        }).fail(function () {
            $totalPrice.addClass('d-none');
            $scope.find('.variant-range-display').removeClass('d-none');
            $scope.find('.variant-selected-price').addClass('d-none');
        });
    }

    window.updateProductVariantPrice = updateVariant;
    window.initProductVariantForm = function ($form) { selectFirstAvailable($form); syncOptionAvailability($form); syncColorPresentation($form); syncProductSelectionSummary($form); updateVariant($form); };

    $(document).on('change', '.js-variant-form input[type="radio"]', function () {
        var $form = $(this).closest('.js-variant-form');
        syncOptionAvailability($form);
        syncColorPresentation($form);
        syncProductSelectionSummary($form);
        updateVariant($form);
    });
    $(document).on('click', '.ec-gallery-thumbs [data-variation]', function () {
        var variation = String($(this).attr('data-variation') || '');
        var $form = $('.ec-detail-panel .js-variant-form').first();
        if (!variation || !$form.length) return;

        // Stock variants are stored as color followed by attribute values.
        var colorNames = $form.find('input[name="color"]').map(function () { return this.value; }).get();
        var color = colorNames.find(function (name) {
            return variation === name || variation.indexOf(name.replace(/\s+/g, '')) === 0;
        });
        if (!color) return;

        var $colorInput = $form.find('input[name="color"]').filter(function () { return this.value === color; }).first();
        if ($colorInput.length && !$colorInput.prop('disabled')) $colorInput.prop('checked', true).trigger('change');
    });
    $(document).on('input change', '.js-variant-form [name="quantity"]', function () { var $form=$(this).closest('.js-variant-form'); syncProductSelectionSummary($form); updateVariant($form); });
    $(document).on('shown.bs.modal', '#addToCart', function () {
        var $form = $(this).find('.js-variant-form');
        if ($form.length) { selectFirstAvailable($form); syncOptionAvailability($form); updateVariant($form); }
    });
    function openColorModal(modal, form) {
        if (!modal.parentNode || modal.parentNode !== document.body) {
            var placeholder = document.createElement('span');
            placeholder.hidden = true;
            modal.parentNode.insertBefore(placeholder, modal);
            modal.__colorPlaceholder = placeholder;
            document.body.appendChild(modal);
        }
        modal.__variantForm = form;
        var selectedInput = form && form.querySelector('input[name="color"]:checked');
        var selected = selectedInput ? selectedInput.value : null;
        modal.querySelectorAll('.color-modal-option').forEach(function (option) {
            var value = option.getAttribute('data-color-value');
            var input = form && Array.from(form.querySelectorAll('input[name="color"]')).find(function (item) { return item.value === value; });
            option.disabled = !input || input.disabled;
            option.classList.toggle('is-active', value === selected);
            option.setAttribute('aria-pressed', value === selected ? 'true' : 'false');
        });
        modal.__pendingColor = selected;
        modal.__closing = false;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(function () {
            if (modal.classList.contains('is-open')) modal.classList.add('show');
        });
    }
    function closeColorModal(modal) {
        if (!modal || modal.__closing) return;
        modal.__closing = true;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        window.setTimeout(function () {
            modal.classList.remove('is-open');
            if (modal.__colorPlaceholder && modal.__colorPlaceholder.parentNode) {
                modal.__colorPlaceholder.parentNode.insertBefore(modal, modal.__colorPlaceholder);
                modal.__colorPlaceholder.remove();
                modal.__colorPlaceholder = null;
            }
            modal.__closing = false;
            document.body.style.overflow = '';
        }, 220);
    }
    document.addEventListener('click', function (event) {
        var moreButton = event.target.closest('.product-color-more');
        if (moreButton) {
            event.preventDefault();
            var modal = document.getElementById(moreButton.getAttribute('data-color-modal'));
            var form = moreButton.closest('form.js-variant-form') || moreButton.closest('.js-variant-form');
            if (!form) form = document.querySelector('.ec-detail-panel .js-variant-form');
            if (modal) openColorModal(modal, form);
            return;
        }

        var closeButton = event.target.closest('.color-modal-close');
        if (closeButton) {
            closeColorModal(closeButton.closest('.color-options-modal'));
            return;
        }

        var confirmButton = event.target.closest('.color-options-confirm');
        if (confirmButton) {
            var confirmModal = confirmButton.closest('.color-options-modal');
            var chosenValue = confirmModal && confirmModal.__pendingColor;
            var variantForm = confirmModal && confirmModal.__variantForm;
            var colorInput = variantForm && Array.from(variantForm.querySelectorAll('input[name="color"]')).find(function (item) { return item.value === chosenValue; });
            if (!colorInput || colorInput.disabled) return;
            colorInput.checked = true;
            colorInput.dispatchEvent(new Event('change', { bubbles: true }));
            closeColorModal(confirmModal);
            return;
        }

        var colorOption = event.target.closest('.color-modal-option');
        if (colorOption && !colorOption.disabled) {
            var optionModal = colorOption.closest('.color-options-modal');
            optionModal.querySelectorAll('.color-modal-option').forEach(function (option) {
                option.classList.remove('is-active');
                option.setAttribute('aria-pressed', 'false');
            });
            colorOption.classList.add('is-active');
            colorOption.setAttribute('aria-pressed', 'true');
            optionModal.__pendingColor = colorOption.getAttribute('data-color-value');
            return;
        }

        if (event.target.classList.contains('color-options-modal')) closeColorModal(event.target);
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeColorModal(document.querySelector('.color-options-modal.is-open'));
    });
    $(function () { $('.js-variant-form').each(function () { window.initProductVariantForm($(this)); }); });
    window.variantFormIsValid = function ($form) {
        if ($form.find('input[name="color"]').length && !$form.find('input[name="color"]:checked').length) {
            window.dispatchEvent(new CustomEvent('variant-color-required', {detail: {form: $form[0]}}));
            return false;
        }
        return !$form.find('input[type="radio"]').length || $form.find('input[type="radio"]:checked').length === new Set($form.find('input[type="radio"]').map(function () { return $(this).attr('name'); }).get()).size;
    };
    window.variantFormData = function ($form) {
        var data = $form.serializeArray();
        var submittedNames = data.map(function (item) { return item.name; });
        $form.find('input[type="radio"]:checked').each(function () {
            if (submittedNames.indexOf(this.name) === -1) {
                data.push({name: this.name, value: this.value});
                submittedNames.push(this.name);
            }
        });
        data.push({name: 'variant_id', value: $form.data('variant-id') || ''});
        return data;
    };
})(jQuery);
