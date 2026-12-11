<?php

namespace App\Jobs;

use App\Models\CombinedOrder;
use App\Models\Attribute;
use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SendOrderTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $combinedOrderId;

    public function __construct($combinedOrderId)
    {
        $this->combinedOrderId = $combinedOrderId;
    }

    public function handle(TelegramService $telegram): void
    {
        try {
            if (!Cache::add('tg_notified_' . $this->combinedOrderId, 1, now()->addDay())) {
                return;
            }

            $combinedOrder = CombinedOrder::with([
                'orders.orderDetails.product',
                'user',
            ])->find($this->combinedOrderId);

            if (!$combinedOrder) {
                throw new \RuntimeException('Combined order not found.');
            }

            $address = json_decode($combinedOrder->shipping_address, true) ?: [];
            $lines = [
                '🛒 <b>New COD Order</b>',
                '',
                '<b>Order code(s):</b> ' . e($combinedOrder->orders->pluck('code')->implode(', ')),
                '',
                '<b>Customer:</b> ' . e(optional($combinedOrder->user)->name ?? ($address['name'] ?? '')),
                '',
                '<b>Phone:</b> ' . e($address['phone'] ?? (optional($combinedOrder->user)->phone ?? '')),
            ];

            foreach ($combinedOrder->orders->groupBy('seller_id') as $sellerId => $orders) {
                $seller = \App\Models\User::find($sellerId);
                $lines[] = '';
                $lines[] = '<b>Seller:</b> ' . e(optional($seller)->name ?? ('Seller #' . $sellerId));

                $itemNumber = 1;
                foreach ($orders->flatMap->orderDetails as $detail) {
                    $product = $detail->product;
                    $productName = $product ? $product->getTranslation('name') : 'Product';
                    $quantity = (int) $detail->quantity;
                    $subtotal = (float) $detail->price;
                    $unitPrice = $quantity > 0 ? $subtotal / $quantity : 0;
                    $variant = $product
                        ? $this->formatVariant($product, $detail->variation)
                        : ['color' => '', 'attributes' => []];

                    $displayName = e($productName);
                    if ($variant['color'] !== '') {
                        $displayName .= ' — ' . e($variant['color']);
                    }
                    $lines[] = $itemNumber . '. ' . $displayName;
                    if (!empty($variant['attributes'])) {
                        $lines[] = '   ' . implode(' | ', $variant['attributes']);
                    }
                    $lines[] = '   Quantity: ' . e((string) $quantity)
                        . ' | Unit price: $' . number_format($unitPrice, 2)
                        . ' | Subtotal: $' . number_format($subtotal, 2);
                    $lines[] = '────────────';
                    $lines[] = '';
                    $itemNumber++;
                }
            }

            $lines[] = '';
            $lines[] = '<b>Grand total:</b> $' . number_format((float) $combinedOrder->grand_total, 2) . ' USD';
            $lines[] = '<b>Payment:</b> Cash On Delivery';
            $lines[] = '────────────';
            $lines[] = '';
            $lines[] = '<b>Delivery address:</b> ' . e(implode(', ', array_filter([
                $address['address'] ?? '',
                $address['city'] ?? '',
                $address['state'] ?? '',
                $address['country'] ?? '',
                $address['postal_code'] ?? '',
            ])));
            $lines[] = '<b>Date/time:</b> ' . e($combinedOrder->created_at->timezone('Asia/Phnom_Penh')->format('Y-m-d H:i:s'));

            Log::info('Sending Telegram COD order notification.', [
                'combined_order_id' => $this->combinedOrderId,
            ]);
            $telegram->sendMessage(implode("\n", $lines));
        } catch (\Throwable $e) {
            Log::error('Telegram COD order notification failed.', [
                'combined_order_id' => $this->combinedOrderId,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Resolve the saved stock-variant snapshot against the product's dynamic
     * choice configuration. Unknown or legacy variants remain visible raw.
     */
    private function formatVariant($product, $variation): array
    {
        $variation = trim((string) $variation);
        if ($variation === '') {
            return ['color' => '', 'attributes' => []];
        }

        $parts = explode('-', $variation);
        $choices = json_decode($product->choice_options, true) ?: [];
        $color = '';
        $segments = [];

        if (count($parts) > count($choices)) {
            $color = array_shift($parts);
        }

        $attributeIds = collect($choices)
            ->pluck('attribute_id')
            ->filter()
            ->unique()
            ->values();
        $attributes = $attributeIds->isEmpty()
            ? collect()
            : Attribute::whereIn('id', $attributeIds)->get()->keyBy('id');

        foreach ($choices as $index => $choice) {
            if (!array_key_exists($index, $parts)) {
                break;
            }

            $selectedValue = $parts[$index];
            foreach (($choice['values'] ?? []) as $configuredValue) {
                if (str_replace(' ', '', (string) $configuredValue) === $selectedValue) {
                    $selectedValue = (string) $configuredValue;
                    break;
                }
            }

            $attribute = $attributes->get($choice['attribute_id'] ?? null);
            $attributeName = $attribute ? $attribute->getTranslation('name') : null;
            if (!$attributeName) {
                $attributeName = 'Attribute ' . ($choice['attribute_id'] ?? ($index + 1));
            }

            $segments[] = '<b>' . e($attributeName) . ':</b> ' . e($selectedValue);
        }

        // Retain data from a saved variant if its product configuration has
        // since changed or was not available when the order was placed.
        $unmapped = array_slice($parts, count($choices));
        foreach ($unmapped as $value) {
            if ($value !== '') {
                $segments[] = e($value);
            }
        }

        if (empty($choices) && $color === '' && empty($segments)) {
            $segments[] = '<b>Variant:</b> ' . e($variation);
        }

        return ['color' => $color, 'attributes' => $segments];
    }
}
