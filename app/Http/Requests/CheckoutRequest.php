<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the checkout payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'min:1'],
            'items.*.size' => ['required', 'string', Rule::in(['S', 'M', 'L', 'XL'])],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ];
    }

    /**
     * Normalize size values to uppercase before validation.
     */
    protected function prepareForValidation(): void
    {
        $items = $this->input('items');

        if (! is_array($items)) {
            return;
        }

        $normalized = array_map(static function (mixed $item): mixed {
            if (! is_array($item)) {
                return $item;
            }

            if (isset($item['size']) && is_string($item['size'])) {
                $item['size'] = strtoupper(trim($item['size']));
            }

            return $item;
        }, $items);

        $this->merge(['items' => $normalized]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Keranjang belanja minimal harus berisi 1 produk.',
            'items.*.size.in' => 'Ukuran produk harus salah satu dari S, M, L, atau XL.',
            'items.*.quantity.min' => 'Jumlah minimal pemesanan adalah 1.',
        ];
    }
}
