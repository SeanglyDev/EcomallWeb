@php
    $variantOptionsProduct = $product;
    $variantOptions = json_decode($variantOptionsProduct->choice_options ?? '[]') ?: [];
    $variantColors = json_decode($variantOptionsProduct->colors ?? '[]') ?: [];
@endphp
<style>
    .js-variant-form .variant-unavailable{opacity:.4;cursor:not-allowed}
    .js-variant-form .aiz-megabox input:disabled+.aiz-megabox-elem{cursor:not-allowed}
    .product-color-option.is-hidden{display:none}
    .product-color-more{border:1px solid #e2e8f0;border-radius:4px;background:#fff;color:#3498db;padding:5px 10px;font-size:13px;cursor:pointer}
    .color-options-modal{display:none;opacity:0;transition:opacity .2s ease}
    .color-options-modal.is-open{display:flex!important;position:fixed;inset:0;z-index:1060;align-items:center;justify-content:center;overflow-y:auto;padding:16px;background:rgba(0,0,0,.5)}
    .color-options-modal.is-open.show{opacity:1}
    .color-options-modal .modal-dialog{width:100%;max-width:560px;margin:auto}
    .color-options-modal.is-open .modal-dialog{transform:translateY(12px) scale(.98);transition:transform .2s ease}
    .color-options-modal.is-open.show .modal-dialog{transform:translateY(0) scale(1)}
    .color-options-modal .modal-content{background:#fff}
    .color-options-scroll{max-height:55vh;overflow-y:auto;padding:4px}
    .color-options-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(76px,1fr));gap:10px}
    .color-modal-option{display:flex;flex-direction:column;align-items:center;gap:6px;min-width:0;padding:8px 4px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;color:#343a40;cursor:pointer}
    .color-modal-option.is-active{border:2px solid #3498db;background:#eff8ff}
    .color-modal-option:disabled{opacity:.4;cursor:not-allowed}
    .color-modal-option .color-swatch{width:28px;height:28px;border:1px solid #e5e7eb;border-radius:4px}
    .color-modal-option .color-name{max-width:100%;font-size:11px;text-align:center;overflow-wrap:anywhere}
    .product-color-selector{padding:10px;border:1px solid transparent;border-radius:8px;transition:border-color .2s ease}
    .product-color-selector.has-warning{border-color:#dc3545;animation:color-choice-shake .3s ease}
    @keyframes color-choice-shake{25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
    @media(prefers-reduced-motion:reduce){.product-color-selector.has-warning{animation:none}}
    .product-color-selected-label{margin-bottom:10px;font-size:14px;color:var(--ec-text,#343a40)}
    .product-color-code{display:inline-block;margin-left:6px;padding:2px 7px;border-radius:999px;background:rgba(60,155,211,.12);color:var(--ec-blue,#3c9bd3);font-size:11px;font-weight:700}
    .product-color-options[role="radiogroup"]{display:flex;flex-wrap:wrap;gap:5px}
    .product-color-option{min-width:40px;min-height:40px;display:inline-flex;align-items:center;justify-content:center}
    .product-color-option .aiz-megabox-elem{position:relative;width:40px;height:40px;border:2px solid transparent!important;border-radius:50%!important;padding:4px!important;background:transparent!important}
    .product-color-option .color-chip{width:30px;height:30px;border-radius:50%;display:block}
    .product-color-option input:checked+.aiz-megabox-elem{border-color:var(--ec-blue,#3c9bd3)!important;box-shadow:0 0 0 2px #fff,0 0 0 4px var(--ec-blue,#3c9bd3)!important;transform:scale(1.08)}
    .product-color-option input:checked+.aiz-megabox-elem:after{content:'✓';position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:var(--swatch-check,#111);font-size:17px;font-weight:900;text-shadow:0 1px 2px rgba(255,255,255,.55)}
    .product-color-option input:focus-visible+.aiz-megabox-elem{outline:3px solid #f0a000;outline-offset:3px}
    .product-selection-summary{margin:12px 0;padding:12px;border:1px dashed var(--ec-blue,#3c9bd3);border-radius:9px;background:rgba(60,155,211,.08)}
    .product-selection-summary__title{margin-bottom:6px;color:#8aa8bd;font-size:12px}
    .product-selection-summary__body{display:flex;justify-content:space-between;gap:10px;font-weight:700}
    .product-selection-summary__warning{color:#dc8b19}
    .selection-color-dot{display:inline-block;width:13px;height:13px;margin:0 5px;border:1px solid rgba(0,0,0,.12);border-radius:50%;vertical-align:-2px}
</style>

@foreach ($variantOptions as $choice)
    <div class="{{ $variantOptionsClass }}">
        <div class="{{ $variantLabelClass }}">
            {{ $choice->attribute_id ? translate(get_single_attribute_name($choice->attribute_id)) : translate('Option') }}
        </div>
        <div class="{{ $variantValuesClass }}">
            <div class="aiz-radio-inline">
                @foreach ($choice->values as $value)
                    <label class="aiz-megabox pl-0 mr-2 mb-1">
                        <input type="radio" name="attribute_id_{{ $choice->attribute_id }}" value="{{ $value }}">
                        <span class="aiz-megabox-elem rounded-0 d-flex align-items-center justify-content-center py-1 px-3">{{ $value }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
@endforeach

@if (count($variantColors))
    @if (count($variantColors) > 15)
        @php $colorModalId = 'color-options-' . $product->id . '-' . substr(md5(uniqid('', true)), 0, 8); @endphp
    @endif
    <div class="{{ $variantOptionsClass }}">
        <div class="{{ $variantLabelClass }}">{{ translate('Color') }}</div>
        <div class="{{ $variantValuesClass }}">
            <div class="product-color-selector" id="product-color-selector-{{ $product->id }}" data-select-label="{{ translate('Select a color') }}" data-selected-prefix="{{ translate('Selected:') }}">
            <div class="product-color-selected-label" aria-live="polite">
                <span class="product-color-selected-text">{{ translate('Select a color') }}</span>
                <span class="product-color-code d-none"></span>
            </div>
            <input type="hidden" name="color_id" value="">
            <div class="aiz-radio-inline product-color-options" role="radiogroup" aria-label="{{ translate('Color options') }}">
                @foreach ($variantColors as $color)
                    @php
                        $colorRecord = \App\Models\Color::where('code', $color)->first();
                        $colorName = $colorRecord->name ?? $color;
                        $colorImage = $colorRecord->image ?? null;
                        $colorHex = preg_match('/^#[0-9a-fA-F]{3,8}$/', $color) ? $color : '#ffffff';
                    @endphp
                    <label class="aiz-megabox pl-0 mr-2 mb-1 product-color-option {{ $loop->index >= 15 ? 'is-hidden' : '' }}" data-toggle="tooltip" title="{{ $colorName }} · {{ strtoupper($colorHex) }}">
                        <input type="radio" name="color" value="{{ $colorName }}" data-color-id="{{ $colorRecord->id ?? '' }}" data-color-name="{{ $colorName }}" data-color-hex="{{ strtoupper($colorHex) }}" data-color-code="{{ $color }}" role="radio" aria-label="{{ $colorName }}" aria-checked="false">
                        <span class="aiz-megabox-elem rounded-0 d-flex align-items-center justify-content-center p-1">
                            <span class="color-chip" style="--swatch-check: #111; background-color: {{ $colorHex }}; @if($colorImage) background-image: url('{{ uploaded_asset($colorImage) }}'); background-size: cover; @endif"></span>
                        </span>
                    </label>
                @endforeach
            </div>
            @if (count($variantColors) > 15)
                <button type="button" class="product-color-more mt-2" data-color-modal="{{ $colorModalId }}">
                    {{ translate('See More') }}
                </button>
            @endif
            <div class="product-color-error text-danger fs-12 mt-2 d-none" role="alert">{{ translate('Please choose a color before adding to cart.') }}</div>
            </div>
        </div>
    </div>

    @if (count($variantColors) > 15)
        <div class="modal fade color-options-modal" id="{{ $colorModalId }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ translate('Choose a color') }}</h5>
                        <button type="button" class="close color-modal-close" aria-label="{{ translate('Close') }}"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body color-options-scroll">
                        <div class="color-options-grid">
                            @foreach ($variantColors as $color)
                                @php
                                    $colorRecord = \App\Models\Color::where('code', $color)->first();
                                    $colorName = $colorRecord->name ?? $color;
                                    $colorImage = $colorRecord->image ?? null;
                                    $colorHex = preg_match('/^#[0-9a-fA-F]{3,8}$/', $color) ? $color : '#ffffff';
                                @endphp
                                <button type="button" class="color-modal-option" data-color-value="{{ $colorName }}" data-color-id="{{ $colorRecord->id ?? '' }}" aria-pressed="false">
                                    <span class="color-swatch" style="background-color: {{ $colorHex }}; @if($colorImage) background-image:url('{{ uploaded_asset($colorImage) }}');background-size:cover; @endif"></span>
                                    <span class="color-name">{{ $colorName }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light color-modal-close">{{ translate('Cancel') }}</button>
                        <button type="button" class="btn btn-primary color-options-confirm">{{ translate('Confirm') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
