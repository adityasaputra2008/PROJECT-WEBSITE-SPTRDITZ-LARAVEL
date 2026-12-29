<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class CheckoutApiController extends Controller
{
    /**
     * Validate cart items against live DB stock & active status, then generate a WhatsApp order payload.
     */
    public function whatsapp(CheckoutRequest $request): JsonResponse
    {
        /** @var array<int, array{product_id: int, size: string, quantity: int}> $rawItems */
        $rawItems = $request->validated('items');

        // Merge duplicate (product_id + size) entries cleanly
        $mergedLines = [];
        foreach ($rawItems as $line) {
            $key = $line['product_id'].'|'.$line['size'];
            if (! isset($mergedLines[$key])) {
                $mergedLines[$key] = [
                    'product_id' => (int) $line['product_id'],
                    'size' => (string) $line['size'],
                    'quantity' => 0,
                ];
            }
            $mergedLines[$key]['quantity'] += (int) $line['quantity'];
        }

        $productIds = array_values(array_unique(array_column($mergedLines, 'product_id')));

        // Single query to avoid N+1
        $products = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        // Aggregate total requested quantity per product across different sizes
        $requestedPerProduct = [];
        foreach ($mergedLines as $line) {
            $pid = $line['product_id'];
            $requestedPerProduct[$pid] = ($requestedPerProduct[$pid] ?? 0) + $line['quantity'];
        }

        $errors = [];

        foreach ($requestedPerProduct as $productId => $totalQtyRequested) {
            /** @var Product|null $product */
            $product = $products->get($productId);

            if ($product === null) {
                $errors[] = "Produk dengan ID #{$productId} tidak ditemukan di katalog.";

                continue;
            }

            if (! $product->is_active) {
                $errors[] = "Produk \"{$product->name}\" saat ini sedang nonaktif dan tidak dapat dipesan.";

                continue;
            }

            if ($product->stock <= 0) {
                $errors[] = "Stok produk \"{$product->name}\" sedang habis (0).";

                continue;
            }

            if ($totalQtyRequested > $product->stock) {
                $errors[] = "Stok produk \"{$product->name}\" hanya tersisa {$product->stock}, sedangkan total pesanan kamu {$totalQtyRequested}.";
            }
        }

        if ($errors !== []) {
            return response()->json([
                'valid' => false,
                'message' => 'Sebagian produk di keranjang tidak tersedia atau stok tidak mencukupi.',
                'errors' => $errors,
            ], 422);
        }

        $verifiedItems = [];
        $totalItems = 0;
        $totalPrice = 0.0;

        foreach ($mergedLines as $line) {
            /** @var Product $product */
            $product = $products->get($line['product_id']);
            $unitPrice = (float) $product->price;
            $qty = $line['quantity'];
            $subtotal = $unitPrice * $qty;

            $totalItems += $qty;
            $totalPrice += $subtotal;

            $verifiedItems[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'size' => $line['size'],
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        $formattedTotal = $this->formatRupiah($totalPrice);
        $message = $this->buildWhatsAppMessage($verifiedItems, $totalItems, $formattedTotal);
        $ownerPhone = preg_replace('/\D+/', '', (string) config('services.whatsapp.owner_number', '6281234567890')) ?: '6281234567890';
        $whatsappUrl = 'https://wa.me/'.$ownerPhone.'?text='.rawurlencode($message);

        return response()->json([
            'valid' => true,
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
            'formatted_total' => $formattedTotal,
            'items' => $verifiedItems,
            'message' => $message,
            'whatsapp_url' => $whatsappUrl,
        ]);
    }

    /**
     * @param  array<int, array{product_id: int, name: string, slug: string, size: string, quantity: int, unit_price: float, subtotal: float}>  $items
     */
    private function buildWhatsAppMessage(array $items, int $totalItems, string $formattedTotal): string
    {
        $lines = [
            'Halo SPTRDITZ COLLECTION, saya ingin memesan:',
            '',
        ];

        foreach ($items as $index => $item) {
            $num = $index + 1;
            $subtotal = $this->formatRupiah($item['subtotal']);
            $lines[] = "{$num}. {$item['name']}";
            $lines[] = "   Ukuran: {$item['size']} | Qty: {$item['quantity']} | Subtotal: {$subtotal}";
        }

        $lines[] = '';
        $lines[] = "Total Item: {$totalItems}";
        $lines[] = "Total Harga: {$formattedTotal}";
        $lines[] = '';
        $lines[] = 'Mohon info ketersediaan & pembayaran. Terima kasih!';

        return implode("\n", $lines);
    }

    private function formatRupiah(float $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
