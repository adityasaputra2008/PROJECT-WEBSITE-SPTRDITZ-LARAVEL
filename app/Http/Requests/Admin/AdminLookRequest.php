<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Look;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminLookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Look|null $look */
        $look = $this->route('look');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('looks', 'slug')->ignore($look?->id),
            ],
            'description' => ['nullable', 'string', 'max:10000'],
            'model_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'product_ids' => ['required', 'array', 'min:1', 'max:20'],
            'product_ids.*' => ['integer', 'distinct', 'exists:products,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_ids.required' => 'Pilih minimal 1 produk untuk dimasukkan ke dalam Look.',
            'product_ids.min' => 'Pilih minimal 1 produk untuk dimasukkan ke dalam Look.',
        ];
    }
}
