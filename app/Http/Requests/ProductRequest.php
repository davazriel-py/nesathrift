<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:100'],
            'category_id'         => ['required', 'integer', 'exists:categories,id'],
            'price'               => ['required', 'integer', 'min:0'],
            'condition'           => ['required', 'string', Rule::in(array_keys(Product::CONDITIONS))],
            'usage_duration'      => ['required', 'string', Rule::in(array_keys(Product::USAGE_DURATIONS))],
            'campus_location'     => ['nullable', 'string', Rule::in(array_keys(Product::LOCATIONS))],
            'description'         => ['required', 'string', 'max:2000'],
            'images'              => ['nullable', 'array', 'max:5'],
            'images.*'            => ['image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'deleted_images'      => ['nullable', 'array'],
            'deleted_images.*'    => ['integer'],
            'delete_legacy_cover' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Product|null $product */
            $product = $this->route('product');
            $newCount = count($this->file('images', []));

            if (! $product) {
                if ($newCount < 1) {
                    $validator->errors()->add('images', 'Minimal unggah 1 foto barang.');
                } elseif ($newCount > 5) {
                    $validator->errors()->add('images', 'Maksimal 5 foto per barang.');
                }

                return;
            }

            $deletedIds = $this->input('deleted_images', []);
            $existingCount = $product->images()->whereNotIn('id', $deletedIds)->count();
            $legacyCount = ($product->images()->count() === 0 && $product->image_path && ! $this->boolean('delete_legacy_cover'))
                ? 1
                : 0;

            $totalCount = $existingCount + $legacyCount + $newCount;

            if ($totalCount < 1) {
                $validator->errors()->add('images', 'Minimal harus ada 1 foto barang.');
            } elseif ($totalCount > 5) {
                $validator->errors()->add('images', 'Total foto barang maksimal 5 foto.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'images.max'       => 'Maksimal 5 foto per barang.',
            'images.*.image'   => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes'   => 'Format foto harus JPG, PNG, atau WEBP.',
            'images.*.max'     => 'Ukuran tiap foto maksimal 4 MB.',
        ];
    }
}