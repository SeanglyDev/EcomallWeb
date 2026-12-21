<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Product;
    use App\Models\Category;
    use App\Models\Cart;
    use App\Models\Color;
    use Auth;
    use App\Utility\CartUtility;
    use Session;
    use Cookie;

    class CartController extends Controller
    {
        private function cartQuantityCount($carts)
        {
            return collect($carts)->sum('quantity');
        }

        public function index(Request $request)
        {
            if (auth()->user() != null) {
                $user_id = Auth::user()->id;
                if ($request->session()->get('temp_user_id')) {
                    Cart::where('temp_user_id', $request->session()->get('temp_user_id'))
                        ->update(
                            [
                                'user_id' => $user_id,
                                'temp_user_id' => null
                            ]
                        );

                    Session::forget('temp_user_id');
                }
                $carts = Cart::where('user_id', $user_id)->get();
            } else {
                $temp_user_id = $request->session()->get('temp_user_id');
                // $carts = Cart::where('temp_user_id', $temp_user_id)->get();
                $carts = ($temp_user_id != null) ? Cart::where('temp_user_id', $temp_user_id)->get() : [];
            }

            return view('frontend.view_cart', compact('carts'));
        }

        public function showCartModal(Request $request)
        {
            $product = Product::find($request->input('id'));
            if (!$product) {
                return response()->json([
                    'message' => translate('The selected product could not be found.'),
                ], 404);
            }

            // Quick-add uses the shared variant-aware form. The legacy classic and
            // metro modals call getVariantPrice() without a variant URL, posting to `/`.
            return view('frontend.partials.addToCart', compact('product'));
        }

        public function showCartModalAuction(Request $request)
        {
            $product = Product::find($request->id);
            return view('auction.frontend.addToCartAuction', compact('product'));
        }

        public function addToCart(Request $request)
        {
            $carts = Cart::where('user_id', auth()->user()->id)->get();
            $check_auction_in_cart = CartUtility::check_auction_in_cart($carts);
            $product = Product::find($request->id);
            $carts = array();

            if (!$product) {
                return response()->json(['status' => 0, 'message' => translate('Please select a valid product.')], 422);
            }
            
            if($check_auction_in_cart && $product->auction_product == 0) {
                return array(
                    'status' => 0,
                    'cart_count' => $this->cartQuantityCount($carts),
                    'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.removeAuctionProductFromCart')->render(),
                    'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
                );
            }
            
            $quantity = (int) $request->input('quantity', 0);

            if (!$product || $quantity < 1) {
                return response()->json(['status' => 0, 'message' => translate('Please select valid product options.')], 422);
            }

            $variantStock = $request->filled('variant_id')
                ? $product->stocks->firstWhere('id', (int) $request->input('variant_id'))
                : null;

            foreach (json_decode($product->choice_options ?? '[]') ?: [] as $choice) {
                $field = 'attribute_id_' . $choice->attribute_id;
                if (!$request->filled($field) && !$variantStock) {
                    return response()->json([
                        'status' => 0,
                        'message' => translate('Please choose all product options.'),
                    ], 422);
                }
            }

            $productColorCodes = json_decode($product->colors ?? '[]', true) ?: [];
            $selectedColor = null;
            if (count($productColorCodes)) {
                $selectedColor = Color::find($request->input('color_id'));
                $selectedColorName = trim((string) $request->input('color', ''));
                if (!$selectedColor || $selectedColor->name !== $selectedColorName) {
                    $selectedColor = Color::whereIn('code', $productColorCodes)
                        ->where('name', $selectedColorName)
                        ->first();
                }
                if (!$selectedColor || !in_array($selectedColor->code, $productColorCodes, true) || $selectedColorName !== $selectedColor->name) {
                    return response()->json([
                        'status' => 0,
                        'message' => translate('Please choose a color before adding to cart.'),
                    ], 422);
                }
            }

            if ($quantity < $product->min_qty) {
                return array(
                    'status' => 0,
                    'cart_count' => $this->cartQuantityCount($carts),
                    'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.minQtyNotSatisfied', ['min_qty' => $product->min_qty])->render(),
                    'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
                );
            }

            //check the color enabled or disabled for the product
            $str = CartUtility::create_cart_variant($product, $request->all());
            $product_stock = $str !== null ? $product->stocks->where('variant', $str)->first() : null;
            if (!$product_stock && $variantStock) {
                $product_stock = $variantStock;
                $str = $variantStock->variant;
            }

            if ($product_stock == null && count(json_decode($product->choice_options ?? '[]') ?: []) === 0 && empty($product->colors)) {
                $product_stock = $product->stocks->first();
                $str = $product_stock ? $product_stock->variant : '';
            }

            if ($product_stock == null || ($product->digital == 0 && $product_stock->qty < $quantity)) {
                return array(
                    'status' => 0,
                    'cart_count' => $this->cartQuantityCount($carts),
                    'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.outOfStockCart')->render(),
                    'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
                );
            }

            $cart = Cart::firstOrNew([
                'variation' => $str,
                'color_id' => $selectedColor ? $selectedColor->id : null,
                'user_id' => auth()->user()->id,
                'product_id' => $request['id']
            ]);

            if ($cart->exists && $product->digital == 0) {
                if ($product->auction_product == 1 && ($cart->product_id == $product->id)) {
                    return array(
                        'status' => 0,
                        'cart_count' => $this->cartQuantityCount($carts),
                        'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.auctionProductAlredayAddedCart')->render(),
                        'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
                    );
                }
                if ($product_stock->qty < $cart->quantity + $quantity) {
                    return array(
                        'status' => 0,
                        'cart_count' => $this->cartQuantityCount($carts),
                        'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.outOfStockCart')->render(),
                        'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
                    );
                }
                $quantity = $cart->quantity + $quantity;
            }

            $price = CartUtility::get_price($product, $product_stock, $quantity);
            $tax = CartUtility::tax_calculation($product, $price);
            
            CartUtility::save_cart_data($cart, $product, $price, $tax, $quantity);
            
            $carts = Cart::where('user_id', auth()->user()->id)->get();
            return array(
                'status' => 1,
                'cart_count' => $this->cartQuantityCount($carts),
                'modal_view' => view('frontend.'.get_setting('homepage_select').'.partials.addedToCart', compact('product', 'cart'))->render(),
                'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
            );
        }

        //removes from Cart
        public function removeFromCart(Request $request)
        {
            Cart::destroy($request->id);
            if (auth()->user() != null) {
                $user_id = Auth::user()->id;
                $carts = Cart::where('user_id', $user_id)->get();
            } else {
                $temp_user_id = $request->session()->get('temp_user_id');
                $carts = Cart::where('temp_user_id', $temp_user_id)->get();
            }

            return array(
                'cart_count' => $this->cartQuantityCount($carts),
                'cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart_details', compact('carts'))->render(),
                'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
            );
        }

        //updated the quantity for a cart item
        public function updateQuantity(Request $request)
        {
            $cartItem = Cart::findOrFail($request->id);

            if ($cartItem['id'] == $request->id) {
                $product = Product::find($cartItem['product_id']);
                $product_stock = $product->stocks->where('variant', $cartItem['variation'])->first();
                $quantity = $product_stock->qty;
                $price = $product_stock->price;

                //discount calculation
                $discount_applicable = false;

                if ($product->discount_start_date == null) {
                    $discount_applicable = true;
                } elseif (
                    strtotime(date('d-m-Y H:i:s')) >= $product->discount_start_date &&
                    strtotime(date('d-m-Y H:i:s')) <= $product->discount_end_date
                ) {
                    $discount_applicable = true;
                }

                if ($discount_applicable) {
                    if ($product->discount_type == 'percent') {
                        $price -= ($price * $product->discount) / 100;
                    } elseif ($product->discount_type == 'amount') {
                        $price -= $product->discount;
                    }
                }

                if ($quantity >= $request->quantity) {
                    if ($request->quantity >= $product->min_qty) {
                        $cartItem['quantity'] = $request->quantity;
                    }
                }

                if ($product->wholesale_product) {
                    $wholesalePrice = $product_stock->wholesalePrices->where('min_qty', '<=', $request->quantity)->where('max_qty', '>=', $request->quantity)->first();
                    if ($wholesalePrice) {
                        $price = $wholesalePrice->price;
                    }
                }

                $cartItem['price'] = $price;
                $cartItem->save();
            }

            if (auth()->user() != null) {
                $user_id = Auth::user()->id;
                $carts = Cart::where('user_id', $user_id)->get();
            } else {
                $temp_user_id = $request->session()->get('temp_user_id');
                $carts = Cart::where('temp_user_id', $temp_user_id)->get();
            }

            return array(
                'cart_count' => $this->cartQuantityCount($carts),
                'cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart_details', compact('carts'))->render(),
                'nav_cart_view' => view('frontend.'.get_setting('homepage_select').'.partials.cart')->render(),
            );
        }
    }
