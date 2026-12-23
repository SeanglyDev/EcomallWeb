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

            foreach ($combinations as $key => $combination) {

                $str = ProductUtility::get_combination_string($combination, $collection);

                // PHP converts spaces and dots in incoming form field names to underscores.
                $fieldKey = str_replace(['.', ' '], '_', $str);
                $existingStock = $existingStocks ? $existingStocks->get($str) : null;

                $product_stock = new ProductStock();

                $product_stock->product_id = $product->id;

                $product_stock->variant = $str;

                $product_stock->price = request()['price_' . $fieldKey] ?? ($existingStock->price ?? $collection->get('unit_price', 0));

                $product_stock->sku = request()['sku_' . $fieldKey] ?? ($existingStock->sku ?? null);

                $product_stock->qty = request()['qty_' . $fieldKey] ?? ($existingStock->qty ?? 10);

                $product_stock->image = request()['img_' . $fieldKey] ?? ($existingStock->image ?? null);

                $product_stock->save();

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

