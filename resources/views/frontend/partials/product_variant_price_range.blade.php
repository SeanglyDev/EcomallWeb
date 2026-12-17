@php
    $rangeProduct = $product;
    $rangePrices = $rangeProduct->stocks->pluck('price')->filter(fn ($price) => $price > 0)->sort()->values();
    $rangeLowBase = $rangePrices->first() ?? $rangeProduct->unit_price;
    $rangeHighBase = $rangePrices->last() ?? $rangeProduct->unit_price;
    $rangeLowNet = \App\Utility\CartUtility::discount_calculation($rangeProduct, $rangeLowBase);
    $rangeHighNet = \App\Utility\CartUtility::discount_calculation($rangeProduct, $rangeHighBase);
    $rangeLow = single_price($rangeLowNet + \App\Utility\CartUtility::tax_calculation($rangeProduct, $rangeLowNet));
    $rangeHigh = single_price($rangeHighNet + \App\Utility\CartUtility::tax_calculation($rangeProduct, $rangeHighNet));
@endphp
<div class="{{ $rangeRowClass }}">
    <div class="{{ $rangeLabelClass }}">{{ translate('Price') }}</div>
    <div class="{{ $rangeValueClass }}"><strong class="{{ $rangePriceClass }}"><span class="variant-range-display">{{ $rangeLow }}@if($rangePrices->count() > 1) - {{ $rangeHigh }}@endif</span><span class="variant-selected-price d-none"></span></strong>@if($rangeProduct->unit)<span class="opacity-70 ml-1">/{{ $rangeProduct->getTranslation('unit') }}</span>@endif</div>
</div>
