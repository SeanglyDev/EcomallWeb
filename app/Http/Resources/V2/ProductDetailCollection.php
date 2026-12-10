<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Review;
use App\Models\Attribute;
use App\Models\Color;


class ProductDetailCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function ($data) {
                $precision = 2;
                $calculable_price = home_discounted_base_price($data, false);
                $calculable_price = number_format($calculable_price, $precision, '.', '');
                $calculable_price = floatval($calculable_price);
                $photo_paths = get_images_path($data->photos);

                $photos = [];

                if (!empty($photo_paths)) {
                    for ($i = 0; $i < count($photo_paths); $i++) {
                        if ($photo_paths[$i] != "") {
                            $item = array();
                            $item['variant'] = "";
                            $item['path'] = $photo_paths[$i];
                            $photos[] = $item;
                        }
                    }
                }

                foreach ($data->stocks as $stockItem) {
                    if ($stockItem->image != null && $stockItem->image != "") {
                        $item = array();
                        $item['variant'] = $stockItem->variant;
                        $item['path'] = uploaded_asset($stockItem->image);
                        $photos[] = $item;
                    }
                }

                $brand = [
                    'id' => 0,
                    'name' => "",
                    'logo' => "",
                ];

                if ($data->brand != null) {
                    $brand = [
                        'id' => $data->brand->id,
                        'name' => $data->brand->getTranslation('name'),
                        'logo' => uploaded_asset($data->brand->logo),
                    ];
                }

                $whole_sale = [];
                if (addon_is_activated('wholesale')) {
                    $first_stock = $data->stocks->first();
                    $whole_sale = $first_stock
                        ? ProductWholesaleResource::collection($first_stock->wholesalePrices)
                        : [];
                }

                $color_codes = json_decode($data->colors) ?? [];
                $colors = collect($color_codes)->map(function ($code) {
                    $color = Color::where('code', $code)->first();
                    return [
                        'code' => $code,
                        'name' => $color->name ?? $code,
                    ];
                })->values();

                $image_details = $data->imageDetails->map(function ($detail) {
                    return [
                        'id' => (int) $detail->id,
                        'image' => uploaded_asset($detail->upload_id),
                        'sort_order' => (int) $detail->sort_order,
                    ];
                })->values();

                // Safe price range (avoids "undefined array key 1")
                $base_parts = explode('-', (string) home_discounted_base_price($data, false));
                $disc_parts = explode('-', (string) home_discounted_price($data, false));
                $price_low  = (float) ($disc_parts[0] ?? 0);
                $price_high = (float) ($disc_parts[1] ?? $disc_parts[0] ?? 0);
                $price_high_low = ((float) ($base_parts[0] ?? 0)) == $price_high
                    ? format_price($price_low)
                    : "From " . format_price($price_low) . " to " . format_price($price_high);

                // Safe seller / shop access (user or shop may be missing)
                $seller = $data->user;
                $shop = $seller?->shop;

                return [
                    'id' => (int)$data->id,
                    'name' => $data->getTranslation('name'),
                    'added_by' => $data->added_by,
                    'seller_id' => $seller?->id ?? (int)$data->user_id,
                    'shop_id' => $data->added_by == 'admin' ? 0 : ($shop?->id ?? 0),
                    'shop_name' => $data->added_by == 'admin' ? translate('In House Product') : ($shop?->name ?? ''),
                    'shop_logo' => $data->added_by == 'admin'
                        ? uploaded_asset(get_setting('header_logo'))
                        : ($shop?->logo ? uploaded_asset($shop->logo) : ""),
                    'photos' => $photos,
                    'thumbnail_image' => uploaded_asset($data->thumbnail_img),
                    'tags' => explode(',', $data->tags),
                    'price_high_low' => $price_high_low,
                    'choice_options' => $this->convertToChoiceOptions(json_decode($data->choice_options)),
                    'colors' => $colors,
                    'has_discount' => home_base_price($data, false) != home_discounted_base_price($data, false),
                    'discount' => "-" . discount_in_percentage($data) . "%",
                    'stroked_price' => home_base_price($data),
                    'main_price' => home_discounted_base_price($data),
                    'calculable_price' => $calculable_price,
                    'currency_symbol' => currency_symbol(),
                    'current_stock' => (int)($data->stocks->first()?->qty ?? 0),
                    'unit' => $data->unit ?? "",
                    'rating' => (float)$data->rating,
                    'rating_count' => (int)Review::where(['product_id' => $data->id])->count(),
                    'sales' => (int)$data->num_of_sale,
                    'earn_point' => (float)$data->earn_point,
                    'description' => $data->getTranslation('description'),
                    'downloads' => $data->pdf ? uploaded_asset($data->pdf) : null,
                    'video_link' => $data->video_link != null ? $data->video_link : "",
                    'brand' => $brand,
                    'link' => route('product', $data->slug),
                    'wholesale' => $whole_sale,
                    'est_shipping_time' => (int)$data->est_shipping_days,
                    'image_details' => $image_details,
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }

    protected function convertToChoiceOptions($data)
    {
        $result = array();
        if ($data) {
            foreach ($data as $key => $choice) {
                $item = [];
                $item['name'] = $choice->attribute_id;
                $item['title'] = Attribute::find($choice->attribute_id)?->getTranslation('name') ?? '';
                $item['options'] = $choice->values;
                array_push($result, $item);
            }
        }
        return $result;
    }

    protected function convertPhotos($data)
    {
        $result = array();
        foreach ($data as $key => $item) {
            array_push($result, uploaded_asset($item));
        }
        return $result;
    }
}