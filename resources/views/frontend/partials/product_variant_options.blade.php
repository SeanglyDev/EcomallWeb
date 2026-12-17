@php
    $variantOptionsProduct = $product;
    $variantOptions = json_decode($variantOptionsProduct->choice_options ?? '[]') ?: [];
    $variantColors = json_decode($variantOptionsProduct->colors ?? '[]') ?: [];
@endphp
<style>.js-variant-form .variant-unavailable{opacity:.4;cursor:not-allowed}.js-variant-form .aiz-megabox input:disabled+.aiz-megabox-elem{cursor:not-allowed}</style>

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
    <div class="{{ $variantOptionsClass }}">
        <div class="{{ $variantLabelClass }}">{{ translate('Color') }}</div>
        <div class="{{ $variantValuesClass }}">
            <div class="aiz-radio-inline">
                @foreach ($variantColors as $color)
                    @php
                        $colorRecord = \App\Models\Color::where('code', $color)->first();
                        $colorName = $colorRecord->name ?? $color;
                        $colorImage = $colorRecord->image ?? null;
                        $colorHex = preg_match('/^#[0-9a-fA-F]{3,8}$/', $color) ? $color : '#ffffff';
                    @endphp
                    <label class="aiz-megabox pl-0 mr-2 mb-1" data-toggle="tooltip" title="{{ $colorName }}">
                        <input type="radio" name="color" value="{{ $colorName }}">
                        <span class="aiz-megabox-elem rounded-0 d-flex align-items-center justify-content-center p-1">
                            <span class="size-25px d-inline-block rounded" aria-label="{{ $colorName }}" style="background-color: {{ $colorHex }}; @if($colorImage) background-image: url('{{ uploaded_asset($colorImage) }}'); background-size: cover; @endif"></span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
@endif
