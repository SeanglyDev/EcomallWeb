<?php



namespace App\Services;



use AizPackages\CombinationGenerate\Services\CombinationService;

use App\Models\ProductStock;

use App\Utility\ProductUtility;



class ProductStockService

{

    public function store(array $data, $product, $existingStocks = null)

    {

        $collection = collect($data);



        $options = ProductUtility::get_attribute_options($collection);

        

        //Generates the combinations of customer choice options

        $combinations = (new CombinationService())->generate_combination($options);

        

        $variant = '';

        if (count($combinations) > 0) {

            $product->variant_product = 1;

            $product->save();

            $stockRows = [];
            $now = now();

            foreach ($combinations as $key => $combination) {

                $str = ProductUtility::get_combination_string($combination, $collection);

                // PHP converts spaces and dots in incoming form field names to underscores.
                $fieldKey = str_replace(['.', ' '], '_', $str);
                $encodedVariantKey = rawurlencode($str);
                $existingStock = $existingStocks ? $existingStocks->get($str) : null;
                $variantPrices = $collection->get('variant_prices', []);
                $variantSkus = $collection->get('variant_skus', []);
                $variantQuantities = $collection->get('variant_quantities', []);
                $variantImages = $collection->get('variant_images', []);

                $stockRows[] = [

                    'product_id' => $product->id,

                    'variant' => $str,

                    'price' => $variantPrices[$encodedVariantKey] ?? $variantPrices[$str] ?? request()['price_' . $fieldKey] ?? ($existingStock->price ?? $collection->get('unit_price', 0)),

                    'sku' => $variantSkus[$encodedVariantKey] ?? $variantSkus[$str] ?? request()['sku_' . $fieldKey] ?? ($existingStock->sku ?? null),

                    'qty' => $variantQuantities[$encodedVariantKey] ?? $variantQuantities[$str] ?? request()['qty_' . $fieldKey] ?? ($existingStock->qty ?? 100),

                    'image' => $variantImages[$encodedVariantKey] ?? $variantImages[$str] ?? request()['img_' . $fieldKey] ?? ($existingStock->image ?? null),

                    'created_at' => $now,
                    'updated_at' => $now,
                ];

            }

            foreach (array_chunk($stockRows, 500) as $stockChunk) {
                ProductStock::insert($stockChunk);
            }

        } else {

            unset($collection['colors_active'], $collection['colors'], $collection['choice_no']);

            $qty = $collection['current_stock'];

            $price = $collection['unit_price'];

            unset($collection['current_stock']);



            $data = $collection->merge(compact('variant', 'qty', 'price'))->toArray();

            

            ProductStock::create($data);

        }

    }



    public function product_duplicate_store($product_stocks , $product_new)

    {

        foreach ($product_stocks as $key => $stock) {

            $product_stock              = new ProductStock;

            $product_stock->product_id  = $product_new->id;

            $product_stock->variant     = $stock->variant;

            $product_stock->price       = $stock->price;

            $product_stock->sku         = $stock->sku;

            $product_stock->qty         = $stock->qty;

            $product_stock->save();

        }

    }

}

