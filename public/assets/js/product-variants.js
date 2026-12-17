(function ($) {
    'use strict';

    function variantKey($form) {
        var values = [];
        var $color = $form.find('input[name="color"]:checked');
        if ($color.length) values.push($color.val().replace(/\s+/g, ''));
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
            if (value) parts.push(value.replace(/\s+/g, ''));
        });
        return parts.join('-');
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
        if(valid) Object.keys(valid).forEach(function(name){$form.find('input[name="'+name+'"][value="'+valid[name]+'"]').prop('checked',true);});
    }

    function syncOptionAvailability($form) {
        var stockMap = $form.data('stock-map') || {};
        var groups = [];
        $form.find('input[type="radio"]').each(function () { var n=$(this).attr('name'); if(groups.indexOf(n)<0) groups.push(n); });
        $form.find('input[type="radio"]').each(function () {
            var $input = $(this), name = $input.attr('name');
            var key = orderedKey($form, (function(){var selected={};selected[name]=$input.val();return selected;})());
            var found = Object.keys(stockMap).some(function (stockKey) {
                return stockKey === key && parseInt(stockMap[stockKey], 10) > 0;
            });
            $input.prop('disabled', !found).closest('label').toggleClass('variant-unavailable', !found);
        });
    }

    window.syncProductVariantOptions = syncOptionAvailability;

    function updateVariant($form) {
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
            }
        }).fail(function () {
            $totalPrice.addClass('d-none');
            $scope.find('.variant-range-display').removeClass('d-none');
            $scope.find('.variant-selected-price').addClass('d-none');
        });
    }

    window.updateProductVariantPrice = updateVariant;
    window.initProductVariantForm = function ($form) { selectFirstAvailable($form); syncOptionAvailability($form); updateVariant($form); };

    $(document).on('change', '.js-variant-form input[type="radio"]', function () {
        var $form = $(this).closest('.js-variant-form');
        syncOptionAvailability($form);
        updateVariant($form);
    });
    $(document).on('input change', '.js-variant-form [name="quantity"]', function () { updateVariant($(this).closest('.js-variant-form')); });
    $(document).on('shown.bs.modal', '#addToCart', function () {
        var $form = $(this).find('.js-variant-form');
        if ($form.length) { selectFirstAvailable($form); syncOptionAvailability($form); updateVariant($form); }
    });
    $(function () { $('.js-variant-form').each(function () { window.initProductVariantForm($(this)); }); });
    window.variantFormIsValid = function ($form) {
        return !$form.find('input[type="radio"]').length || $form.find('input[type="radio"]:checked').length === new Set($form.find('input[type="radio"]').map(function () { return $(this).attr('name'); }).get()).size;
    };
    window.variantFormData = function ($form) {
        var data = $form.serializeArray();
        data.push({name: 'variant_id', value: $form.data('variant-id') || ''});
        return data;
    };
})(jQuery);
